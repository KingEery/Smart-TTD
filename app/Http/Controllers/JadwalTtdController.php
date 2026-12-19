<?php

namespace App\Http\Controllers;

use App\Models\BuktiVideo;
use App\Models\JadwalTtd;
use App\Support\SiklusDosis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalTtdController extends Controller
{
    // Menampilkan seluruh jadwal untuk admin
    public function index()
    {
        $schoolId = Auth::user()->school_id;
        abort_unless(Auth::user()->isSchoolOperator(), 403);

        $jadwals = JadwalTtd::query()
            ->when($schoolId, fn ($query) => $query->where('school_id', $schoolId))
            ->orderByDesc('tanggal_jadwal')
            ->orderBy('jam_jadwal')
            ->paginate(10);

        return view('admin.jadwal.index', compact('jadwals'));
    }

    // Menampilkan form tambah jadwal
    public function create()
    {
        abort_unless(Auth::user()->isSchoolOperator(), 403);

        return view('admin.jadwal.create');
    }

    // Menyimpan jadwal baru
    public function store(Request $request)
    {
        abort_unless(Auth::user()->isSchoolOperator(), 403);

        $validated = $request->validate([
            'tanggal_jadwal' => 'required|date|after_or_equal:today',
            'jam_jadwal' => 'required|date_format:H:i',
            'keterangan' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ], [
            'tanggal_jadwal.after_or_equal' => 'Tanggal jadwal tidak boleh di masa lalu.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['created_by'] = auth()->id();
        $validated['school_id'] = auth()->user()->school_id;

        JadwalTtd::create($validated);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal TTD berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit(JadwalTtd $jadwal)
    {
        $this->authorizeJadwal($jadwal);

        return view('admin.jadwal.edit', compact('jadwal'));
    }

    // Memperbarui jadwal
    public function update(Request $request, JadwalTtd $jadwal)
    {
        $this->authorizeJadwal($jadwal);

        $validated = $request->validate([
            'tanggal_jadwal' => 'required|date',
            'jam_jadwal' => 'required|date_format:H:i',
            'keterangan' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $tanggalBerubah = $jadwal->tanggal_jadwal->format('Y-m-d') !== $validated['tanggal_jadwal']
            || substr($jadwal->jam_jadwal, 0, 5) !== $validated['jam_jadwal'];

        $jadwal->update($validated);

        // Jika waktu jadwal berubah, izinkan pengingat email dikirim ulang.
        if ($tanggalBerubah) {
            $jadwal->forceFill(['reminder_sent_at' => null])->save();
        }

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal TTD berhasil diperbarui.');
    }

    // Menghapus jadwal yang belum memiliki catatan konsumsi
    public function destroy(JadwalTtd $jadwal)
    {
        $this->authorizeJadwal($jadwal);

        if ($jadwal->konsumsi()->exists()) {
            return back()->with(
                'error',
                'Jadwal tidak dapat dihapus karena sudah memiliki catatan konsumsi. Nonaktifkan jadwal jika tidak digunakan.'
            );
        }

        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal TTD berhasil dihapus.');
    }

    // Menampilkan jadwal aktif untuk remaja
    public function remajaIndex()
    {
        $user = Auth::user();

        $jadwals = JadwalTtd::where('is_active', true)
            ->when(
                $user->school_id,
                fn ($query) => $query->where('school_id', $user->school_id),
                fn ($query) => $query->whereNull('school_id')
            )
            ->whereDate('tanggal_jadwal', '>=', today())
            ->orderBy('tanggal_jadwal')
            ->orderBy('jam_jadwal')
            ->paginate(10);

        // Bukti terakhir milik remaja untuk setiap jadwal pada halaman ini.
        $buktiPerJadwal = BuktiVideo::query()
            ->where('user_id', Auth::id())
            ->with('konsumsi')
            ->whereHas('konsumsi', function ($query) use ($jadwals) {
                $query->whereIn('jadwal_ttd_id', $jadwals->pluck('id'));
            })
            ->latest()
            ->get()
            ->keyBy(fn (BuktiVideo $bukti) => $bukti->konsumsi?->jadwal_ttd_id);

        $siklusPerJadwal = $jadwals->mapWithKeys(
            fn (JadwalTtd $jadwal) => [
                $jadwal->id => SiklusDosis::untuk($jadwal, $buktiPerJadwal->get($jadwal->id)),
            ]
        );

        return view('remaja.jadwal.index', compact('jadwals', 'siklusPerJadwal'));
    }

    private function authorizeJadwal(JadwalTtd $jadwal): void
    {
        $schoolId = Auth::user()->school_id;

        abort_unless(Auth::user()->isSchoolOperator(), 403);
        abort_if($schoolId && $jadwal->school_id !== $schoolId, 403);
        abort_if(! $schoolId && $jadwal->school_id !== null, 403);
    }
}

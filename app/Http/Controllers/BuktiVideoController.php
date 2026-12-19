<?php

namespace App\Http\Controllers;

use App\Models\BuktiVideo;
use App\Models\JadwalTtd;
use App\Models\KonsumsiTtd;
use App\Models\User;
use App\Models\VerifikasiVideo;
use App\Notifications\BuktiVideoDiterima;
use App\Notifications\HasilVerifikasiBukti;
use App\Rules\GoogleDriveFileLink;
use App\Support\GoogleDriveLink;
use App\Support\JendelaPengumpulan;
use App\Support\SiklusDosis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

class BuktiVideoController extends Controller
{
    /**
     * Menampilkan form pengumpulan link Google Drive bukti video untuk remaja.
     */
    public function create()
    {
        $user = Auth::user();

        $jadwals = JadwalTtd::where('is_active', 1)
            ->when(
                $user->school_id,
                fn ($query) => $query->where('school_id', $user->school_id),
                fn ($query) => $query->whereNull('school_id')
            )
            ->whereDate('tanggal_jadwal', '>=', today())
            ->orderBy('tanggal_jadwal', 'asc')
            ->orderBy('jam_jadwal', 'asc')
            ->get();

        // Bukti terakhir milik remaja untuk tiap jadwal, agar form dapat
        // memberi tahu apakah jadwal tersebut sudah pernah dikirim.
        $buktiPerJadwal = BuktiVideo::query()
            ->where('user_id', Auth::id())
            ->with('konsumsi')
            ->whereHas('konsumsi', function ($query) use ($jadwals) {
                $query->whereIn('jadwal_ttd_id', $jadwals->pluck('id'));
            })
            ->latest()
            ->get()
            ->keyBy(fn (BuktiVideo $bukti) => $bukti->konsumsi?->jadwal_ttd_id);

        // Ringkasan siklus per jadwal, memakai sumber status yang sama
        // dengan dashboard dan halaman jadwal.
        $siklusPerJadwal = $jadwals->mapWithKeys(
            fn (JadwalTtd $jadwal) => [
                $jadwal->id => SiklusDosis::untuk($jadwal, $buktiPerJadwal->get($jadwal->id)),
            ]
        );

        return view('remaja.bukti-video.create', compact('jadwals', 'siklusPerJadwal'));
    }

    /**
     * Menyimpan link Google Drive bukti konsumsi TTD.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jadwal_ttd_id' => 'required|exists:jadwal_ttd,id',
            'link_drive' => [
                'required',
                'string',
                'max:500',
                new GoogleDriveFileLink,
            ],
            'catatan' => 'nullable|string|max:1000',
        ], [
            'jadwal_ttd_id.required' => 'Jadwal konsumsi TTD wajib dipilih.',
            'jadwal_ttd_id.exists' => 'Jadwal TTD yang dipilih tidak ditemukan.',
            'link_drive.required' => 'Link Google Drive bukti konsumsi TTD wajib diisi.',
            'link_drive.max' => 'Panjang tautan maksimal 500 karakter.',
        ]);

        $linkDrive = GoogleDriveLink::canonical($validated['link_drive']);

        if ($linkDrive === null) {
            return back()
                ->withInput()
                ->with('error', 'Tautan Google Drive tidak valid. Gunakan tautan file, bukan tautan folder.');
        }

        // Mengambil jadwal yang dipilih dan memastikan milik sekolah siswa.
        $user = Auth::user();

        $jadwal = JadwalTtd::query()
            ->whereKey($validated['jadwal_ttd_id'])
            ->when(
                $user->school_id,
                fn ($query) => $query->where('school_id', $user->school_id),
                fn ($query) => $query->whereNull('school_id')
            )
            ->firstOrFail();

        // Memastikan jadwal masih aktif.
        if (! $jadwal->is_active) {
            return back()
                ->withInput()
                ->with('error', 'Jadwal TTD ini sudah tidak aktif.');
        }

        // Batas waktu pengumpulan: 1 jam sebelum dan 1 jam sesudah jadwal.
        $jendelaDibuka = JendelaPengumpulan::status($jadwal) === 'dibuka';

        if (! $jendelaDibuka) {
            $mulai = JendelaPengumpulan::mulai($jadwal)->format('H:i');
            $selesai = JendelaPengumpulan::selesai($jadwal)->format('H:i');

            return back()
                ->withInput()
                ->with(
                    'error',
                    "Pengumpulan link video hanya diperbolehkan 1 jam sebelum sampai 1 jam setelah jadwal TTD (pukul {$mulai}–{$selesai} WIB)."
                );
        }

        // Membuat atau mengambil data konsumsi TTD, lalu menyimpan bukti.
        // Transaksi + lock mencegah dua pengiriman bersamaan lolos pengecekan.
        $bukti = DB::transaction(function () use ($jadwal, $linkDrive, $validated) {
            $konsumsi = KonsumsiTtd::firstOrCreate(
                [
                    'user_id' => Auth::id(),
                    'jadwal_ttd_id' => $jadwal->id,
                ],
                [
                    'tanggal_konsumsi' => $jadwal->tanggal_jadwal,
                    'status_konsumsi' => 'tidak_diketahui',
                ]
            );

            $videoSebelumnya = BuktiVideo::where('user_id', Auth::id())
                ->where('konsumsi_ttd_id', $konsumsi->id)
                ->lockForUpdate()
                ->latest()
                ->first();

            if (
                $videoSebelumnya &&
                in_array(
                    $videoSebelumnya->status_verifikasi,
                    ['menunggu_verifikasi', 'terverifikasi'],
                    true
                )
            ) {
                return null;
            }

            return BuktiVideo::create([
                'user_id' => Auth::id(),
                'konsumsi_ttd_id' => $konsumsi->id,
                'link_drive' => $linkDrive,
                'file_path' => null,
                'nama_file_asli' => null,
                'mime_type' => null,
                'ukuran_file' => null,
                'catatan' => $validated['catatan'] ?? null,
                'status_verifikasi' => 'menunggu_verifikasi',
            ]);
        });

        if ($bukti === null) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Anda sudah mengirimkan bukti untuk jadwal ini. Tunggu hasil verifikasi petugas.'
                );
        }

        $petugas = User::whereIn('role', ['petugas', 'pengurus'])
            ->where(function ($query) {
                $query->where('role', 'petugas')
                    ->orWhere(function ($pengurus) {
                        $pengurus->where('role', 'pengurus')
                            ->where('pengurus_status', 'disetujui');
                    });
            })
            ->when(
                $bukti->user?->school_id,
                fn ($query) => $query->where(function ($sub) use ($bukti) {
                    $sub->where('school_id', $bukti->user->school_id)
                        ->orWhereNull('school_id');
                }),
                fn ($query) => $query->whereNull('school_id')
            )
            ->get();

        if ($petugas->isNotEmpty()) {
            Notification::send($petugas, new BuktiVideoDiterima($bukti));
        }

        return redirect()
            ->route('remaja.bukti-video.index')
            ->with(
                'success',
                'Link Google Drive bukti video berhasil dikirim dan sedang menunggu verifikasi petugas.'
            );
    }

    /**
     * Memeriksa tautan Google Drive sebelum form dikirim.
     */
    public function checkLink(Request $request)
    {
        $validated = $request->validate([
            'link_drive' => 'required|string|max:500',
            'jadwal_ttd_id' => 'nullable|integer|exists:jadwal_ttd,id',
        ], [
            'link_drive.required' => 'Tempelkan tautan Google Drive terlebih dahulu.',
        ]);

        $canonical = GoogleDriveLink::canonical($validated['link_drive']);

        if ($canonical === null) {
            return response()->json([
                'valid' => false,
                'message' => 'Tautan belum valid. Gunakan tautan file Google Drive, bukan folder atau domain lain.',
            ], 422);
        }

        $sudahDipakai = BuktiVideo::where('user_id', Auth::id())
            ->where('link_drive', $canonical)
            ->exists();

        $pesanJadwal = null;

        if (! empty($validated['jadwal_ttd_id'])) {
            $user = Auth::user();

            $jadwal = JadwalTtd::query()
                ->whereKey($validated['jadwal_ttd_id'])
                ->when(
                    $user->school_id,
                    fn ($query) => $query->where('school_id', $user->school_id),
                    fn ($query) => $query->whereNull('school_id')
                )
                ->first();

            if ($jadwal) {
                $buktiTerakhir = BuktiVideo::where('user_id', Auth::id())
                    ->whereHas('konsumsi', fn ($query) => $query->where('jadwal_ttd_id', $jadwal->id))
                    ->latest()
                    ->first();

                $siklus = SiklusDosis::untuk($jadwal, $buktiTerakhir);

                if (in_array($buktiTerakhir?->status_verifikasi, ['menunggu_verifikasi', 'terverifikasi'], true)) {
                    $pesanJadwal = 'Bukti untuk jadwal ini sudah dikirim.';
                } elseif (! $siklus->bisaKirim()) {
                    $pesanJadwal = match ($siklus->statusJendela()) {
                        'belum_dibuka' => 'Jendela pengiriman untuk jadwal ini belum dibuka.',
                        'terlewat' => 'Jendela pengiriman untuk jadwal ini sudah ditutup.',
                        default => 'Jadwal ini belum bisa menerima bukti.',
                    };
                }
            }
        }

        return response()->json([
            'valid' => true,
            'canonical' => $canonical,
            'sudah_dipakai' => $sudahDipakai,
            'pesan_jadwal' => $pesanJadwal,
            'message' => $sudahDipakai
                ? 'Tautan valid, tetapi tautan ini sudah pernah kamu kirim sebelumnya.'
                : 'Tautan Google Drive valid. Pastikan aksesnya diatur ke "Siapa saja yang memiliki link".',
        ]);
    }

    /**
     * Menampilkan riwayat pengumpulan bukti milik remaja.
     */
    public function index()
    {
        $videos = BuktiVideo::with([
            'konsumsi.jadwal',
            'verifikasi',
        ])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('remaja.bukti-video.index', compact('videos'));
    }

    /**
     * Menampilkan seluruh bukti video/link untuk petugas.
     */
    public function adminIndex(Request $request)
    {
        $schoolId = Auth::user()->school_id;
        $status = $request->string('status')->toString();
        $search = trim($request->string('q')->toString());
        $statusValid = ['menunggu_verifikasi', 'terverifikasi', 'perlu_unggahan_ulang'];

        if (! in_array($status, $statusValid, true)) {
            $status = '';
        }

        $videos = BuktiVideo::with([
            'user',
            'konsumsi.jadwal',
            'verifikasi.petugas',
        ])
            ->when($schoolId, fn ($query) => $query->whereHas(
                'user',
                fn ($user) => $user->where('school_id', $schoolId)
            ))
            ->when($status !== '', fn ($query) => $query->where('status_verifikasi', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('user', function ($user) use ($search) {
                    $user->where(function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('kelas', 'like', "%{$search}%")
                            ->orWhere('sekolah', 'like', "%{$search}%");
                    });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.bukti-video.index', compact('videos', 'status', 'search'));
    }

    /**
     * Membuka atau memutar bukti video.
     * Jika berupa link Google Drive, redirect ke link tersebut.
     * Jika berupa file lokal (data terdahulu), lakukan stream/download.
     */
    public function stream(Request $request, BuktiVideo $buktiVideo)
    {
        $this->authorizeBukti($buktiVideo);

        // Jika memiliki link Google Drive, alihkan hanya ke host Google yang diizinkan.
        if (! empty($buktiVideo->link_drive)) {
            $url = $buktiVideo->drive_url;

            if ($url === null && GoogleDriveLink::isAllowedHost($buktiVideo->link_drive)) {
                $url = $buktiVideo->link_drive;
            }

            abort_if($url === null, 404, 'Tautan bukti tidak valid.');

            return redirect()->away($url);
        }

        // Fallback untuk data lama berbasis file lokal
        if (! empty($buktiVideo->file_path)) {
            $path = Storage::disk('local')->path($buktiVideo->file_path);

            if (! file_exists($path)) {
                $path = Storage::disk('public')->path($buktiVideo->file_path);
            }

            abort_unless(file_exists($path), 404, 'File video tidak ditemukan di server.');

            if ($request->query('download') == '1') {
                return response()->download($path, $buktiVideo->nama_file_asli ?: 'bukti-video.mp4');
            }

            $mimeType = $buktiVideo->mime_type ?: (mime_content_type($path) ?: 'video/mp4');

            return response()->file($path, [
                'Content-Type' => $mimeType,
                'Accept-Ranges' => 'bytes',
                'Content-Disposition' => 'inline; filename="'.addslashes($buktiVideo->nama_file_asli ?: 'video.mp4').'"',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        abort(404, 'Bukti video tidak ditemukan.');
    }

    /**
     * Memverifikasi bukti oleh petugas.
     */
    public function verify(Request $request, BuktiVideo $buktiVideo)
    {
        $this->authorizeBukti($buktiVideo);

        $validated = $request->validate([
            'hasil' => 'required|in:terverifikasi,perlu_unggahan_ulang',
            'catatan_verifikasi' => 'nullable|string|max:1000|required_if:hasil,perlu_unggahan_ulang',
        ], [
            'catatan_verifikasi.required_if' => 'Catatan wajib diisi saat meminta remaja mengirim ulang bukti.',
        ]);

        $statusSebelum = $buktiVideo->status_verifikasi;

        DB::transaction(function () use ($validated, $buktiVideo) {

            // Menyimpan hasil verifikasi petugas.
            VerifikasiVideo::updateOrCreate(
                [
                    'bukti_video_id' => $buktiVideo->id,
                ],
                [
                    'petugas_id' => Auth::id(),
                    'hasil' => $validated['hasil'],
                    'catatan_verifikasi' => $validated['catatan_verifikasi'] ?? null,
                    'verified_at' => now(),
                ]
            );

            // Memperbarui status verifikasi pada bukti video.
            $buktiVideo->update([
                'status_verifikasi' => $validated['hasil'],
            ]);

            // Mengambil data konsumsi TTD terkait.
            $konsumsi = KonsumsiTtd::findOrFail(
                $buktiVideo->konsumsi_ttd_id
            );

            // Menyesuaikan status konsumsi berdasarkan hasil verifikasi.
            if ($validated['hasil'] === 'terverifikasi') {
                $konsumsi->update([
                    'status_konsumsi' => 'sudah',
                ]);
            } else {
                $konsumsi->update([
                    'status_konsumsi' => 'belum',
                ]);
            }
        });

        if ($statusSebelum !== $validated['hasil']) {
            $buktiVideo->loadMissing('user');

            $buktiVideo->user?->notify(new HasilVerifikasiBukti(
                $buktiVideo,
                $validated['hasil'],
                $validated['catatan_verifikasi'] ?? null
            ));
        }

        return redirect()
            ->route('admin.bukti-video.index')
            ->with(
                'success',
                'Verifikasi berhasil disimpan dan status konsumsi TTD telah diperbarui.'
            );
    }

    private function authorizeBukti(BuktiVideo $buktiVideo): void
    {
        $schoolId = Auth::user()->school_id;

        abort_if(
            $schoolId && $buktiVideo->user?->school_id !== $schoolId,
            403
        );
    }
}

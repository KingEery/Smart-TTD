<?php

namespace App\Http\Controllers;

use App\Models\Edukasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EdukasiController extends Controller
{
    /**
     * Halaman Dashboard Tamu (Landing Page) untuk masyarakat / pengguna umum.
     * Berisi materi edukasi lengkap dari panduan, tombol login, dan panduan register.
     */
    public function landing()
    {
        // Jika sudah login, redirect langsung ke dashboard masing-masing role
        if (Auth::check()) {
            if (Auth::user()->role === 'petugas') {
                return redirect()->route('dashboard.admin');
            }
            return redirect()->route('dashboard.remaja');
        }

        $materis = Edukasi::where('is_published', true)
            ->orderBy('urutan', 'asc')
            ->get();

        return view('landing', compact('materis'));
    }

    /**
     * Halaman detail artikel edukasi untuk publik / tamu.
     */
    public function publicShow(Edukasi $edukasi)
    {
        abort_unless($edukasi->is_published, 404);

        $materisLain = Edukasi::where('is_published', true)
            ->where('id', '!=', $edukasi->id)
            ->orderBy('urutan', 'asc')
            ->take(4)
            ->get();

        return view('edukasi.show', compact('edukasi', 'materisLain'));
    }

    /**
     * Halaman daftar materi edukasi untuk Remaja.
     */
    public function remajaIndex()
    {
        $materis = Edukasi::where('is_published', true)
            ->orderBy('urutan', 'asc')
            ->get();

        return view('remaja.edukasi.index', compact('materis'));
    }

    /**
     * Halaman detail materi edukasi untuk Remaja.
     */
    public function remajaShow(Edukasi $edukasi)
    {
        abort_unless($edukasi->is_published, 404);

        $materisLain = Edukasi::where('is_published', true)
            ->where('id', '!=', $edukasi->id)
            ->orderBy('urutan', 'asc')
            ->get();

        return view('remaja.edukasi.show', compact('edukasi', 'materisLain'));
    }

    /**
     * Halaman kelola edukasi untuk Admin / Petugas.
     */
    public function adminIndex()
    {
        $materis = Edukasi::orderBy('urutan')
            ->orderBy('judul')
            ->paginate(10);

        return view('admin.edukasi.index', compact('materis'));
    }

    /**
     * Form tambah materi edukasi oleh admin.
     */
    public function create()
    {
        return view('admin.edukasi.create');
    }

    /**
     * Simpan materi edukasi baru.
     */
    public function store(Request $request)
    {
        $validated = $this->validatePayload($request);

        Edukasi::create([
            'judul' => $validated['judul'],
            'slug' => $this->uniqueSlug($validated['judul']),
            'kategori' => $validated['kategori'],
            'ringkasan' => $validated['ringkasan'] ?? null,
            'isi' => $validated['isi'],
            'gambar' => $request->file('gambar')?->store('edukasi', 'public'),
            'urutan' => $validated['urutan'] ?? 0,
            'is_published' => $request->boolean('is_published'),
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('admin.edukasi.index')
            ->with('success', 'Materi edukasi baru berhasil ditambahkan.');
    }

    /**
     * Form edit materi edukasi.
     */
    public function edit(Edukasi $edukasi)
    {
        return view('admin.edukasi.edit', compact('edukasi'));
    }

    /**
     * Perbarui materi edukasi.
     */
    public function update(Request $request, Edukasi $edukasi)
    {
        $validated = $this->validatePayload($request);

        $slug = $edukasi->slug;

        // Perbarui slug hanya jika slug lama masih mengikuti judul lama
        // atau belum pernah diisi, agar tautan yang sudah dibagikan tetap stabil.
        if (blank($slug) || $slug === Str::slug($edukasi->judul)) {
            $slug = $this->uniqueSlug($validated['judul'], $edukasi->id);
        }

        $edukasi->update([
            'judul' => $validated['judul'],
            'slug' => $slug,
            'kategori' => $validated['kategori'],
            'ringkasan' => $validated['ringkasan'] ?? null,
            'isi' => $validated['isi'],
            'gambar' => $this->updateGambar($request, $edukasi),
            'urutan' => $validated['urutan'] ?? 0,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()
            ->route('admin.edukasi.index')
            ->with('success', 'Materi edukasi berhasil diperbarui.');
    }

    /**
     * Hapus materi edukasi.
     */
    public function destroy(Edukasi $edukasi)
    {
        if ($edukasi->gambar) {
            Storage::disk('public')->delete($edukasi->gambar);
        }

        $edukasi->delete();

        return redirect()
            ->route('admin.edukasi.index')
            ->with('success', 'Materi edukasi berhasil dihapus.');
    }

    /**
     * Validasi payload materi edukasi yang dipakai oleh store & update.
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'ringkasan' => 'nullable|string|max:500',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hapus_gambar' => 'nullable|boolean',
            'urutan' => 'nullable|integer|min:0',
            'is_published' => 'nullable|boolean',
        ]);
    }

    /**
     * Ganti atau hapus gambar tanpa meninggalkan file yatim.
     */
    private function updateGambar(Request $request, Edukasi $edukasi): ?string
    {
        $path = $edukasi->gambar;

        if ($request->hasFile('gambar')) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }

            return $request->file('gambar')->store('edukasi', 'public');
        }

        if ($request->boolean('hapus_gambar') && $path) {
            Storage::disk('public')->delete($path);

            return null;
        }

        return $path;
    }

    /**
     * Buat slug unik tanpa bergantung pada jumlah baris yang kebetulan cocok.
     */
    private function uniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul);
        $base = $base !== '' ? $base : 'materi';
        $slug = $base;
        $counter = 2;

        while (
            Edukasi::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}

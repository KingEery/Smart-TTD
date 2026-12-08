@extends('layouts.app')

@section('title', 'Edit Materi Edukasi - Smart TTD')

@section('content')

<div class="card form-card" style="max-width:760px;">

    <div style="margin-bottom:24px;">
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:8px;">
            <div class="feature-icon-box" style="margin-bottom:0; width:40px; height:40px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
            </div>
            <div>
                <h1 style="font-size:22px; font-weight:800; color:var(--wine); margin-bottom:2px;">
                    Edit Materi Edukasi
                </h1>
                <p style="font-size:13px; color:var(--text-muted);">
                    Perbarui konten, urutan modul, atau status publikasi materi.
                </p>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <form action="{{ route('admin.edukasi.update', $edukasi) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="judul">Judul Materi <span style="color:#1F7A63;">*</span></label>
            <input
                id="judul"
                type="text"
                name="judul"
                value="{{ old('judul', $edukasi->judul) }}"
                required
            >
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div class="form-group">
                <label for="kategori">Kategori <span style="color:#1F7A63;">*</span></label>
                <select name="kategori" id="kategori" required>
                    <option value="pengenalan" {{ old('kategori', $edukasi->kategori) == 'pengenalan' ? 'selected' : '' }}>Pengenalan Anemia</option>
                    <option value="gejala_risiko" {{ old('kategori', $edukasi->kategori) == 'gejala_risiko' ? 'selected' : '' }}>Gejala & Risiko</option>
                    <option value="pencegahan" {{ old('kategori', $edukasi->kategori) == 'pencegahan' ? 'selected' : '' }}>Pencegahan Harian</option>
                    <option value="aturan_minum" {{ old('kategori', $edukasi->kategori) == 'aturan_minum' ? 'selected' : '' }}>Aturan Minum TTD</option>
                    <option value="mitos_fakta" {{ old('kategori', $edukasi->kategori) == 'mitos_fakta' ? 'selected' : '' }}>Mitos vs Fakta</option>
                    <option value="umum" {{ old('kategori', $edukasi->kategori) == 'umum' ? 'selected' : '' }}>Umum</option>
                </select>
            </div>

            <div class="form-group">
                <label for="urutan">Nomor Urutan Modul</label>
                <input
                    id="urutan"
                    type="number"
                    name="urutan"
                    value="{{ old('urutan', $edukasi->urutan) }}"
                    min="1"
                >
            </div>
        </div>

        <div class="form-group">
            <label for="ringkasan">Ringkasan Singkat (Muncul di kartu preview)</label>
            <textarea
                id="ringkasan"
                name="ringkasan"
                rows="2"
            >{{ old('ringkasan', $edukasi->ringkasan) }}</textarea>
        </div>

        <div class="form-group">
            <label for="gambar">Foto Utama</label>

            @if($edukasi->gambar_url)
                <div style="margin-bottom:10px;">
                    <img src="{{ $edukasi->gambar_url }}" alt="Foto {{ $edukasi->judul }}" style="width:100%; max-height:220px; object-fit:cover; border-radius:14px; border:1px solid var(--line);">
                </div>
                <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; margin-bottom:10px; font-size:13px;">
                    <input type="checkbox" name="hapus_gambar" value="1" style="width:16px; height:16px; accent-color:var(--primary);">
                    Hapus foto saat menyimpan
                </label>
            @endif

            <input id="gambar" type="file" name="gambar" accept="image/jpeg,image/png,image/webp">
            <p class="form-hint">Kosongkan jika tidak ingin mengganti foto. JPG, PNG, atau WebP maksimal 2 MB.</p>
        </div>

        <div class="form-group">
            <label for="isi">Isi Lengkap Panduan (Mendukung Markdown) <span style="color:#1F7A63;">*</span></label>
            <textarea
                id="isi"
                name="isi"
                rows="12"
                required
            >{{ old('isi', $edukasi->isi) }}</textarea>
        </div>

        <div class="form-group" style="margin-top:10px;">
            <label style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                <input
                    type="checkbox"
                    name="is_published"
                    value="1"
                    {{ old('is_published', $edukasi->is_published) ? 'checked' : '' }}
                    style="width:18px; height:18px; accent-color:var(--primary);"
                >
                <span style="font-size:14px; font-weight:600;">Publikasikan Materi</span>
            </label>
        </div>

        <div style="display:flex; gap:12px; margin-top:24px;">
            <button type="submit" class="btn btn-primary" style="flex:1;">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.edukasi.index') }}" class="btn btn-outline">
                Kembali
            </a>
        </div>
    </form>

</div>

@endsection

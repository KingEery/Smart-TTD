@extends('layouts.app')

@section('title', 'Tambah Materi Edukasi - Smart TTD')

@section('content')

<div class="card form-card" style="max-width:760px;">

    <div style="margin-bottom:24px;">
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:8px;">
            <div class="feature-icon-box" style="margin-bottom:0; width:40px; height:40px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
            </div>
            <div>
                <h1 style="font-size:22px; font-weight:800; color:var(--wine); margin-bottom:2px;">
                    Tambah Materi Edukasi Baru
                </h1>
                <p style="font-size:13px; color:var(--text-muted);">
                    Tuliskan panduan kesehatan, tips pencegahan anemia, atau aturan TTD.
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

    <form action="{{ route('admin.edukasi.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="judul">Judul Materi <span style="color:#1F7A63;">*</span></label>
            <input
                id="judul"
                type="text"
                name="judul"
                value="{{ old('judul') }}"
                placeholder="Contoh: Mengenal Anemia & Fungsi Hemoglobin"
                required
            >
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div class="form-group">
                <label for="kategori">Kategori <span style="color:#1F7A63;">*</span></label>
                <select name="kategori" id="kategori" required>
                    <option value="pengenalan" {{ old('kategori') == 'pengenalan' ? 'selected' : '' }}>Pengenalan Anemia</option>
                    <option value="gejala_risiko" {{ old('kategori') == 'gejala_risiko' ? 'selected' : '' }}>Gejala & Risiko</option>
                    <option value="pencegahan" {{ old('kategori') == 'pencegahan' ? 'selected' : '' }}>Pencegahan Harian</option>
                    <option value="aturan_minum" {{ old('kategori') == 'aturan_minum' ? 'selected' : '' }}>Aturan Minum TTD</option>
                    <option value="mitos_fakta" {{ old('kategori') == 'mitos_fakta' ? 'selected' : '' }}>Mitos vs Fakta</option>
                    <option value="umum" {{ old('kategori') == 'umum' ? 'selected' : '' }}>Umum</option>
                </select>
            </div>

            <div class="form-group">
                <label for="urutan">Nomor Urutan Modul</label>
                <input
                    id="urutan"
                    type="number"
                    name="urutan"
                    value="{{ old('urutan', 1) }}"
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
                placeholder="Tuliskan 1-2 kalimat pengantar materi..."
            >{{ old('ringkasan') }}</textarea>
        </div>

        <div class="form-group">
            <label for="gambar">Foto Utama (opsional)</label>
            <input id="gambar" type="file" name="gambar" accept="image/jpeg,image/png,image/webp">
            <p class="form-hint">JPG, PNG, atau WebP. Maksimal 2 MB. Foto tampil di kartu edukasi dan artikel.</p>
        </div>

        <div class="form-group">
            <label for="isi">Isi Lengkap Panduan (Mendukung Markdown) <span style="color:#1F7A63;">*</span></label>
            <textarea
                id="isi"
                name="isi"
                rows="10"
                placeholder="Gunakan format teks Markdown seperti ### Subjudul, * Poin-poin, dan **tebal**..."
                required
            >{{ old('isi') }}</textarea>
            <span class="form-hint">Tip: Gunakan tanda pagar (###) untuk subjudul dan tanda bintang (*) untuk daftar list.</span>
        </div>

        <div class="form-group" style="margin-top:10px;">
            <label style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                <input
                    type="checkbox"
                    name="is_published"
                    value="1"
                    checked
                    style="width:18px; height:18px; accent-color:var(--primary);"
                >
                <span style="font-size:14px; font-weight:600;">Publikasikan Sekarang (Dapat langsung dibaca pengguna)</span>
            </label>
        </div>

        <div style="display:flex; gap:12px; margin-top:24px;">
            <button type="submit" class="btn btn-primary" style="flex:1;">
                Simpan Materi
            </button>
            <a href="{{ route('admin.edukasi.index') }}" class="btn btn-outline">
                Batal
            </a>
        </div>
    </form>

</div>

@endsection

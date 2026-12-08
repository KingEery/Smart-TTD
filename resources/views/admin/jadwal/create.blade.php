@extends('layouts.app')

@section('title', 'Tambah Jadwal TTD - Smart TTD')

@section('content')

<div class="card form-card">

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
                    Tambah Jadwal TTD Baru
                </h1>
                <p style="font-size:13px; color:var(--text-muted);">
                    Tentukan tanggal dan jam konsumsi suplemen TTD.
                </p>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <form action="{{ route('admin.jadwal.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="tanggal_jadwal">Tanggal Konsumsi <span style="color:#B3261E;">*</span></label>
            <input
                id="tanggal_jadwal"
                type="date"
                name="tanggal_jadwal"
                value="{{ old('tanggal_jadwal') }}"
                required
            >
            <span class="form-hint">Pilih hari pelaksanaan minum TTD.</span>
        </div>

        <div class="form-group">
            <label for="jam_jadwal">Jam Konsumsi (WIB) <span style="color:#B3261E;">*</span></label>
            <input
                id="jam_jadwal"
                type="time"
                name="jam_jadwal"
                value="{{ old('jam_jadwal') }}"
                required
            >
            <span class="form-hint">Waktu upload video akan dibuka 1 jam sebelum hingga 1 jam sesudah jam ini.</span>
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan Jadwal (Opsional)</label>
            <input
                id="keterangan"
                type="text"
                name="keterangan"
                value="{{ old('keterangan') }}"
                placeholder="Contoh: Jadwal TTD Pekan ke-3 Bulan November"
            >
        </div>

        <div class="form-group" style="margin-top:10px;">
            <label style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    checked
                    style="width:18px; height:18px; accent-color:var(--primary);"
                >
                <span style="font-size:14px; font-weight:600;">Aktifkan Jadwal (Dapat dilihat oleh seluruh remaja)</span>
            </label>
        </div>

        <div style="display:flex; gap:12px; margin-top:24px;">
            <button type="submit" class="btn btn-primary" style="flex:1;">
                Simpan Jadwal
            </button>
            <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline">
                Batal
            </a>
        </div>
    </form>

</div>

@endsection

@extends('layouts.app')

@section('title', 'Edit Jadwal TTD - Smart TTD')

@section('content')

<div class="card form-card">

    <div style="margin-bottom:24px;">
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:8px;">
            <div class="feature-icon-box" style="margin-bottom:0; width:40px; height:40px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 20h9"></path>
                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                </svg>
            </div>
            <div>
                <h1 style="font-size:22px; font-weight:800; color:var(--wine); margin-bottom:2px;">
                    Edit Jadwal TTD
                </h1>
                <p style="font-size:13px; color:var(--text-muted);">
                    Perbarui rincian waktu atau status keaktifan jadwal.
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

    <form action="{{ route('admin.jadwal.update', $jadwal) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="tanggal_jadwal">Tanggal Konsumsi <span style="color:#1F7A63;">*</span></label>
            <input
                id="tanggal_jadwal"
                type="date"
                name="tanggal_jadwal"
                value="{{ old('tanggal_jadwal', $jadwal->tanggal_jadwal->format('Y-m-d')) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="jam_jadwal">Jam Konsumsi (WIB) <span style="color:#1F7A63;">*</span></label>
            <input
                id="jam_jadwal"
                type="time"
                name="jam_jadwal"
                value="{{ old('jam_jadwal', substr($jadwal->jam_jadwal, 0, 5)) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan Jadwal</label>
            <input
                id="keterangan"
                type="text"
                name="keterangan"
                value="{{ old('keterangan', $jadwal->keterangan) }}"
                placeholder="Contoh: Jadwal TTD Pekan ke-3 Bulan November"
            >
        </div>

        <div class="form-group" style="margin-top:10px;">
            <label style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    {{ old('is_active', $jadwal->is_active) ? 'checked' : '' }}
                    style="width:18px; height:18px; accent-color:var(--primary);"
                >
                <span style="font-size:14px; font-weight:600;">Jadwal Aktif</span>
            </label>
        </div>

        <div style="display:flex; gap:12px; margin-top:24px;">
            <button type="submit" class="btn btn-primary" style="flex:1;">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline">
                Kembali ke Daftar
            </a>
        </div>
    </form>

</div>

@endsection

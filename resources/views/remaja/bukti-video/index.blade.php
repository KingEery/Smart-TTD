@extends('layouts.app')

@section('title', 'Riwayat Bukti Video - Smart TTD')

@section('content')

    <div class="card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div style="display:flex; align-items:center; gap:16px;">
            <div class="feature-icon-box" style="margin-bottom:0; width:48px; height:48px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="20" x2="18" y2="10"></line>
                    <line x1="12" y1="20" x2="12" y2="4"></line>
                    <line x1="6" y1="20" x2="6" y2="14"></line>
                </svg>
            </div>
            <div>
                <h1 style="font-size:22px; font-weight:800; color:var(--maroon); margin-bottom:4px;">
                    Riwayat Pengumpulan Bukti Video TTD
                </h1>
                <p style="font-size:14px; color:var(--text-muted);">
                    Pantau status verifikasi dan catatan petugas untuk setiap tautan Google Drive yang telah kamu kirimkan.
                </p>
            </div>
        </div>

        <div style="display:flex; gap:10px;">
            <a href="{{ route('remaja.bukti-video.create') }}" class="btn btn-primary btn-sm">
                + Kirim Bukti Baru
            </a>
            <a href="{{ route('dashboard.remaja') }}" class="btn btn-outline btn-sm">
                &larr; Dashboard
            </a>
        </div>
    </div>

    <div class="info-box info-box-neutral" style="margin-bottom:20px; flex-wrap:wrap;">
        <span style="font-weight:700;">Cara membaca status:</span>
        <span class="badge badge-warning">Menunggu Verifikasi</span>
        <span style="font-size:12.5px;">bukti sudah dikirim, petugas belum memeriksa.</span>
        <span class="badge badge-success">Terverifikasi</span>
        <span style="font-size:12.5px;">bukti sah dan catatan minum TTD dihitung.</span>
        <span class="badge badge-danger">Perlu Kirim Ulang</span>
        <span style="font-size:12.5px;">tautan harus diperbaiki saat jendela pengiriman dibuka.</span>
    </div>

    <div class="card">
        <h2 class="section-title">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
            Daftar Bukti Terkirim
        </h2>

        @include('remaja.partials.timeline-bukti', ['videos' => $videos])

        <div style="margin-top:24px;">
            {{ $videos->links() }}
        </div>
    </div>

@endsection

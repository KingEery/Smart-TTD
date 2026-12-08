@extends('layouts.app')

@section('title', 'Verifikasi Email - Smart TTD')

@section('content')

<div class="card form-card">

    <div style="text-align:center; margin-bottom:24px;">
        <div class="brand-icon" style="margin: 0 auto 14px; width:54px; height:54px;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="#B3261E"/>
                <path d="M11 7h2v3h3v2h-3v3h-2v-3H8v-2h3V7z" fill="#ffffff"/>
            </svg>
        </div>
        <span class="kicker" style="justify-content:center; margin-bottom:8px;">Satu langkah lagi</span>
        <h1 style="margin-bottom:6px;">
            Verifikasi Email Kamu
        </h1>
        <p style="font-size:14px; color:var(--text-muted);">
            Kami sudah mengirim tautan verifikasi ke
            <strong style="color:var(--maroon);">{{ $user->email }}</strong>.
        </p>
    </div>

    @if(session('status'))
        <div class="alert alert-success" style="margin-bottom:18px;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <div class="info-box info-box-neutral" style="margin-bottom:18px;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0; margin-top:2px;">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="16" x2="12" y2="12"></line>
            <line x1="12" y1="8" x2="12.01" y2="8"></line>
        </svg>
        <div>
            Klik tautan di email untuk membuka dashboard. Tautan berlaku 60 menit.
            Belum menerima email? Cek folder spam, atau kirim ulang di bawah ini.
        </div>
    </div>

    <form action="{{ route('verification.send') }}" method="POST">
        @csrf

        <button type="submit" class="btn btn-primary btn-block" style="padding:13px; font-size:15px;">
            Kirim Ulang Tautan Verifikasi
        </button>
    </form>

    <div style="display:grid; gap:10px; margin-top:10px;">
        <a href="{{ route('profil.edit') }}" class="btn btn-secondary btn-block">
            Ubah Alamat Email
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="btn btn-outline btn-block">
                Keluar
            </button>
        </form>
    </div>

</div>

@endsection

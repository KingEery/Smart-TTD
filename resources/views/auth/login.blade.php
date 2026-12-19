@extends('layouts.app')

@section('title', 'Login - Smart TTD')

@section('content')

<div class="card form-card">

    <div style="text-align:center; margin-bottom:26px;">
        <div class="brand-icon" style="margin: 0 auto 14px; width:54px; height:54px;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="#1F7A63"/>
                <path d="M11 7h2v3h3v2h-3v3h-2v-3H8v-2h3V7z" fill="#ffffff"/>
            </svg>
        </div>
        <span class="kicker" style="justify-content:center; margin-bottom:8px;">Masuk</span>
        <h1 style="margin-bottom:6px;">
            Masuk ke Smart TTD
        </h1>
        <p style="font-size:14px; color:var(--text-muted);">
            Silakan masuk untuk memantau jadwal & konsumsi TTD kamu.
        </p>
    </div>

    <div class="info-box info-box-neutral" style="margin-bottom:18px;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0; margin-top:2px;">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="16" x2="12" y2="12"></line>
            <line x1="12" y1="8" x2="12.01" y2="8"></line>
        </svg>
        <div>Halaman ini dipakai oleh akun <strong>remaja</strong> maupun <strong>petugas</strong>. Setelah masuk, kamu otomatis diarahkan ke dashboard sesuai peran akun.</div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">Alamat Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="nama@contoh.com"
                required
                autofocus
            >
            <div style="margin-top:8px; text-align:right;"><a href="{{ route('password.request') }}">Lupa password?</a></div>
        </div>

        <div class="form-group">
            <label for="password">Kata Sandi (Password)</label>
            <input
                id="password"
                type="password"
                name="password"
                placeholder="Masukkan kata sandi"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary btn-block" style="padding:13px; font-size:15px; margin-top:8px;">
            Masuk Sekarang &rarr;
        </button>
    </form>

    <div style="text-align:center; margin-top:24px; padding-top:20px; border-top:1px solid var(--border-soft); font-size:14px; color:#40544B;">
        Belum memiliki akun Smart TTD?
        <a href="{{ route('register') }}" style="color:var(--primary); font-weight:700; text-decoration:none; margin-left:4px;">
            Daftar di sini
        </a>
    </div>

</div>

@endsection

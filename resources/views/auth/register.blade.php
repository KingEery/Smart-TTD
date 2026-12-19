@extends('layouts.app')

@section('title', 'Daftar Akun - Smart TTD')

@section('content')

<div class="card form-card">

    <div style="text-align:center; margin-bottom:26px;">
        <div class="brand-icon" style="margin: 0 auto 14px; width:54px; height:54px;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="#1F7A63"/>
                <path d="M11 7h2v3h3v2h-3v3h-2v-3H8v-2h3V7z" fill="#ffffff"/>
            </svg>
        </div>
        <span class="kicker" style="justify-content:center; margin-bottom:8px;">Pendaftaran {{ $type === 'pengurus' ? 'Petugas Sekolah' : 'Siswa' }}</span>
        <h1 style="margin-bottom:6px;">
            {{ $type === 'pengurus' ? 'Daftar sebagai petugas sekolah' : 'Buat akun peserta' }}
        </h1>
        <p style="font-size:14px; color:var(--text-muted);">
            Bergabunglah untuk memulai kebiasaan sehat minum Tablet Tambah Darah teratur!
        </p>
    </div>

    <div class="info-box info-box-neutral" style="margin-bottom:18px;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0; margin-top:2px;">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="16" x2="12" y2="12"></line>
            <line x1="12" y1="8" x2="12.01" y2="8"></line>
        </svg>
        <div>{{ $type === 'pengurus' ? 'Pendaftaran petugas sekolah akan diperiksa admin. Setelah disetujui, kamu mendapatkan token sekolah untuk dibagikan kepada siswa.' : 'Gunakan token sekolah dari petugas sekolah agar akunmu berada di bawah naungan sekolah yang benar.' }}</div>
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

    <form action="{{ route('register.store') }}" method="POST">
        @csrf
        <input type="hidden" name="account_type" value="{{ $type === 'pengurus' ? 'pengurus' : 'siswa' }}">

        @if($type === 'pengurus')
            <div class="form-group">
                <label for="school_name">Nama Sekolah</label>
                <input id="school_name" type="text" name="school_name" value="{{ old('school_name') }}" required>
            </div>
            <div class="form-group">
                <label for="school_address">Alamat Sekolah</label>
                <textarea id="school_address" name="school_address" rows="3">{{ old('school_address') }}</textarea>
            </div>
        @endif

        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Contoh: Siti Aisyah"
                required
                autofocus
            >
        </div>
        <div class="form-group">
            <label for="email">Alamat Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="nama@contoh.com"
                required
            >
            <p class="form-hint">Tautan verifikasi akan dikirim ke email ini.</p>
        </div>
        @if($type !== 'pengurus')
        <div class="form-group">
            <label for="kelas">Kelas</label>
            <input
                id="kelas"
                type="text"
                name="kelas"
                value="{{ old('kelas') }}"
                placeholder="Contoh: XI IPA 2"
                required
            >
        </div>
        <div class="form-group">
            <label for="school_code">Token Sekolah</label>
            <input
                id="school_code"
                type="text"
                name="school_code"
                value="{{ old('school_code') }}"
                placeholder="Contoh: ABCD2345"
                maxlength="20"
                autocomplete="off"
                required
                style="text-transform:uppercase;"
            >
            <p class="form-hint">Masukkan token sekolah dari petugas sekolah yang sudah disetujui admin Smart TTD.</p>
        </div>
        @endif

        <div class="form-group">
            <label for="no_hp">Nomor HP</label>
            <input
                id="no_hp"
                type="text"
                name="no_hp"
                value="{{ old('no_hp') }}"
                placeholder="Contoh: 081234567890"
                inputmode="tel"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">Kata Sandi (Password)</label>
            <input
                id="password"
                type="password"
                name="password"
                placeholder="Minimal 8 karakter"
                required
            >
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Kata Sandi</label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                placeholder="Ulangi kata sandi di atas"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary btn-block" style="padding:13px; font-size:15px; margin-top:8px;">
            Daftar Akun Sekarang &rarr;
        </button>
    </form>

    <div style="text-align:center; margin-top:24px; padding-top:20px; border-top:1px solid var(--border-soft); font-size:14px; color:#40544B;">
        @if($type !== 'pengurus')
            Ingin mendaftar sebagai petugas sekolah?
            <a href="{{ route('register.pengurus') }}" style="color:var(--primary); font-weight:700; text-decoration:none; margin-left:4px;">Daftar petugas sekolah</a><br><br>
        @endif
        Sudah memiliki akun?
        <a href="{{ route('login') }}" style="color:var(--primary); font-weight:700; text-decoration:none; margin-left:4px;">
            Masuk di sini
        </a>
    </div>

</div>

@endsection

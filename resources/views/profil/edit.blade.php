@extends('layouts.app')

@section('title', 'Profil Saya - Smart TTD')

@section('content')

<div class="card" style="max-width:680px; margin:0 auto 28px;">
    <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; margin-bottom:20px;">
        <div>
            <h1 class="section-title" style="margin-bottom:4px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                Profil Saya
            </h1>
            <p class="page-caption">Kelola data akun dan kata sandi kamu.</p>
        </div>

        <span class="badge {{ $user->isPetugas() ? 'badge-neutral' : 'badge-success' }}">
            {{ $user->isPetugas() ? 'Petugas' : 'Remaja' }}
        </span>
    </div>

    @if(! $user->hasVerifiedEmail())
        <div class="alert alert-danger" style="margin-bottom:18px;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <span>
                Email belum diverifikasi.
                <a href="{{ route('verification.notice') }}" style="color:inherit; font-weight:700;">Kirim ulang tautan verifikasi</a>.
            </span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom:18px;">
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

    <form action="{{ route('profil.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name', $user->name) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="email">Alamat Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', $user->email) }}"
                required
            >
            @if($user->isRemaja())
                <p class="form-hint">
                    Mengubah email membuat akun perlu verifikasi ulang sebelum bisa membuka dashboard.
                </p>
            @endif
        </div>

        @if($user->isRemaja())
            <div class="form-group">
                <label for="kelas">Kelas</label>
                <input
                    id="kelas"
                    type="text"
                    name="kelas"
                    value="{{ old('kelas', $user->kelas) }}"
                    placeholder="Contoh: XI IPA 2"
                    required
                >
            </div>

            <div class="form-group">
                <label for="sekolah">Sekolah</label>
                <input
                    id="sekolah"
                    type="text"
                    name="sekolah"
                    value="{{ old('sekolah', $user->sekolah) }}"
                    placeholder="Contoh: SMA Negeri 1"
                    required
                >
            </div>

            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input
                    id="no_hp"
                    type="text"
                    name="no_hp"
                    value="{{ old('no_hp', $user->no_hp) }}"
                    placeholder="Contoh: 081234567890"
                    inputmode="tel"
                    required
                >
                <p class="form-hint">Dipakai pengelola untuk menghubungi peserta bila diperlukan.</p>
            </div>
        @endif

        <button type="submit" class="btn btn-primary btn-block" style="padding:12px; font-size:14px;">
            Simpan Perubahan
        </button>
    </form>
</div>

<div class="card" style="max-width:680px; margin:0 auto 28px;">
    <h2 class="section-title">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
        </svg>
        Ganti Kata Sandi
    </h2>
    <p class="page-caption" style="margin-bottom:18px;">
        Minimal 8 karakter. Kamu perlu memasukkan kata sandi lama untuk konfirmasi.
    </p>

    <form action="{{ route('profil.password') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="current_password">Kata Sandi Saat Ini</label>
            <input
                id="current_password"
                type="password"
                name="current_password"
                autocomplete="current-password"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">Kata Sandi Baru</label>
            <input
                id="password"
                type="password"
                name="password"
                autocomplete="new-password"
                placeholder="Minimal 8 karakter"
                required
            >
        </div>

        <div class="form-group">
            <label for="password_confirmation">Ulangi Kata Sandi Baru</label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                autocomplete="new-password"
                required
            >
        </div>

        <button type="submit" class="btn btn-secondary btn-block" style="padding:12px; font-size:14px;">
            Ubah Kata Sandi
        </button>
    </form>
</div>

@endsection

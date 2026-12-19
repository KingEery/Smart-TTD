@extends('layouts.app')

@section('title', 'Reset Password - Smart TTD')

@section('content')
<div class="card" style="max-width:520px; margin:0 auto;">
    <span class="kicker">Pemulihan akun</span>
    <h1 class="section-title">Buat password baru</h1>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required autofocus>
            @error('email')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        <div class="form-group">
            <label for="password">Password baru</label>
            <input id="password" type="password" name="password" required autocomplete="new-password">
            @error('password')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        <div class="form-group">
            <label for="password_confirmation">Ulangi password baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
        </div>
        <button type="submit" class="btn btn-primary btn-block">Simpan password baru</button>
    </form>
</div>
@endsection

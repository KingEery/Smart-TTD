@extends('layouts.app')

@section('title', 'Lupa Password - Smart TTD')

@section('content')
<div class="card" style="max-width:520px; margin:0 auto;">
    <span class="kicker">Pemulihan akun</span>
    <h1 class="section-title">Lupa password?</h1>
    <p class="page-caption">Masukkan email akunmu. Kami akan mengirim link untuk membuat password baru.</p>

    @if(session('status'))
        <div class="info-box info-box-success" style="margin-bottom:16px;">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        <button type="submit" class="btn btn-primary btn-block">Kirim link reset</button>
    </form>
</div>
@endsection

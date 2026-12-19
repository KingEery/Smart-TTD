@extends('layouts.app')

@section('title', 'Dashboard Petugas - Smart TTD')

@section('content')
<div class="hero-banner">
    <span class="kicker">Panel Petugas</span>
    <h1 class="hero-title">Selamat Datang, {{ auth()->user()->name }}!</h1>
    <p class="hero-subtitle">Periksa dan verifikasi bukti konsumsi TTD yang dikirim peserta.</p>
    <a href="{{ route('admin.bukti-video.index') }}" class="btn btn-primary">
        Buka Bukti Menunggu Verifikasi ({{ $menungguVerifikasi }})
    </a>
    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:14px;">
        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-outline">Buat Jadwal TTD</a>
        <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline">Lihat Siswa Sekolah</a>
        <a href="{{ route('admin.sekolah.edit') }}" class="btn btn-outline">Lihat Kode Sekolah</a>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Menunggu Persetujuan')

@section('content')
<div class="card form-card">
    @if($ditolak)
        <h1>Pendaftaran pengurus ditolak</h1>
        <p>Hubungi admin Smart TTD jika kamu perlu mengonfirmasi data pendaftaran sekolahmu.</p>
    @else
        <h1>Pendaftaran sedang diperiksa</h1>
        <p>Admin Smart TTD akan memeriksa pendaftaranmu. Setelah disetujui, token sekolah akan tersedia di dashboard pengurus untuk dibagikan kepada siswa.</p>
    @endif
    <form action="{{ route('logout') }}" method="POST">@csrf<button class="btn btn-secondary" type="submit">Keluar</button></form>
</div>
@endsection

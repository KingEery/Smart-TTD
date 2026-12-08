@extends('layouts.app')

@section('title', 'Sekolah Saya - Smart TTD')

@section('content')

    @if(! $school)
        <div class="card" style="max-width:680px; margin:0 auto;">
            <span class="kicker">Setup sekolah</span>
            <h1 class="section-title" style="margin-bottom:6px;">Buat profil sekolah</h1>
            <p class="page-caption" style="margin-bottom:20px;">
                Setelah sekolah dibuat, Smart TTD akan membuat kode undangan unik.
                Bagikan kode itu ke siswa agar mereka bisa bergabung, lalu setujui keanggotaannya.
            </p>

            <form action="{{ route('admin.sekolah.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nama">Nama sekolah</label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: SMA Negeri 1 Bandung" required>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat (opsional)</label>
                    <textarea id="alamat" name="alamat" rows="3" placeholder="Alamat sekolah">{{ old('alamat') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Buat sekolah &amp; kode undangan</button>
            </form>
        </div>
    @else
        <div class="card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
            <div>
                <span class="kicker">Sekolah saya</span>
                <h1 class="section-title" style="margin-bottom:4px;">{{ $school->nama }}</h1>
                <p class="page-caption" style="margin-bottom:0;">
                    {{ $school->alamat ?: 'Alamat belum diisi' }}
                </p>
            </div>

            <span class="badge {{ $school->is_active ? 'badge-success' : 'badge-danger' }}">
                {{ $school->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>

        <div class="card">
            <h2 class="section-title">Profil sekolah</h2>
            <p class="page-caption" style="margin-bottom:18px;">
                Nama sekolah tampil di dashboard siswa dan halaman verifikasi.
            </p>

            <form action="{{ route('admin.sekolah.update', $school) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama">Nama sekolah</label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama', $school->nama) }}" required>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3">{{ old('alamat', $school->alamat) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Simpan profil</button>
            </form>
        </div>

        <div class="card">
            <h2 class="section-title">Kode undangan siswa</h2>
            <p class="page-caption" style="margin-bottom:18px;">
                Siswa memasukkan kode ini saat mendaftar atau setelah login.
                Kode hanya menghubungkan akun ke sekolah; keanggotaan tetap perlu kamu setujui.
            </p>

            <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:18px;">
                <code id="kodeSekolah" style="font-family:var(--font-mono); font-size:24px; font-weight:600; letter-spacing:0.12em; color:var(--accent-deep); background:var(--accent-soft); border:1px solid var(--line); border-radius:14px; padding:14px 18px;">{{ $school->kode_unik }}</code>
                <button type="button" class="btn btn-secondary btn-sm" onclick="copyKode()">Salin kode</button>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <form action="{{ route('admin.sekolah.token', $school) }}" method="POST" onsubmit="return confirm('Kode lama tidak akan berlaku lagi. Buat kode baru?')">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">Buat kode baru</button>
                </form>

                <form action="{{ route('admin.sekolah.toggle', $school) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn {{ $school->is_active ? 'btn-danger' : 'btn-secondary' }} btn-sm">
                        {{ $school->is_active ? 'Nonaktifkan sekolah' : 'Aktifkan sekolah' }}
                    </button>
                </form>
            </div>
        </div>

        <div class="info-box info-box-neutral">
            <div>
                <strong>Alur verifikasi siswa:</strong>
                siswa memasukkan kode &rarr; status <em>menunggu</em> &rarr; kamu setujui di halaman
                <a href="{{ route('admin.siswa.index') }}">Siswa</a>.
                Sebelum disetujui, siswa hanya bisa membaca dashboard dan edukasi.
            </div>
        </div>
    @endif

@endsection

@push('scripts')
<script>
    function copyKode() {
        const kode = document.getElementById('kodeSekolah');
        if (!kode) return;
        navigator.clipboard?.writeText(kode.textContent.trim());
    }
</script>
@endpush

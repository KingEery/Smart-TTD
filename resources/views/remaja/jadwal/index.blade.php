@extends('layouts.app')

@section('title', 'Jadwal Minum TTD - Smart TTD')

@section('content')

    <div class="card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div style="display:flex; align-items:center; gap:16px;">
            <div class="feature-icon-box" style="margin-bottom:0; width:48px; height:48px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
            </div>
            <div>
                <h1 style="font-size:22px; font-weight:800; color:var(--maroon); margin-bottom:4px;">
                    Jadwal Minum Tablet Tambah Darah (TTD)
                </h1>
                <p style="font-size:14px; color:var(--text-muted);">
                    Halo {{ Auth::user()->name }}, berikut jadwal konsumsi TTD mingguan dari petugas kesehatan. Bukti hanya bisa dikirim 1 jam sebelum sampai 1 jam sesudah jam jadwal.
                </p>
            </div>
        </div>

        <a href="{{ route('dashboard.remaja') }}" class="btn btn-outline btn-sm">
            &larr; Kembali ke Dashboard
        </a>
    </div>

    <div class="card">
        <h2 class="section-title">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
            Daftar Jadwal Konsumsi
        </h2>

        @forelse($jadwals as $jadwal)
            @php($siklus = $siklusPerJadwal[$jadwal->id])
            <div class="reminder-card" style="border-left: 4px solid var(--primary); margin-bottom:16px;">
                <div class="reminder-row">
                    <div class="reminder-left">
                        <div class="reminder-icon-box">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                        </div>
                        <div>
                            <div class="reminder-title" style="font-size:16px;">
                                {{ $jadwal->tanggal_jadwal->translatedFormat('l, d F Y') }}
                            </div>
                            <div class="reminder-sub" style="font-size:13px; margin-top:4px;">
                                <strong>Jam:</strong> Pukul {{ substr($jadwal->jam_jadwal, 0, 5) }} WIB &bull;
                                <span>{{ $jadwal->keterangan ?? 'Konsumsi 1 Tablet Tambah Darah' }}</span>
                            </div>
                            <div class="reminder-sub" style="font-size:12.5px; margin-top:2px;">
                                Jendela kirim bukti: <strong>{{ $siklus->mulai()->format('H:i') }}–{{ $siklus->selesai()->format('H:i') }} WIB</strong>
                            </div>
                        </div>
                    </div>

                    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                        <span class="badge {{ $siklus->badgeClass() }}">{{ $siklus->label() }}</span>

                        @if(in_array($siklus->aksi(), ['kirim', 'perbaiki'], true))
                            <a
                                href="{{ route('remaja.bukti-video.create', ['jadwal_id' => $jadwal->id]) }}"
                                class="btn btn-primary btn-sm"
                            >
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                                </svg>
                                {{ $siklus->aksiLabel() }}
                            </a>
                        @elseif($siklus->aksi() === 'riwayat')
                            <a href="{{ route('remaja.bukti-video.index') }}" class="btn btn-outline btn-sm">
                                {{ $siklus->aksiLabel() }}
                            </a>
                        @else
                            <span
                                class="btn btn-outline btn-sm btn-disabled"
                                aria-disabled="true"
                                title="Bukti hanya bisa dikirim 1 jam sebelum sampai 1 jam sesudah jadwal"
                            >
                                Di Luar Jendela
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div style="text-align:center; padding:40px 16px; color:#746A5E;">
                
                <h3 style="font-size:17px; font-weight:700; color:#1A1512; margin-bottom:6px;">Belum Ada Jadwal Tersedia</h3>
                <p style="font-size:14px; max-width:400px; margin:0 auto;">
                    Saat ini belum ada jadwal konsumsi TTD baru yang dibuat. Silakan periksa kembali nanti atau hubungi petugas.
                </p>
            </div>
        @endforelse

        <div style="margin-top:24px;">
            {{ $jadwals->links() }}
        </div>
    </div>

@endsection

@extends('layouts.app')

@section('title', 'Dashboard Remaja - Smart TTD')

@section('content')

    @php
        $currentUser = auth()->user();
        $school = $currentUser->school;

        $aksiUrl = $misi
            ? match ($misi->aksi()) {
                'kirim', 'perbaiki' => route('remaja.bukti-video.create', ['jadwal_id' => $misi->jadwal->id]),
                'riwayat' => route('remaja.bukti-video.index'),
                default => route('remaja.jadwal.index'),
            }
            : route('remaja.jadwal.index');

        $nudge = $misi?->nudge();
    @endphp

    @if(! $currentUser->isSchoolApproved() || ! $currentUser->hasSchool())
        <div class="card" style="margin-bottom:24px;">
            <span class="kicker">Status sekolah</span>
            <h2 class="section-title" style="margin-bottom:6px;">
                {{ $school?->nama ?? 'Belum terhubung ke sekolah' }}
            </h2>
            <p class="page-caption" style="margin-bottom:18px;">
                @if($currentUser->isSchoolPending())
                    Kode sekolah sudah diterima. Petugas sekolah masih memeriksa keanggotaanmu.
                    Selama menunggu, kamu bisa membaca materi edukasi dan melengkapi profil.
                @elseif($currentUser->isSchoolRejected())
                    Keanggotaanmu di sekolah ini ditolak. Masukkan kode sekolah lain dari petugas.
                @else
                    Masukkan kode undangan dari petugas sekolah untuk mengaktifkan jadwal dan pengiriman bukti.
                @endif
            </p>

            @if($currentUser->isSchoolPending())
                <span class="badge badge-warning">Menunggu verifikasi petugas</span>
            @else
                <form action="{{ route('profil.school') }}" method="POST" style="display:flex; gap:10px; flex-wrap:wrap; align-items:flex-end;">
                    @csrf
                    <div class="form-group" style="flex:1; min-width:220px; margin-bottom:0;">
                        <label for="school_code">Kode sekolah</label>
                        <input
                            id="school_code"
                            type="text"
                            name="school_code"
                            value="{{ old('school_code') }}"
                            placeholder="Contoh: ABCD2345"
                            maxlength="20"
                            required
                            autocomplete="off"
                            style="text-transform:uppercase;"
                        >
                        @error('school_code')
                            <p class="form-hint" style="color:var(--danger);">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Hubungkan sekolah</button>
                </form>
            @endif
        </div>
    @endif

    @if($nudge)
        <div class="info-box info-box-{{ $nudge['kind'] }}" style="margin-bottom:20px;" role="status">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0; margin-top:2px;">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="16" x2="12" y2="12"></line>
                <line x1="12" y1="8" x2="12.01" y2="8"></line>
            </svg>
            <div>{{ $nudge['pesan'] }}</div>
        </div>
    @endif

    <!-- Hero + Misi Minggu Ini -->
    <div class="hero-banner">
        <span class="kicker">Dashboard Remaja{{ $school ? ' · '.$school->nama : '' }}</span>

        <h1 class="hero-title">
            Hai, {{ Auth::user()->name }}!
        </h1>
        <p class="hero-subtitle">
            Fokus ke satu hal: selesaikan misi TTD minggu ini.
        </p>

        @if($currentUser->isSchoolApproved())
            @if($misi)
                <div class="mission-card">
                    <div class="mission-top">
                        <div>
                            <div class="mission-label">Misi Minggu Ini</div>
                            <div class="mission-title">{{ $misi->judul() }}</div>
                            <div class="mission-desc">{{ $misi->deskripsi() }}</div>
                        </div>

                        <span class="badge {{ $misi->badgeClass() }}">{{ $misi->label() }}</span>
                    </div>

                    <div class="mission-meta">
                        <span> {{ $misi->jadwal->tanggal_jadwal->translatedFormat('l, d F Y') }}</span>
                        <span> Pukul {{ substr($misi->jadwal->jam_jadwal, 0, 5) }} WIB</span>
                        <span> Jendela kirim {{ $misi->mulai()->format('H:i') }}–{{ $misi->selesai()->format('H:i') }} WIB</span>
                    </div>

                    <div class="mission-countdown">
                         {{ $misi->hitungMundur() }}
                    </div>

                    <div class="mission-actions">
                        <a href="{{ $aksiUrl }}" class="btn btn-primary">
                            {{ $misi->aksiLabel() }}
                        </a>

                        <a href="{{ route('remaja.jadwal.index') }}" class="btn btn-outline btn-sm">
                            Lihat semua jadwal
                        </a>
                    </div>
                </div>
            @else
                <div class="mission-card">
                    <div class="mission-top">
                        <div>
                            <div class="mission-label">Misi Minggu Ini</div>
                            <div class="mission-title">Belum ada jadwal TTD</div>
                            <div class="mission-desc">
                                Petugas belum menambahkan jadwal berikutnya. Sementara itu, kamu bisa membaca edukasi atau melihat riwayat bukti.
                            </div>
                        </div>

                        <span class="badge badge-neutral">Menunggu jadwal</span>
                    </div>

                    <div class="mission-actions">
                        <a href="{{ route('remaja.edukasi.index') }}" class="btn btn-secondary">
                            Baca edukasi
                        </a>
                        <a href="{{ route('remaja.bukti-video.index') }}" class="btn btn-outline">
                            Lihat riwayat
                        </a>
                    </div>
                </div>
            @endif
        @else
            <div class="mission-card">
                <div class="mission-label">Akses terbatas</div>
                <div class="mission-title">Menunggu verifikasi sekolah</div>
                <div class="mission-desc">
                    Jadwal dan pengiriman bukti aktif setelah petugas sekolah menyetujui keanggotaanmu.
                    Sementara ini, baca materi edukasi atau lengkapi profil.
                </div>
                <div class="mission-actions">
                    <a href="{{ route('remaja.edukasi.index') }}" class="btn btn-primary">Baca edukasi</a>
                    <a href="{{ route('profil.edit') }}" class="btn btn-outline">Buka profil</a>
                </div>
            </div>
        @endif
    </div>

    <!-- Kalender 12 minggu -->
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="section-title" style="margin-bottom:4px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    12 Minggu Terakhir
                </h2>
                <p class="page-caption" style="margin-bottom:0;">
                    Setiap lingkaran adalah satu jadwal TTD. Lihat ritme kebiasaanmu dari minggu ke minggu.
                </p>
            </div>

            <a href="{{ route('remaja.jadwal.index') }}" class="btn btn-secondary btn-sm">
                Lihat semua jadwal &rarr;
            </a>
        </div>

        @if($siklusKalender->isEmpty())
            <div style="text-align:center; padding:30px 16px; color:#6C8078;">
                
                <p style="font-size:13px;">Belum ada riwayat jadwal yang bisa ditampilkan.</p>
            </div>
        @else
            <p class="streak-summary" style="margin-top:12px;">
                @if($streak > 0)
                    Kamu sudah <strong>{{ $streak }} minggu berturut-turut</strong> terverifikasi.
                @else
                    Belum ada streak terverifikasi. Mulai dari minggu ini, ya.
                @endif
            </p>

            <div class="streak-calendar">
                @foreach($siklusKalender as $siklus)
                    <div
                        class="streak-cell"
                        title="{{ $siklus->jadwal->tanggal_jadwal->format('d/m/Y') }} — {{ $siklus->label() }}"
                    >
                        <div class="streak-dot {{ $siklus->kelasKalender() }}">
                            {{ $siklus->simbolKalender() }}
                        </div>
                        <span class="streak-date">{{ $siklus->jadwal->tanggal_jadwal->format('d/m') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="streak-legend">
                <span class="streak-legend-item">
                    <span class="streak-legend-dot is-terverifikasi"></span> Terverifikasi
                </span>
                <span class="streak-legend-item">
                    <span class="streak-legend-dot is-menunggu"></span> Menunggu verifikasi
                </span>
                <span class="streak-legend-item">
                    <span class="streak-legend-dot is-siap"></span> Siap dikirim
                </span>
                <span class="streak-legend-item">
                    <span class="streak-legend-dot is-terlewat"></span> Terlewat / perlu perbaikan
                </span>
                <span class="streak-legend-item">
                    <span class="streak-legend-dot is-belum"></span> Belum waktunya
                </span>
            </div>
        @endif
    </div>

    <!-- Progres -->
    <div style="margin-bottom:28px;">
        <h2 class="section-title">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="20" x2="18" y2="10"></line>
                <line x1="12" y1="20" x2="12" y2="4"></line>
                <line x1="6" y1="20" x2="6" y2="14"></line>
            </svg>
            Progresmu
        </h2>
        <p class="page-caption" style="margin-bottom:14px;">
            Ringkasan singkat dari bukti yang sudah kamu kirim.
        </p>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">
                    <span>Streak Mingguan</span>
                    
                </div>
                <div class="stat-value">
                    {{ $streak }}
                    <span style="font-size:13px; font-weight:600; color:#6C8078;">minggu</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">
                    <span>Bukti Terverifikasi</span>
                    
                </div>
                <div class="stat-value">{{ $videoTerverifikasi }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">
                    <span>Menunggu Verifikasi</span>
                    
                </div>
                <div class="stat-value">{{ $menungguVerifikasi }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">
                    <span>Perlu Kirim Ulang</span>
                    
                </div>
                <div class="stat-value">{{ $perluUnggahUlang }}</div>
            </div>
        </div>
    </div>

    <!-- Riwayat terbaru -->
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; flex-wrap:wrap; gap:12px;">
            <h2 class="section-title" style="margin-bottom:0;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"></circle>
                    <polyline points="12 7 12 12 15 14"></polyline>
                </svg>
                Riwayat Terbaru
            </h2>

            <a href="{{ route('remaja.bukti-video.index') }}" class="btn btn-secondary btn-sm">
                Lihat riwayat lengkap &rarr;
            </a>
        </div>

        @include('remaja.partials.timeline-bukti', ['videos' => $videos])
    </div>

    <!-- Menu cepat -->
    <div>
        <h2 class="section-title">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
            </svg>
            Menu Cepat
        </h2>
        <p class="page-caption" style="margin-bottom:14px;">
            Halaman lain yang mungkin kamu butuhkan.
        </p>

        <div class="feature-grid">
            <a href="{{ route('remaja.jadwal.index') }}" class="feature-card">
                <div class="feature-icon-box">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                </div>
                <div class="feature-name">Jadwal Minum</div>
                <div class="feature-desc">Cek tanggal, jam, dan status jendela pengiriman bukti.</div>
            </a>

            <a href="{{ route('remaja.bukti-video.index') }}" class="feature-card">
                <div class="feature-icon-box">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"></circle>
                        <polyline points="12 7 12 12 15 14"></polyline>
                    </svg>
                </div>
                <div class="feature-name">Riwayat Bukti</div>
                <div class="feature-desc">Pantau status verifikasi dan catatan dari petugas.</div>
            </a>

            <a href="{{ route('remaja.edukasi.index') }}" class="feature-card">
                <div class="feature-icon-box">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                    </svg>
                </div>
                <div class="feature-name">Edukasi Anemia</div>
                <div class="feature-desc">Informasi manfaat TTD dan cara mencegah anemia.</div>
            </a>
        </div>
    </div>

@endsection

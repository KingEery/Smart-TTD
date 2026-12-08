@extends('layouts.app')

@section('title', 'Dashboard Petugas - Smart TTD')

@section('content')

    <!-- Admin Welcome Banner -->
    <div class="hero-banner">
        <span class="kicker">Panel Petugas{{ auth()->user()->school ? ' · '.auth()->user()->school->nama : ' · Semua sekolah' }}</span>

        <h1 class="hero-title">
            Selamat Datang, {{ Auth::user()->name }}!
        </h1>
        <p class="hero-subtitle">
            Kelola jadwal konsumsi Tablet Tambah Darah (TTD) dan pantau kepatuhan peserta melalui verifikasi tautan Google Drive secara berkala.
        </p>

        <!-- Quick Action Buttons -->
        <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:14px;">
            <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Tambah Jadwal TTD Baru
            </a>

            <a href="{{ route('admin.bukti-video.index') }}" class="btn btn-secondary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                </svg>
                Verifikasi Bukti Konsumsi
                @if($menungguVerifikasi > 0)
                    <span style="background:var(--accent); color:#fff; border-radius:0; padding:2px 6px; font-size:10px; margin-left:4px; font-family:var(--font-mono);">
                        {{ $menungguVerifikasi }}
                    </span>
                @endif
            </a>

            <a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                Daftar Jadwal
            </a>

            <a href="{{ route('admin.edukasi.index') }}" class="btn btn-outline">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
                Kelola Edukasi
            </a>
        </div>
    </div>

    @if($pendingStudents > 0)
        <div class="info-box info-box-warning" style="margin-bottom:24px;">
            <div>
                <strong>{{ $pendingStudents }} siswa menunggu verifikasi.</strong>
                Setujui keanggotaan mereka agar fitur jadwal dan bukti aktif.
                <a href="{{ route('admin.siswa.index', ['status' => 'menunggu']) }}" style="font-weight:700;">Buka daftar siswa &rarr;</a>
            </div>
        </div>
    @endif

    <!-- Alur kerja petugas -->
    <div class="card">
        <h2 class="section-title">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
            Alur Kerja Petugas
        </h2>
        <p class="page-caption">
            Tiga langkah utama mengelola program TTD. Remaja hanya bisa mengirim bukti setelah jadwal dibuat.
        </p>

        <div class="flow-grid">
            <div class="flow-card">
                <div class="flow-num">1</div>
                <div>
                    <div class="flow-title">Buat jadwal</div>
                    <div class="flow-desc">Tentukan tanggal dan jam konsumsi TTD. Jadwal aktif otomatis muncul di dashboard remaja.</div>
                </div>
            </div>
            <div class="flow-card">
                <div class="flow-num">2</div>
                <div>
                    <div class="flow-title">Terima bukti</div>
                    <div class="flow-desc">Remaja mengirim tautan Google Drive 1 jam sebelum sampai 1 jam sesudah jadwal.</div>
                </div>
            </div>
            <div class="flow-card">
                <div class="flow-num">3</div>
                <div>
                    <div class="flow-title">Verifikasi</div>
                    <div class="flow-desc">Periksa tautan, lalu pilih terverifikasi atau minta kirim ulang beserta catatan.</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Keseluruhan -->
    <div style="margin-bottom: 28px;">
        <h2 class="section-title">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="20" x2="18" y2="10"></line>
                <line x1="12" y1="20" x2="12" y2="4"></line>
                <line x1="6" y1="20" x2="6" y2="14"></line>
            </svg>
            Statistik Monitoring Program
        </h2>
        <p class="page-caption" style="margin-bottom:14px;">
            Angka di bawah dihitung dari seluruh peserta, jadwal, dan bukti yang masuk.
        </p>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">
                    <span>Total Peserta</span>
                    
                </div>
                <div class="stat-value">{{ $totalRemaja }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">
                    <span>Total Jadwal</span>
                    
                </div>
                <div class="stat-value">{{ $totalJadwal }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">
                    <span>Catatan Konsumsi</span>
                    
                </div>
                <div class="stat-value">{{ $totalKonsumsi }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">
                    <span>Menunggu Verifikasi</span>
                    
                </div>
                <div class="stat-value" style="color:#A9741C;">{{ $menungguVerifikasi }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">
                    <span>Terverifikasi</span>
                    
                </div>
                <div class="stat-value" style="color:#2F7D5B;">{{ $videoTerverifikasi }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-label">
                    <span>Perlu Kirim Ulang</span>
                    
                </div>
                <div class="stat-value" style="color:#B24A3F;">{{ $perluUnggahUlang }}</div>
            </div>
        </div>
    </div>

    <!-- Grafik Monitoring -->
    <div class="card">
        <h2 class="section-title">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="20" x2="18" y2="10"></line>
                <line x1="12" y1="20" x2="12" y2="4"></line>
                <line x1="6" y1="20" x2="6" y2="14"></line>
            </svg>
            Grafik Monitoring Peserta
        </h2>
        <p class="page-caption" style="margin-bottom:18px;">
            Tren pertumbuhan peserta, hasil verifikasi bukti, dan partisipasi tiap jadwal dalam satu tampilan.
        </p>

        <div class="chart-grid">
            <!-- Pertumbuhan peserta -->
            <div class="chart-card">
                <div class="chart-head">
                    <div>
                        <div class="chart-title">Pertumbuhan Peserta</div>
                        <div class="chart-subtitle">Pendaftar baru 6 bulan terakhir</div>
                    </div>
                    <span class="chart-total">
                        {{ $totalRemaja }}
                        <small>Total</small>
                    </span>
                </div>

                @if($totalRemaja > 0)
                    <div class="bar-chart" role="img" aria-label="Grafik pendaftar baru per bulan selama enam bulan terakhir">
                        @foreach($pesertaPerBulan as $bulan)
                            <div class="bar-col" title="{{ $bulan['baru'] }} pendaftar baru &middot; total kumulatif {{ $bulan['kumulatif'] }} peserta">
                                <span class="bar-value">{{ $bulan['baru'] }}</span>
                                <div class="bar-track">
                                    <div class="bar-fill" style="height: {{ $bulan['baru'] > 0 ? max(4, $bulan['tinggi']) : 0 }}%;"></div>
                                </div>
                                <span class="bar-label">{{ $bulan['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="chart-empty">
                        <strong>Belum ada peserta</strong>
                        <span>Grafik muncul setelah remaja mendaftar.</span>
                    </div>
                @endif
            </div>

            <!-- Distribusi status verifikasi -->
            <div class="chart-card">
                <div class="chart-head">
                    <div>
                        <div class="chart-title">Status Verifikasi Bukti</div>
                        <div class="chart-subtitle">{{ $totalBukti }} bukti masuk</div>
                    </div>
                </div>

                @if($totalBukti > 0)
                    <div class="donut-wrap">
                        <div class="donut" role="img" aria-label="Donut komposisi status verifikasi bukti" style="background: conic-gradient({{ $donutGradient }});">
                            <div class="donut-hole">
                                <strong>{{ $totalBukti }}</strong>
                                <span>Bukti</span>
                            </div>
                        </div>

                        <div class="donut-legend">
                            @foreach($statusBukti as $status)
                                <div class="legend-row">
                                    <span class="legend-dot" style="background: {{ $status['warna'] }};"></span>
                                    <span class="legend-label">{{ $status['label'] }}</span>
                                    <span class="legend-value">{{ $status['jumlah'] }} <small>({{ $status['persen'] }}%)</small></span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="chart-empty">
                        <strong>Belum ada bukti</strong>
                        <span>Status verifikasi tampil setelah remaja mengirim bukti.</span>
                    </div>
                @endif
            </div>

            <!-- Partisipasi per jadwal -->
            <div class="chart-card">
                <div class="chart-head">
                    <div>
                        <div class="chart-title">Partisipasi per Jadwal</div>
                        <div class="chart-subtitle">Peserta yang mengirim bukti</div>
                    </div>
                </div>

                @if($partisipasiJadwal->isNotEmpty())
                    <div class="hbar-chart" role="img" aria-label="Grafik partisipasi peserta pada enam jadwal terakhir">
                        @foreach($partisipasiJadwal as $jadwal)
                            <div class="hbar-row" title="{{ $jadwal['pengirim'] }} dari {{ $jadwal['total'] }} peserta mengirim bukti">
                                <div class="hbar-meta">
                                    <span class="hbar-label">{{ $jadwal['label'] }}</span>
                                    <span class="hbar-value">{{ $jadwal['pengirim'] }}/{{ $jadwal['total'] }} &middot; {{ $jadwal['persen'] }}%</span>
                                </div>
                                <div class="hbar-track">
                                    <div class="hbar-fill" style="width: {{ $jadwal['persen'] }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="chart-empty">
                        <strong>Belum ada jadwal</strong>
                        <span>Partisipasi tampil setelah jadwal TTD dibuat.</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Tabel Jadwal TTD Mendatang -->
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; flex-wrap:wrap; gap:12px;">
            <h2 class="section-title" style="margin-bottom:0;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                Jadwal TTD Berikutnya
            </h2>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary btn-sm">
                    + Tambah Jadwal
                </a>
                <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary btn-sm">
                    Kelola Semua Jadwal &rarr;
                </a>
            </div>
        </div>

        @if($jadwals->count() > 0)
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Hari & Tanggal</th>
                            <th>Waktu (WIB)</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jadwals as $jadwal)
                            <tr>
                                <td>
                                    <strong>{{ $jadwal->tanggal_jadwal->translatedFormat('l, d F Y') }}</strong>
                                </td>
                                <td>{{ substr($jadwal->jam_jadwal, 0, 5) }} WIB</td>
                                <td>{{ $jadwal->keterangan ?? 'Jadwal TTD mingguan' }}</td>
                                <td>
                                    @if($jadwal->is_active)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-neutral">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display:flex; gap:6px;">
                                        <a href="{{ route('admin.jadwal.edit', $jadwal) }}" class="btn btn-outline btn-sm">
                                            Edit
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align:center; padding:32px 16px; color:#6C8078;">
                
                <h3 style="font-size:16px; font-weight:700; color:#12211C; margin-bottom:4px;">Belum ada jadwal TTD mendatang</h3>
                <p style="font-size:13px; margin-bottom:14px;">Silakan buat jadwal baru agar remaja putri dapat mengunggah bukti konsumsi.</p>
                <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary btn-sm">
                    Buat Jadwal Baru
                </a>
            </div>
        @endif
    </div>

    <!-- Aktivitas Bukti Video Terbaru -->
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; flex-wrap:wrap; gap:12px;">
            <h2 class="section-title" style="margin-bottom:0;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                </svg>
                Aktivitas Pengumpulan Bukti Terbaru
            </h2>
            <a href="{{ route('admin.bukti-video.index') }}" class="btn btn-secondary btn-sm">
                Buka Halaman Verifikasi Bukti &rarr;
            </a>
        </div>

        @if($videos->count() > 0)
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Peserta</th>
                            <th>Jadwal Konsumsi</th>
                            <th>Waktu Pengiriman</th>
                            <th>Tipe Bukti</th>
                            <th>Status Verifikasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($videos as $video)
                            <tr>
                                <td>
                                    <strong>{{ $video->user->name ?? '-' }}</strong>
                                    <div style="font-size:12px; color:#6C8078;">{{ $video->user->email ?? '-' }}</div>
                                    @if($video->user?->kelas || $video->user?->sekolah)
                                        <div style="font-size:12px; color:#8A9A93;">
                                            {{ collect([$video->user->kelas, $video->user->sekolah])->filter()->join(' • ') }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    {{ $video->konsumsi?->jadwal?->tanggal_jadwal?->translatedFormat('d F Y') ?? '-' }}
                                </td>
                                <td>
                                    {{ $video->created_at?->format('d-m-Y H:i') ?? '-' }}
                                </td>
                                <td>
                                    @if($video->link_drive)
                                        <span class="badge" style="background:#E1EEF6; color:#356A93; border:1px solid #E1EEF6; font-size:11px;">
                                            Google Drive
                                        </span>
                                    @else
                                        <span class="badge" style="background:#EAF3EF; color:#40544B; font-size:11px;">
                                            File Upload
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($video->status_verifikasi === 'terverifikasi')
                                        <span class="badge badge-success">Terverifikasi</span>
                                    @elseif($video->status_verifikasi === 'perlu_unggahan_ulang')
                                        <span class="badge badge-danger">Perlu Kirim Ulang</span>
                                    @else
                                        <span class="badge badge-warning">Menunggu Verifikasi</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.bukti-video.index') }}" class="btn btn-primary btn-sm">
                                        Periksa Bukti
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align:center; padding:32px 16px; color:#6C8078;">
                
                <h3 style="font-size:16px; font-weight:700; color:#12211C; margin-bottom:4px;">Belum ada kiriman bukti dari peserta</h3>
                <p style="font-size:13px;">Tautan Google Drive yang dikirimkan remaja putri akan otomatis muncul di sini untuk diperiksa.</p>
            </div>
        @endif
    </div>

@endsection

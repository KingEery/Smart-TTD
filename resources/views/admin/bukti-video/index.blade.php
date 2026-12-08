@extends('layouts.app')

@section('title', 'Verifikasi Bukti Konsumsi TTD - Smart TTD')

@section('content')

    <div class="card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div style="display:flex; align-items:center; gap:16px;">
            <div class="feature-icon-box" style="margin-bottom:0; width:48px; height:48px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                </svg>
            </div>
            <div>
                <h1 style="font-size:22px; font-weight:800; color:var(--maroon); margin-bottom:4px;">
                    Verifikasi Bukti Konsumsi TTD
                </h1>
                <p style="font-size:14px; color:var(--text-muted);">
                    Tinjau tautan Google Drive peserta untuk memastikan link dapat diakses dan proses minum TTD sesuai petunjuk.
                </p>
            </div>
        </div>

        <a href="{{ route('dashboard.admin') }}" class="btn btn-outline btn-sm">
            &larr; Dashboard Admin
        </a>
    </div>

    <div class="info-box info-box-neutral" style="margin-bottom:20px;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0; margin-top:2px;">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="16" x2="12" y2="12"></line>
            <line x1="12" y1="8" x2="12.01" y2="8"></line>
        </svg>
        <div>
            <strong>Alur verifikasi:</strong> buka tautan Google Drive di tab baru, pastikan video dapat diputar dan sesuai, lalu pilih keputusan dan simpan. Remaja otomatis menerima notifikasi hasilnya.
        </div>
    </div>

    <div class="card" style="padding:18px 22px;">
        <form method="GET" action="{{ route('admin.bukti-video.index') }}" class="filter-bar" style="margin-bottom:0;">
            <input
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Cari nama, email, kelas, atau sekolah peserta..."
                aria-label="Cari peserta"
            >

            <select name="status" aria-label="Filter status verifikasi">
                <option value="">Semua status</option>
                <option value="menunggu_verifikasi" @selected($status === 'menunggu_verifikasi')>Menunggu verifikasi</option>
                <option value="terverifikasi" @selected($status === 'terverifikasi')>Terverifikasi</option>
                <option value="perlu_unggahan_ulang" @selected($status === 'perlu_unggahan_ulang')>Perlu kirim ulang</option>
            </select>

            <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>

            @if($search !== '' || $status !== '')
                <a href="{{ route('admin.bukti-video.index') }}" class="btn btn-outline btn-sm">Reset</a>
            @endif
        </form>
    </div>

    <div class="card">
        <h2 class="section-title">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
            Daftar Bukti Menunggu & Terverifikasi
            <span class="badge badge-neutral" style="font-size:11px;">{{ $videos->total() }} data</span>
        </h2>

        @forelse($videos as $video)
            <div class="reminder-card" style="margin-bottom:24px; padding:24px; border: 1.5px solid var(--border-card);">
                <!-- Participant Info Header -->
                <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:16px; margin-bottom:16px; padding-bottom:14px; border-bottom:1px solid #F2DCD3;">
                    <div>
                        <h3 style="font-size:18px; font-weight:800; color:var(--wine); margin-bottom:4px;">
                            {{ $video->user->name }}
                        </h3>
                        <p style="font-size:13px; color:#746A5E;">
                            Email: <strong>{{ $video->user->email }}</strong> &bull; 
                            Jadwal TTD: <strong>{{ $video->konsumsi?->jadwal?->tanggal_jadwal?->translatedFormat('l, d F Y') ?? '-' }}</strong>
                        </p>
                        @if($video->user->kelas || $video->user->sekolah)
                            <p style="font-size:12px; color:#8A7F72; margin-top:2px;">
                                {{ collect([$video->user->kelas, $video->user->sekolah])->filter()->join(' • ') }}
                            </p>
                        @endif
                        <p style="font-size:12px; color:#8A7F72; margin-top:2px;">
                            Dikirim pada: {{ $video->created_at->translatedFormat('d F Y, H:i') }} WIB
                            @if($video->link_drive)
                                &bull; <span class="badge" style="background:#DCE7EC; color:#2C5D7C; border:1px solid #DCE7EC; font-size:11px; padding:2px 8px;">Google Drive</span>
                            @elseif($video->file_path)
                                &bull; <span class="badge" style="background:#EDE3D3; color:#3A322B; font-size:11px; padding:2px 8px;">File Upload</span>
                            @endif
                        </p>
                    </div>

                    <div>
                        @if($video->status_verifikasi === 'terverifikasi')
                            <span class="badge badge-success">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                Terverifikasi
                            </span>
                        @elseif($video->status_verifikasi === 'perlu_unggahan_ulang')
                            <span class="badge badge-danger">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                Perlu Pengumpulan Ulang
                            </span>
                        @else
                            <span class="badge badge-warning">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                Menunggu Verifikasi
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Preview Link Drive & Verification Form Grid -->
                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:22px; align-items:start;">
                    <!-- Left: Google Drive Link & Preview Area -->
                    <div>
                        <h4 style="font-size:14px; font-weight:700; color:#3A322B; margin-bottom:10px; display:flex; align-items:center; gap:6px;">
                            <span>Bukti rekaman Google Drive:</span>
                        </h4>

                        @if($video->link_drive)
                            <!-- Google Drive Embed Preview if supported -->
                            @if($video->drive_embed_url)
                                <div style="border-radius:14px; overflow:hidden; border:1px solid #E7C9BC; background:#000; box-shadow:0 4px 12px rgba(0,0,0,0.08); margin-bottom:12px;">
                                    <iframe
                                        src="{{ $video->drive_embed_url }}"
                                        width="100%"
                                        height="280"
                                        allow="autoplay"
                                        style="border:none; display:block;"
                                    ></iframe>
                                </div>
                            @endif

                            <!-- Direct Link Card -->
                            <div style="background:#F4EDE1; border:1px solid #E7C9BC; border-radius:12px; padding:14px; margin-bottom:12px;">
                                <div style="font-size:12px; font-weight:700; color:#6E1A16; margin-bottom:4px;">
                                    Tautan Google Drive:
                                </div>
                                <div style="font-size:13px; word-break:break-all; color:#1A1512; margin-bottom:10px; background:white; padding:8px 12px; border-radius:8px; border:1px solid #EADFD1;">
                                    <a href="{{ $video->drive_url ?? $video->link_drive }}" target="_blank" rel="noopener noreferrer" style="color:#2C5D7C; text-decoration:none; font-weight:600;">
                                        {{ $video->drive_url ?? $video->link_drive }}
                                    </a>
                                </div>

                                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                    <a href="{{ $video->drive_url ?? $video->link_drive }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                            <polyline points="15 3 21 3 21 9"></polyline>
                                            <line x1="10" y1="14" x2="21" y2="3"></line>
                                        </svg>
                                        Buka Google Drive di Tab Baru &rarr;
                                    </a>
                                </div>
                            </div>
                        @elseif($video->file_path)
                            <!-- Fallback untuk upload video lokal lama -->
                            <div style="border-radius:14px; overflow:hidden; background:#000; box-shadow:0 4px 12px rgba(0,0,0,0.15); margin-bottom:12px;">
                                <video
                                    src="{{ route('admin.bukti-video.stream', $video) }}"
                                    controls
                                    preload="metadata"
                                    playsinline
                                    style="width:100%; display:block; max-height:280px; object-fit:contain; background:#000;"
                                >
                                    <source src="{{ route('admin.bukti-video.stream', $video) }}" type="{{ $video->mime_type }}">
                                </video>
                            </div>
                            <div style="margin-bottom:12px;">
                                <a href="{{ route('admin.bukti-video.stream', $video) }}?download=1" class="btn btn-secondary btn-sm">
                                    Unduh File Video
                                </a>
                            </div>
                        @else
                            <div style="padding:16px; background:#F7E9E1; border:1px solid #F2DCD3; border-radius:10px; color:#A82A1E; font-size:13px;">
                                Link atau file video tidak tersedia.
                            </div>
                        @endif

                        @if($video->catatan)
                            <div style="background:#F4EDE1; border:1px solid #E7C9BC; border-radius:10px; padding:12px; font-size:13px; color:#3A322B;">
                                <strong>Catatan dari Remaja:</strong>
                                <p style="margin-top:2px; font-style:italic;">"{{ $video->catatan }}"</p>
                            </div>
                        @endif
                    </div>

                    <!-- Right: Verification Action Form -->
                    <div style="background:#F7EFE4; border:1px solid #E7C9BC; border-radius:14px; padding:20px;">
                        <h4 style="font-size:15px; font-weight:800; color:var(--wine); margin-bottom:12px; display:flex; align-items:center; gap:6px;">
                            <span>Hasil pemeriksaan petugas</span>
                        </h4>

                        <form action="{{ route('admin.bukti-video.verify', $video) }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label for="hasil_{{ $video->id }}">Keputusan Verifikasi <span style="color:#B3261E;">*</span></label>
                                <select name="hasil" id="hasil_{{ $video->id }}" required>
                                    <option value="terverifikasi" {{ $video->status_verifikasi === 'terverifikasi' ? 'selected' : '' }}>
                                         Sah & Terverifikasi (Link Dapat Dibuka & Video Benar)
                                    </option>
                                    <option value="perlu_unggahan_ulang" {{ $video->status_verifikasi === 'perlu_unggahan_ulang' ? 'selected' : '' }}>
                                         Minta Kirim Ulang (Link Terkunci/Private / Tidak Sesuai)
                                    </option>
                                </select>
                                <span class="form-hint">Catatan wajib diisi jika memilih "Minta Kirim Ulang".</span>
                            </div>

                            <div class="form-group">
                                <label for="catatan_verifikasi_{{ $video->id }}">Catatan untuk Remaja</label>
                                <textarea
                                    name="catatan_verifikasi"
                                    id="catatan_verifikasi_{{ $video->id }}"
                                    rows="3"
                                    placeholder="Contoh: Bagus! Video jelas dan sudah diverifikasi. / Link masih private, mohon buka akses sharing Google Drive ke 'Anyone with the link' ya..."
                                >{{ old('catatan_verifikasi', $video->verifikasi?->catatan_verifikasi) }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block">
                                Simpan Status Verifikasi
                            </button>
                        </form>

                        @if($video->verifikasi?->petugas)
                            <div style="margin-top:14px; padding-top:10px; border-top:1px dashed #E0CDBB; font-size:12px; color:#746A5E;">
                                Terakhir diverifikasi oleh: <strong>{{ $video->verifikasi->petugas->name }}</strong>
                                ({{ $video->verifikasi->updated_at->diffForHumans() }})
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div style="text-align:center; padding:40px 16px; color:#746A5E;">
                
                @if($search !== '' || $status !== '')
                    <h3 style="font-size:17px; font-weight:700; color:#1A1512; margin-bottom:6px;">Tidak ada bukti yang cocok</h3>
                    <p style="font-size:14px;">Coba ubah kata kunci atau filter status verifikasi.</p>
                @else
                    <h3 style="font-size:17px; font-weight:700; color:#1A1512; margin-bottom:6px;">Semua Bukti Sudah Diperiksa</h3>
                    <p style="font-size:14px;">Belum ada pengumpulan link video baru dari peserta untuk diverifikasi.</p>
                @endif
            </div>
        @endforelse

        <div style="margin-top:24px;">
            {{ $videos->links() }}
        </div>
    </div>

@endsection

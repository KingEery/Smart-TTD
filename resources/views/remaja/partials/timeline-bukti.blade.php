@if($videos->isEmpty())
    <div style="text-align:center; padding:36px 16px; color:#746A5E;">
        
        <h3 style="font-size:16px; font-weight:700; color:#1A1512; margin-bottom:4px;">Belum ada bukti yang dikirim</h3>
        <p style="font-size:13px; max-width:420px; margin:0 auto 16px;">
            Dokumentasikan kegiatan minum TTD kamu, unggah ke Google Drive, lalu kirim tautannya untuk diverifikasi petugas.
        </p>
        <a href="{{ route('remaja.bukti-video.create') }}" class="btn btn-primary btn-sm">
            Kirim Bukti Sekarang
        </a>
    </div>
@else
    <div class="timeline">
        @foreach($videos as $video)
            @php
                $statusBukti = $video->status_verifikasi;

                $labelStatus = match ($statusBukti) {
                    'terverifikasi' => 'Terverifikasi',
                    'perlu_unggahan_ulang' => 'Perlu kirim ulang',
                    default => 'Menunggu verifikasi',
                };

                $badgeStatus = match ($statusBukti) {
                    'terverifikasi' => 'badge-success',
                    'perlu_unggahan_ulang' => 'badge-danger',
                    default => 'badge-warning',
                };

                $kelasTimeline = match ($statusBukti) {
                    'terverifikasi' => 'is-terverifikasi',
                    'perlu_unggahan_ulang' => 'is-perlu',
                    default => 'is-menunggu',
                };

                $simbolStatus = match ($statusBukti) {
                    'terverifikasi' => '✓',
                    'perlu_unggahan_ulang' => '!',
                    default => '•',
                };
            @endphp

            <article class="timeline-item {{ $kelasTimeline }}">
                <div class="timeline-marker" aria-hidden="true">{{ $simbolStatus }}</div>

                <div class="timeline-body">
                    <div class="timeline-head">
                        <div>
                            <div class="timeline-title">
                                Jadwal {{ $video->konsumsi?->jadwal?->tanggal_jadwal?->translatedFormat('l, d F Y') ?? 'TTD' }}
                            </div>
                            <div class="timeline-meta">
                                Dikirim {{ $video->created_at?->translatedFormat('d F Y, H:i') ?? '-' }} WIB
                            </div>
                        </div>

                        <span class="badge {{ $badgeStatus }}">{{ $labelStatus }}</span>
                    </div>

                    @if($video->link_drive)
                        <div style="margin-top:8px; font-size:13px;">
                            <a
                                href="{{ $video->drive_url ?? $video->link_drive }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                style="color:#2C5D7C; font-weight:600; text-decoration:none; word-break:break-all;"
                            >
                                Buka tautan Google Drive &rarr;
                            </a>
                        </div>
                    @elseif($video->file_path)
                        <div class="timeline-meta" style="margin-top:6px;">
                            File: {{ $video->nama_file_asli }}
                        </div>
                    @endif

                    @if($video->catatan)
                        <div class="timeline-meta" style="margin-top:8px;">
                            <strong>Catatan kamu:</strong> <em>"{{ $video->catatan }}"</em>
                        </div>
                    @endif

                    @if($video->verifikasi?->catatan_verifikasi)
                        <div class="timeline-note">
                            <strong>Catatan petugas:</strong>
                            {{ $video->verifikasi->catatan_verifikasi }}
                        </div>
                    @endif

                    @if($statusBukti === 'perlu_unggahan_ulang')
                        <div style="margin-top:10px; display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                            <a
                                href="{{ route('remaja.bukti-video.create', ['jadwal_id' => $video->konsumsi?->jadwal_ttd_id]) }}"
                                class="btn btn-primary btn-sm"
                            >
                                Kirim Ulang
                            </a>
                            <span class="form-hint" style="margin-top:0;">
                                Hanya saat jendela pengiriman dibuka.
                            </span>
                        </div>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
@endif

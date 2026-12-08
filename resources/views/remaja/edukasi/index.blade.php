@extends('layouts.app')

@section('title', 'Edukasi Anemia & TTD - Smart TTD')

@section('content')

    <!-- Hero Banner Edukasi -->
    <div class="hero-banner">
        <span class="kicker">Pojok Edukasi</span>

        <h1 class="hero-title">
            Mengenal Anemia &amp; Tablet Tambah Darah
        </h1>
        <p class="hero-subtitle">
            Pelajari penyebab, tanda gejala (5L), cara pencegahan harian, aturan konsumsi TTD, serta mitos dan fakta medis terpercaya.
        </p>

        <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:12px;">
            <a href="{{ route('dashboard.remaja') }}" class="btn btn-outline btn-sm">
                &larr; Kembali ke Dashboard
            </a>
            <a href="#daftar-materi" class="btn btn-primary btn-sm">
                Mulai Membaca Panduan &darr;
            </a>
        </div>
    </div>

    <!-- Modul Edukasi Cards Grid -->
    <div id="daftar-materi" style="margin-bottom:32px;">
        <h2 class="section-title">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="7" height="7"></rect>
                <rect x="14" y="3" width="7" height="7"></rect>
                <rect x="14" y="14" width="7" height="7"></rect>
                <rect x="3" y="14" width="7" height="7"></rect>
            </svg>
            Modul Panduan Kesehatan Anemia & TTD
        </h2>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:20px;">
            @forelse($materis as $materi)
                <div class="card" style="margin-bottom:0; display:flex; flex-direction:column; justify-content:space-between; border:1px solid var(--border-card); border-radius:18px; padding:24px; transition:transform 0.2s, box-shadow 0.2s;">
                    @if($materi->gambar_url)
                        <img src="{{ $materi->gambar_url }}" alt="Foto {{ $materi->judul }}" loading="lazy" style="width:100%; height:160px; object-fit:cover; border-radius:14px; margin-bottom:18px;">
                    @endif
                    <div>
                        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:14px;">
                            <div class="feature-icon-box" style="margin-bottom:0; width:44px; height:44px;">
                                @if($materi->kategori === 'pengenalan')
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path></svg>
                                @elseif($materi->kategori === 'gejala_risiko')
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                                @elseif($materi->kategori === 'pencegahan')
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                                @elseif($materi->kategori === 'aturan_minum')
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="12" cy="12" r="3"></circle></svg>
                                @else
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                                @endif
                            </div>
                            <span class="badge" style="background:#D9EFE6; color:#145845; font-size:11px; text-transform:uppercase; letter-spacing:0.04em;">
                                Modul {{ $materi->urutan }}
                            </span>
                        </div>

                        <h3 style="font-size:18px; font-weight:800; color:var(--wine); margin-bottom:8px; line-height:1.35;">
                            {{ $materi->judul }}
                        </h3>

                        <p style="font-size:13.5px; color:#40544B; line-height:1.6; margin-bottom:18px;">
                            {{ $materi->ringkasan }}
                        </p>
                    </div>

                    <div>
                        <a href="{{ route('remaja.edukasi.show', $materi->slug) }}" class="btn btn-primary btn-block" style="padding:10px 16px; font-size:13.5px;">
                            Baca Panduan Lengkap &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="card" style="text-align:center; padding:40px; color:#6C8078;">
                    <p>Belum ada materi edukasi yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Ringkasan Inti Do's & Don'ts dari PDF -->
    <div class="card" style="border:1px solid #DDE8E2; background:#F4F8F6;">
        <h2 class="section-title" style="margin-bottom:14px;">
             3 Pesan Emas Minum Tablet Tambah Darah (TTD)
        </h2>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:16px;">
            <div style="background:white; border-radius:14px; padding:16px; border:1px solid #D9EFE6;">
                
                <h4 style="font-size:14px; font-weight:700; color:#12211C; margin-bottom:4px;">Minum dengan Air Putih</h4>
                <p style="font-size:12.5px; color:#6C8078; line-height:1.5;">Selalu gunakan air putih atau jus buah tinggi vitamin C (jeruk/jambu) untuk memaksimalkan penyerapan zat besi.</p>
            </div>
            <div style="background:white; border-radius:14px; padding:16px; border:1px solid #D9EFE6;">
                
                <h4 style="font-size:14px; font-weight:700; color:#12211C; margin-bottom:4px;">Beri Jeda Teh, Kopi & Susu</h4>
                <p style="font-size:12.5px; color:#6C8078; line-height:1.5;">Beri jeda minimal 1-2 jam dari teh, kopi, atau susu karena kandungan tanin dan kalsiumnya dapat mengikat zat besi.</p>
            </div>
            <div style="background:white; border-radius:14px; padding:16px; border:1px solid #D9EFE6;">
                
                <h4 style="font-size:14px; font-weight:700; color:#12211C; margin-bottom:4px;">Rutin 1 Kali Seminggu</h4>
                <p style="font-size:12.5px; color:#6C8078; line-height:1.5;">Pilih hari yang sama setiap minggu sepanjang tahun agar cadangan zat besi dan hemoglobin tubuh selalu optimal.</p>
            </div>
        </div>
    </div>

@endsection

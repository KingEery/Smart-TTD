@extends('layouts.app')

@section('title', 'Smart TTD - Mengenal Anemia & Tablet Tambah Darah | Panduan Kesehatan Remaja Putri')

@section('content')

    <!-- HERO -->
    <section class="landing-hero">
        <div>
            <span class="kicker">Panduan Kesehatan Remaja Putri</span>
            <h1 class="display">Anemia tidak perlu <em>jadi kebiasaan.</em></h1>
            <p class="landing-lead">
                Satu tablet tambah darah, sekali seminggu. Yang membuatnya bekerja bukan
                ingatan yang kuat, tapi ritme yang terjaga. Smart TTD membantu kamu
                mencatat, mengingat, dan membuktikannya.
            </p>

            <div class="landing-actions">
                <a href="{{ route('register') }}" class="btn btn-primary">
                    Mulai sebagai peserta
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline">
                    Masuk ke akun
                </a>
                <a href="#modul-edukasi" class="btn btn-secondary">
                    Baca materi
                </a>
            </div>

            <div class="landing-meta" aria-label="Ringkasan program TTD">
                <div>
                    <strong>1&times;</strong>
                    <span>Tablet per minggu</span>
                </div>
                <div>
                    <strong>60 mg</strong>
                    <span>Besi elemental</span>
                </div>
                <div>
                    <strong>0,4 mg</strong>
                    <span>Asam folat</span>
                </div>
                <div>
                    <strong>12</strong>
                    <span>Minggu terpantau</span>
                </div>
            </div>
        </div>

        <aside class="data-card" aria-label="Kartu rutinitas TTD">
            <div class="data-card-head">
                <span>Kartu Rutinitas</span>
                <span>No. 01</span>
            </div>
            <div class="data-card-title">Tablet Tambah Darah</div>
            <dl class="data-list">
                <div>
                    <dt>Komposisi</dt>
                    <dd>60 mg besi + 0,4 mg asam folat</dd>
                </div>
                <div>
                    <dt>Frekuensi</dt>
                    <dd>1 tablet / minggu</dd>
                </div>
                <div>
                    <dt>Waktu</dt>
                    <dd>Setelah makan</dd>
                </div>
                <div>
                    <dt>Hindari</dt>
                    <dd>Teh, kopi, susu</dd>
                </div>
                <div>
                    <dt>Bukti</dt>
                    <dd>Link video Google Drive</dd>
                </div>
            </dl>
            <div class="data-card-foot">Dipantau melalui Smart TTD</div>
        </aside>
    </section>

    <!-- STATEMENT -->
    <section class="statement">
        <p>&ldquo;Kepatuhan bukan soal <em>ingat-ingat.</em> Ini soal sistem yang <em>menjaga.</em>&rdquo;</p>
    </section>

    <!-- THREE ESSENTIALS -->
    <section>
        <div class="section-head">
            <div>
                <span class="kicker">Yang perlu kamu tahu</span>
                <h2>Tiga hal inti.</h2>
            </div>
            <p>Dasar yang cukup untuk memahami anemia dan cara minum TTD dengan benar.</p>
        </div>

        <div class="highlight-grid">
            <article class="highlight-item">
                <span class="highlight-num">01 / Kenali</span>
                <h3>Gejala 5L</h3>
                <p>
                    Lemah, letih, lesu, lelah, dan lalai. Wajah pucat dan kantuk di kelas
                    bukan hal biasa — bisa jadi tanda hemoglobin rendah.
                </p>
            </article>

            <article class="highlight-item">
                <span class="highlight-num">02 / Penyerapan</span>
                <h3>Besi butuh teman</h3>
                <p>
                    Zat besi hewani dan sayuran hijau lebih mudah diserap bila ditemani
                    buah kaya vitamin C. Teh, kopi, dan susu justru menghambatnya.
                </p>
            </article>

            <article class="highlight-item">
                <span class="highlight-num">03 / Bukti</span>
                <h3>Rekam, bukan ingat</h3>
                <p>
                    Rekam video saat minum TTD, unggah ke Google Drive, lalu kirim
                    tautannya. Petugas memverifikasi, riwayatmu tersimpan rapi.
                </p>
            </article>
        </div>
    </section>

    <!-- MODULES -->
    <section id="modul-edukasi">
        <div class="section-head">
            <div>
                <span class="kicker">Modul edukasi</span>
                <h2>Baca sesuai kebutuhanmu.</h2>
                <p>
                    Materi disusun dari buku panduan SMART-TTD, Kementerian Kesehatan RI,
                    dan rekomendasi WHO.
                </p>
            </div>
            <a href="{{ route('register') }}" class="btn btn-outline btn-sm">
                Buat akun peserta
            </a>
        </div>

        <div class="module-list">
            @forelse($materis as $materi)
                <a href="{{ route('edukasi.show', $materi->slug) }}" class="module-row">
                    <span class="module-index">MODUL {{ str_pad($materi->urutan, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="module-thumb">
                        @if($materi->gambar_url)
                            <img src="{{ $materi->gambar_url }}" alt="Foto {{ $materi->judul }}" loading="lazy">
                        @else
                            {{ str_pad($materi->urutan, 2, '0', STR_PAD_LEFT) }}
                        @endif
                    </span>
                    <div>
                        <h3 class="module-title">{{ $materi->judul }}</h3>
                        <p class="module-summary">{{ $materi->ringkasan }}</p>
                    </div>
                    <span class="module-arrow" aria-hidden="true">&rarr;</span>
                </a>
            @empty
                <div style="padding:28px 0; color:var(--muted);">
                    Belum ada materi edukasi yang dipublikasikan.
                </div>
            @endforelse
        </div>
    </section>

    <!-- REGISTER STEPS -->
    <section id="panduan-register">
        <div class="section-head">
            <div>
                <span class="kicker">Cara bergabung</span>
                <h2>Empat langkah, satu kebiasaan.</h2>
                <p>
                    Dari membuat akun sampai bukti pertama terverifikasi. Tidak perlu
                    aplikasi tambahan.
                </p>
            </div>
        </div>

        <div class="steps-grid">
            <div class="step-item">
                <span class="step-num">01</span>
                <h4>Buat akun</h4>
                <p>Isi nama, email aktif, kelas, sekolah, dan nomor HP. Verifikasi email untuk mengaktifkan akun.</p>
            </div>
            <div class="step-item">
                <span class="step-num">02</span>
                <h4>Cek jadwal</h4>
                <p>Lihat tanggal dan jam konsumsi TTD yang dibuat petugas. Jendela pengiriman bukti ikut ditampilkan.</p>
            </div>
            <div class="step-item">
                <span class="step-num">03</span>
                <h4>Rekam bukti</h4>
                <p>Rekam video singkat saat minum TTD, unggah ke Google Drive, lalu salin tautannya.</p>
            </div>
            <div class="step-item">
                <span class="step-num">04</span>
                <h4>Kirim tautan</h4>
                <p>Kirim tautan lewat dashboard. Petugas memverifikasi, dan statusnya muncul di riwayatmu.</p>
            </div>
        </div>

        <div style="display:flex; align-items:center; gap:18px; flex-wrap:wrap; margin-top:24px;">
            <a href="{{ route('register') }}" class="btn btn-primary">
                Daftar akun Smart TTD
            </a>
            <span style="font-family:var(--font-sans); font-size:12px; color:var(--muted);">
                Sudah punya akun? <a href="{{ route('login') }}" style="color:var(--accent); font-weight:600;">Masuk di sini</a>
            </span>
        </div>
    </section>

    <!-- PORTALS -->
    <section style="padding:44px 0 8px;">
        <div class="section-head" style="padding-top:0;">
            <div>
                <span class="kicker">Dua portal</span>
                <h2>Satu program, dua peran.</h2>
            </div>
        </div>

        <div class="portal-grid">
            <article class="portal-card">
                <div class="portal-head">
                    <div class="feature-icon-box" style="margin:0;">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <div>
                        <h3 class="portal-title">Portal Remaja</h3>
                        <span class="portal-tag">Siswi &amp; peserta program</span>
                    </div>
                </div>
                <p>
                    Lihat jadwal terdekat, kirim tautan bukti konsumsi, dan pantau
                    status verifikasi serta catatan petugas.
                </p>
                <a href="{{ route('login') }}" class="btn btn-primary btn-block">
                    Masuk sebagai siswi
                </a>
            </article>

            <article class="portal-card portal-card-alt">
                <div class="portal-head">
                    <div class="feature-icon-box" style="margin:0;">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 12h-4l-3 9L9 3l-3 9H2"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="portal-title">Portal Petugas</h3>
                        <span class="portal-tag">Tenaga kesehatan, bidan &amp; guru pembina</span>
                    </div>
                </div>
                <p>
                    Susun jadwal TTD, verifikasi bukti peserta, dan baca laporan
                    kepatuhan dalam satu panel.
                </p>
                <a href="{{ route('login') }}" class="btn btn-outline btn-block">
                    Masuk sebagai petugas
                </a>
            </article>
        </div>
    </section>

@endsection

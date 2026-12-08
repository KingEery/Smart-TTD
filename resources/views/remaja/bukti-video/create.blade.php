@extends('layouts.app')

@section('title', 'Kirim Link Bukti Video - Smart TTD')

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
                    Pengumpulan Bukti Video TTD (Google Drive)
                </h1>
                <p style="font-size:14px; color:var(--text-muted);">
                    Kirimkan tautan Google Drive dokumentasi saat kamu meminum Tablet Tambah Darah. Pengiriman hanya dibuka 1 jam sebelum sampai 1 jam sesudah jam jadwal.
                </p>
            </div>
        </div>

        <div style="display:flex; gap:10px;">
            <a href="{{ route('remaja.bukti-video.index') }}" class="btn btn-secondary btn-sm">
                Lihat Riwayat Bukti
            </a>
            <a href="{{ route('dashboard.remaja') }}" class="btn btn-outline btn-sm">
                &larr; Dashboard
            </a>
        </div>
    </div>

    <div class="card form-card" style="margin-top:0; max-width:720px;">
        <h2 style="font-size:20px; font-weight:800; color:var(--wine); margin-bottom:6px;">
            Kirim Bukti dalam 3 Langkah
        </h2>
        <p class="page-caption">
            Tidak perlu langsung mengisi semuanya. Ikuti langkahnya satu per satu.
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($jadwals->isEmpty())
            <div class="alert alert-danger">
                <span>Belum ada jadwal TTD aktif yang akan datang. Hubungi petugas untuk informasi jadwal berikutnya.</span>
            </div>
        @endif

        <form
            action="{{ route('remaja.bukti-video.store') }}"
            method="POST"
            id="formBukti"
            class="form-wizard"
            data-start-step="{{ $errors->any() || old('link_drive') ? 2 : 1 }}"
            data-check-url="{{ route('remaja.bukti-video.check-link') }}"
        >
            @csrf

            <div class="wizard-progress" aria-hidden="true">
                <div class="wizard-progress-step is-active" data-step-indicator="1">
                    <span>1</span> Rekam &amp; unggah
                </div>
                <div class="wizard-progress-step" data-step-indicator="2">
                    <span>2</span> Tempel tautan
                </div>
                <div class="wizard-progress-step" data-step-indicator="3">
                    <span>3</span> Konfirmasi
                </div>
            </div>

            <!-- Langkah 1 -->
            <section class="wizard-step is-active" data-step="1">
                <h3 class="wizard-step-title">1. Rekam &amp; unggah</h3>
                <p class="wizard-step-desc">
                    Siapkan bukti video terlebih dahulu. Kamu tidak perlu mengisi apa pun di langkah ini.
                </p>

                <div class="wizard-checklist">
                    <div class="wizard-check-item">
                        <span>1</span>
                        <div>Rekam video saat meminum TTD bersama air putih hingga selesai.</div>
                    </div>
                    <div class="wizard-check-item">
                        <span>2</span>
                        <div>Unggah video tersebut ke akun <strong>Google Drive</strong> kamu.</div>
                    </div>
                    <div class="wizard-check-item">
                        <span>3</span>
                        <div>
                            Klik kanan file video &rarr; <strong>Bagikan / Share</strong> &rarr; ubah akses menjadi
                            <strong>"Siapa saja yang memiliki link"</strong> dengan peran <em>Pelihat (Viewer)</em>.
                        </div>
                    </div>
                </div>

                <div class="info-box info-box-warning">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0; margin-top:2px;">
                        <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                        <line x1="12" y1="9" x2="12" y2="13"></line>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                    <div>
                        Pastikan video bisa diputar oleh orang lain. Kalau link masih terkunci, petugas tidak bisa memeriksanya.
                    </div>
                </div>

                <div class="wizard-nav">
                    
                    <button type="button" class="btn btn-primary" data-wizard-next @disabled($jadwals->isEmpty())>
                        Sudah diunggah, lanjut &rarr;
                    </button>
                </div>
            </section>

            <!-- Langkah 2 -->
            <section class="wizard-step" data-step="2">
                <h3 class="wizard-step-title">2. Tempel tautan</h3>
                <p class="wizard-step-desc">
                    Pilih jadwal yang sedang berlangsung, lalu tempel tautan Google Drive videonya.
                </p>

                <div class="form-group">
                    <label for="jadwal_ttd_id">Pilih Jadwal Konsumsi TTD <span style="color:#1F7A63;">*</span></label>

                    @if($jadwals->isEmpty())
                        <div class="alert alert-danger" style="margin-bottom:0;">
                            <span>Belum ada jadwal TTD aktif yang akan datang.</span>
                        </div>
                    @else
                        <select name="jadwal_ttd_id" id="jadwal_ttd_id" required>
                            <option value="">-- Pilih Jadwal Tersedia --</option>
                            @foreach($jadwals as $jadwal)
                                @php($siklus = $siklusPerJadwal[$jadwal->id])
                                <option
                                    value="{{ $jadwal->id }}"
                                    data-buka="{{ $siklus->mulai()->toIso8601String() }}"
                                    data-tutup="{{ $siklus->selesai()->toIso8601String() }}"
                                    data-buka-label="{{ $siklus->mulai()->format('H:i') }}"
                                    data-tutup-label="{{ $siklus->selesai()->format('H:i') }}"
                                    data-jendela="{{ $siklus->statusJendela() }}"
                                    @if($siklus->bukti) data-bukti="{{ $siklus->bukti->status_verifikasi }}" @endif
                                    {{ old('jadwal_ttd_id', request('jadwal_id')) == $jadwal->id ? 'selected' : '' }}
                                >
                                    {{ $jadwal->tanggal_jadwal->translatedFormat('l, d F Y') }} - Pukul {{ substr($jadwal->jam_jadwal, 0, 5) }} WIB
                                    @if($jadwal->keterangan) ({{ $jadwal->keterangan }}) @endif
                                    — {{ $siklus->label() }}
                                </option>
                            @endforeach
                        </select>
                        <span class="form-hint">Pilih sesi konsumsi TTD yang sedang atau baru saja berlangsung. Bukti hanya dapat dikirim 1 jam sebelum sampai 1 jam sesudah jam jadwal.</span>
                        <div id="infoJendela" class="info-box info-box-neutral" style="margin-top:10px; display:none;" role="status" aria-live="polite"></div>
                    @endif
                </div>

                <div class="form-group">
                    <label for="link_drive">Tautan (Link) Google Drive Bukti Video <span style="color:#1F7A63;">*</span></label>

                    <div style="display:flex; gap:8px; align-items:flex-start; flex-wrap:wrap;">
                        <input
                            type="url"
                            name="link_drive"
                            id="link_drive"
                            placeholder="https://drive.google.com/file/d/.../view?usp=sharing"
                            value="{{ old('link_drive') }}"
                            required
                            style="flex:1; min-width:220px;"
                        >
                        <button type="button" id="btnCekTautan" class="btn btn-secondary" style="flex-shrink:0;">
                            Cek tautan
                        </button>
                    </div>

                    <span class="form-hint">Pastikan link diawali dengan <code>https://drive.google.com/...</code> dan sudah disetting dapat dilihat publik.</span>
                    <div id="infoTautan" class="info-box info-box-neutral" style="margin-top:10px; display:none;" role="status" aria-live="polite"></div>
                </div>

                <div class="wizard-nav">
                    <button type="button" class="btn btn-outline" data-wizard-back>
                        &larr; Kembali
                    </button>
                    <button type="button" class="btn btn-primary" data-wizard-next @disabled($jadwals->isEmpty())>
                        Lanjut ke konfirmasi &rarr;
                    </button>
                </div>
            </section>

            <!-- Langkah 3 -->
            <section class="wizard-step" data-step="3">
                <h3 class="wizard-step-title">3. Konfirmasi</h3>
                <p class="wizard-step-desc">
                    Periksa ringkasan di bawah. Kalau sudah benar, kirim bukti ke petugas.
                </p>

                <div id="ringkasanBukti" class="info-box info-box-neutral" style="white-space:pre-line;">
                    Ringkasan jadwal dan tautan akan muncul di sini.
                </div>

                <div class="form-group" style="margin-top:18px;">
                    <label for="catatan">Catatan Tambahan (Opsional)</label>
                    <textarea
                        name="catatan"
                        id="catatan"
                        rows="3"
                        placeholder="Contoh: Diminum setelah makan malam bersama air putih hangat..."
                    >{{ old('catatan') }}</textarea>
                </div>

                <div class="info-box info-box-warning">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0; margin-top:2px;">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    <div>
                        Jika tombol kirim tidak aktif, berarti jadwal sudah lewat, bukti sudah pernah dikirim, atau jendela pengiriman belum dibuka.
                    </div>
                </div>

                <div class="wizard-nav">
                    <button type="button" class="btn btn-outline" data-wizard-back>
                        &larr; Kembali
                    </button>
                    <button type="submit" id="btnKirimBukti" class="btn btn-primary" @disabled($jadwals->isEmpty())>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                        Kirim Bukti Google Drive
                    </button>
                </div>
            </section>
        </form>

        <div style="text-align:center; margin-top:20px; font-size:13px;">
            <a href="{{ route('remaja.bukti-video.index') }}" style="color:var(--primary); text-decoration:none; font-weight:600;">
                Lihat Semua Riwayat Pengumpulan Saya &rarr;
            </a>
        </div>
    </div>

    <script>
        (function () {
            const form = document.getElementById('formBukti');

            if (!form) return;

            const steps = Array.from(form.querySelectorAll('.wizard-step'));
            const indicators = Array.from(form.querySelectorAll('[data-step-indicator]'));
            const select = document.getElementById('jadwal_ttd_id');
            const infoJendela = document.getElementById('infoJendela');
            const linkInput = document.getElementById('link_drive');
            const infoTautan = document.getElementById('infoTautan');
            const checkBtn = document.getElementById('btnCekTautan');
            const submit = document.getElementById('btnKirimBukti');
            const summary = document.getElementById('ringkasanBukti');

            if (!steps.length) return;

            let currentStep = Math.min(3, Math.max(1, parseInt(form.dataset.startStep || '1', 10) || 1));

            form.classList.add('wizard-ready');
            showStep(currentStep);

            function showStep(step) {
                currentStep = step;

                steps.forEach(function (element) {
                    element.classList.toggle('is-active', Number(element.dataset.step) === step);
                });

                indicators.forEach(function (element) {
                    const number = Number(element.dataset.stepIndicator);
                    element.classList.toggle('is-active', number === step);
                    element.classList.toggle('is-done', number < step);
                });

                if (step === 3) {
                    updateSummary();
                }
            }

            function setInfo(element, kind, text) {
                if (!element) return;

                element.className = 'info-box info-box-' + kind;
                element.textContent = text;
                element.style.display = 'flex';
            }

            function selectedOption() {
                if (!select || select.selectedIndex < 0) return null;

                return select.options[select.selectedIndex];
            }

            function refreshJendela() {
                const option = selectedOption();

                if (!option || !option.value) {
                    if (infoJendela) infoJendela.style.display = 'none';

                    if (submit) {
                        submit.disabled = true;
                        submit.classList.add('btn-disabled');
                    }

                    return false;
                }

                const mulai = new Date(option.dataset.buka);
                const selesai = new Date(option.dataset.tutup);
                const mulaiLabel = option.dataset.bukaLabel;
                const selesaiLabel = option.dataset.tutupLabel;
                const statusBukti = option.dataset.bukti || '';
                const sekarang = new Date();

                if (statusBukti === 'terverifikasi' || statusBukti === 'menunggu_verifikasi') {
                    setInfo(
                        infoJendela,
                        'success',
                        statusBukti === 'terverifikasi'
                            ? 'Bukti untuk jadwal ini sudah terverifikasi. Kamu tidak perlu mengirim lagi.'
                            : 'Bukti untuk jadwal ini sudah dikirim dan sedang menunggu verifikasi petugas.'
                    );
                    submit.disabled = true;
                    submit.classList.add('btn-disabled');

                    return false;
                }

                if (sekarang < mulai) {
                    setInfo(infoJendela, 'warning', 'Jendela pengiriman belum dibuka. Kirim bukti mulai pukul ' + mulaiLabel + ' WIB (1 jam sebelum jadwal).');
                    submit.disabled = true;
                    submit.classList.add('btn-disabled');

                    return false;
                }

                if (sekarang > selesai) {
                    setInfo(infoJendela, 'danger', 'Jendela pengiriman sudah ditutup pukul ' + selesaiLabel + ' WIB.');
                    submit.disabled = true;
                    submit.classList.add('btn-disabled');

                    return false;
                }

                setInfo(
                    infoJendela,
                    statusBukti === 'perlu_unggahan_ulang' ? 'warning' : 'success',
                    statusBukti === 'perlu_unggahan_ulang'
                        ? 'Jendela pengiriman dibuka sampai pukul ' + selesaiLabel + ' WIB. Kirim ulang tautan yang sudah diperbaiki.'
                        : 'Jendela pengiriman sedang dibuka sampai pukul ' + selesaiLabel + ' WIB.'
                );

                submit.disabled = false;
                submit.classList.remove('btn-disabled');

                return true;
            }

            function updateSummary() {
                const option = selectedOption();

                if (!option || !option.value) {
                    summary.textContent = 'Pilih jadwal terlebih dahulu.';

                    return;
                }

                const tautan = linkInput.value.trim() || '(belum diisi)';
                const jendela = option.dataset.bukaLabel + '–' + option.dataset.tutupLabel + ' WIB';

                summary.textContent = [
                    'Jadwal: ' + option.textContent.trim(),
                    'Tautan: ' + tautan,
                    'Jendela: ' + jendela,
                ].join('\n');
            }

            async function checkLink() {
                if (!linkInput) return;

                const tautan = linkInput.value.trim();

                if (!tautan) {
                    setInfo(infoTautan, 'warning', 'Tempel tautan Google Drive terlebih dahulu.');

                    return;
                }

                const labelAwal = checkBtn.textContent;

                checkBtn.disabled = true;
                checkBtn.textContent = 'Memeriksa...';

                try {
                    const response = await fetch(form.dataset.checkUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({
                            link_drive: tautan,
                            jadwal_ttd_id: select && select.value ? select.value : null,
                        }),
                    });

                    const data = await response.json();

                    if (!response.ok || !data.valid) {
                        setInfo(infoTautan, 'danger', data.message || 'Tautan belum valid.');

                        return;
                    }

                    if (data.canonical) {
                        linkInput.value = data.canonical;
                    }

                    let pesan = data.message;

                    if (data.sudah_dipakai) {
                        pesan += ' Periksa kembali agar kamu tidak memakai video lama.';
                    }

                    if (data.pesan_jadwal) {
                        pesan += ' ' + data.pesan_jadwal;
                    }

                    setInfo(
                        infoTautan,
                        data.sudah_dipakai || data.pesan_jadwal ? 'warning' : 'success',
                        pesan
                    );
                } catch (error) {
                    setInfo(
                        infoTautan,
                        'danger',
                        'Tidak bisa memeriksa tautan sekarang. Kamu tetap bisa mengirim; server akan memvalidasi ulang.'
                    );
                } finally {
                    checkBtn.disabled = false;
                    checkBtn.textContent = labelAwal;
                }
            }

            form.addEventListener('submit', function (event) {
                if (currentStep !== 3) {
                    event.preventDefault();
                }
            });

            form.querySelectorAll('[data-wizard-next]').forEach(function (button) {
                button.addEventListener('click', function () {
                    if (currentStep === 1) {
                        showStep(2);
                        refreshJendela();

                        return;
                    }

                    if (currentStep === 2) {
                        const option = selectedOption();

                        if (!option || !option.value) {
                            setInfo(infoTautan, 'danger', 'Pilih jadwal konsumsi TTD terlebih dahulu.');

                            return;
                        }

                        if (!linkInput.value.trim()) {
                            setInfo(infoTautan, 'danger', 'Tempel tautan Google Drive terlebih dahulu.');

                            return;
                        }

                        if (!refreshJendela()) {
                            setInfo(infoTautan, 'danger', 'Belum bisa lanjut. ' + infoJendela.textContent);

                            return;
                        }

                        showStep(3);
                    }
                });
            });

            form.querySelectorAll('[data-wizard-back]').forEach(function (button) {
                button.addEventListener('click', function () {
                    if (currentStep > 1) {
                        showStep(currentStep - 1);
                    }
                });
            });

            if (select) {
                select.addEventListener('change', function () {
                    refreshJendela();

                    if (infoTautan) infoTautan.style.display = 'none';
                });
            }

            if (linkInput) {
                linkInput.addEventListener('input', function () {
                    if (infoTautan) infoTautan.style.display = 'none';
                });
            }

            if (checkBtn) {
                checkBtn.addEventListener('click', checkLink);
            }

            refreshJendela();
            setInterval(refreshJendela, 30000);
        })();
    </script>

@endsection

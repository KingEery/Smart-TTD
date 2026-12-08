# Rencana Notifikasi Email Smart TTD

Dokumen ini menjelaskan mekanisme yang sudah ada di aplikasi, rencana pengiriman
nyata, dan langkah operasional agar email sampai dengan aman dan tidak berulang.

## 1. Status implementasi

| Komponen | Status |
|---|---|
| Template email (Markdown) | Sudah ada |
| Verifikasi email pendaftaran | Sudah ada |
| Notifikasi antrean (`ShouldQueue`) | Sudah ada |
| Pemicu bukti baru & hasil verifikasi | Sudah ada |
| Command pengingat H-1 | Sudah ada |
| Jadwal harian 18.00 WIB | Sudah ada |
| Konfigurasi SMTP produksi | Tidak dipakai (memakai API Maily) |
| Transport Maily (email API) | Sudah ada |
| Konfigurasi produksi (API key & domain Maily) | Belum (butuh kredensial) |
| Queue worker & cron produksi | Belum (butuh server) |
| Preferensi/opt-out penerima | Belum |

Nilai bawaan `MAIL_MAILER=log` membuat email hanya ditulis ke log. Ini aman untuk
pengembangan, tetapi bukan pengiriman nyata.

## 2. Matriks pemicu email

| Email | Penerima | Pemicu | Waktu | Template |
|---|---|---|---|---|
| Pengingat jadwal | Semua akun `remaja` | Jadwal aktif H+1 | 18.00 WIB setiap hari | `mail.jadwal-ttd-reminder` |
| Pengingat cadangan | Semua akun `remaja` | Jadwal aktif hari-H yang belum ditandai | 06.00 WIB setiap hari | `mail.jadwal-ttd-reminder` |
| Bukti baru | Semua akun `petugas` | Remaja mengirim bukti | Langsung (antrean) | `mail.bukti-video-diterima` |
| Hasil verifikasi | Remaja pemilik bukti | Status verifikasi berubah | Langsung (antrean) | `mail.hasil-verifikasi-bukti` |
| Verifikasi email | Akun baru yang mendaftar | Registrasi akun remaja | Langsung (sinkron) | `App\Notifications\VerifyEmail` |

Catatan:

- Email verifikasi dikirim langsung (bukan antrean) saat registrasi agar tidak
  bergantung pada queue worker. Akun yang sudah ada sebelum fitur ini aktif
  ditandai terverifikasi oleh migrasi agar tidak terkunci.
- Email hasil verifikasi hanya dikirim jika status benar-benar berubah, sehingga
  klik "simpan" berulang tidak menghasilkan email ganda.
- Permintaan kirim ulang wajib disertai catatan petugas agar email berisi alasan
  yang jelas.
- Pengingat H-1 ditandai di kolom `jadwal_ttd.reminder_sent_at`. Jika tanggal/jam
  jadwal diubah, penanda direset agar pengingat baru dapat dikirim.
- Jadwal yang baru dibuat setelah pukul 18.00 akan ditangkap oleh pengingat
  cadangan pukul 06.00 pada hari-H, selama belum pernah ditandai.
- Gunakan `--force` hanya untuk pengiriman ulang manual yang disengaja.

## 3. Arsitektur teknis

```text
Aksi pengguna / jadwal
        │
        ├─ BuktiVideoController@store ──> BuktiVideoDiterima (queue)
        ├─ BuktiVideoController@verify ─> HasilVerifikasiBukti (queue)
        └─ ttd:kirim-pengingat ─────────> JadwalTtdReminder (queue, per remaja)
                                                │
                                          queue worker
                                                │
                                          Maily API (HTTPS)
```

- Semua notifikasi memakai kanal `mail` dan mengimplementasikan `ShouldQueue`,
  kecuali email verifikasi akun yang dikirim langsung saat registrasi.
- Transport `maily` memanggil `POST https://maily.id/api/v1/emails/send` dengan
  header `X-API-Key`; tidak memakai SMTP.
- `QUEUE_CONNECTION=database` memakai tabel `jobs`; worker wajib berjalan.
- `php artisan ttd:kirim-pengingat --hari=1` mengirim untuk jadwal besok.
- `php artisan ttd:kirim-pengingat --hari=0 --force` mengirim ulang untuk jadwal hari ini.
- `--dry-run` menampilkan calon penerima tanpa mengirim atau menandai jadwal.
- Scheduler memakai `withoutOverlapping()` untuk mencegah tumpang tindih.

## 4. Konfigurasi produksi

Contoh `.env` (isi nilai sebenarnya di server, jangan commit):

```dotenv
APP_URL=https://domain-sekolah.example
APP_ENV=production
APP_DEBUG=false

QUEUE_CONNECTION=database

MAIL_MAILER=maily
MAILY_API_KEY=ml_live_...
MAILY_ENDPOINT=https://maily.id/api/v1/emails/send
MAIL_FROM_ADDRESS="noreply@notif.domain-sekolah.example"
MAIL_FROM_NAME="Smart TTD"
```

Langkah:

1. Buat akun Maily, lalu verifikasi email akun. API key belum bisa dipakai
   sebelum email akun terverifikasi (`403 email_not_verified`).
2. Tambahkan domain pengirim di dashboard Maily, salin record **DKIM**,
   **MAIL FROM/SPF**, dan **DMARC** ke DNS domain, lalu klik verify.
3. Buat API key dari dashboard Maily.
4. Isi `.env` seperti contoh di atas. Alamat di `MAIL_FROM_ADDRESS` harus berada
   pada domain yang sudah terverifikasi di Maily.
5. Kirim email uji ke Gmail dan Outlook, periksa folder spam serta tampilan di
   ponsel. Setiap email yang diterima memakai satu kredit Maily.
6. Jalankan queue worker dan scheduler (lihat bagian 6).

## 5. Keamanan dan privasi

Penerima utama adalah remaja, sehingga data harus minimal:

- Jangan cantumkan diagnosis, status kesehatan rinci, atau tautan video di subjek.
- Tautan video Google Drive tidak dimasukkan ke email; penerima diarahkan ke
  aplikasi setelah login.
- Gunakan HTTPS pada `APP_URL` agar tautan tombol tidak dapat disadap.
- Batasi akses data peserta sesuai peran (middleware `role`).
- Sediakan mekanisme persetujuan/penjelasan penggunaan email saat pendaftaran
  atau saat program sekolah dimulai.
- Sediakan jalur berhenti berlangganan atau penggantian alamat email. Saat ini
  belum ada preferensi per pengguna; ini menjadi tahap lanjutan.
- Simpan log pengiriman secukupnya dan hapus data yang tidak lagi diperlukan.

## 6. Operasional

### Queue worker

Produksi Linux dengan Supervisor/systemd:

```bash
php artisan queue:work --tries=3 --timeout=60
```

Shared hosting tanpa worker permanen dapat memakai cron:

```bash
* * * * * cd /path/ke/aplikasi && php artisan queue:work --stop-when-empty --tries=3
```

### Scheduler

```bash
* * * * * cd /path/ke/aplikasi && php artisan schedule:run
```

Saat pengembangan:

```bash
php artisan schedule:work
php artisan queue:work
```

### Pemantauan

Pantau minimal:

- Jumlah job gagal di tabel `failed_jobs` (`php artisan queue:failed`).
- Rasio bounce dan complaint dari dashboard Maily.
- Jumlah pengingat terkirim per hari vs jumlah jadwal.
- Email yang tidak terkirim karena penerima tidak valid.

Sediakan alarm untuk kenaikan `failed_jobs` atau bounce rate.

## 7. Pengujian

```bash
# seluruh test (tanpa email nyata)
php artisan test

# cek calon penerima pengingat besok
php artisan ttd:kirim-pengingat --hari=1 --dry-run

# uji tampilan email di Mailpit/Mailtrap
MAIL_MAILER=smtp MAIL_HOST=127.0.0.1 MAIL_PORT=1025 php artisan serve
```

Di pengembangan, `MAIL_MAILER=log` cukup untuk memeriksa isi email di
`storage/logs/laravel.log`. Untuk pemeriksaan visual tanpa mengirim nyata,
gunakan Mailpit atau Mailtrap. Dengan `MAIL_MAILER=maily`, email benar-benar
dikirim dan memakai kredit; gunakan alamat uji sendiri, bukan seluruh peserta.

## 8. Tahap peluncuran

1. **Internal** — petugas menguji email di lingkungan staging dengan data contoh.
2. **Pilot** — satu kelas/sekolah, pantau bounce, spam, dan pertanyaan penerima.
3. **Bertahap** — tambah kelas/sekolah sambil memantau kuota penyedia.
4. **Penuh** — aktifkan untuk semua peserta setelah metrik stabil minimal satu
   siklus jadwal mingguan.

Kriteria selesai:

- Email pengingat, bukti baru, dan hasil verifikasi diterima di Gmail/Outlook.
- Tidak ada email ganda saat command dijalankan dua kali.
- `failed_jobs` kosong setelah satu siklus.
- Bounce rate rendah dan tidak ada keluhan spam.
- Petugas tahu cara mengubah jadwal dan cara menjalankan ulang pengingat.

## 9. Batasan saat ini

- Belum ada pengingat pada hari-H (hanya H-1).
- Belum ada preferensi per pengguna (mis. hanya pengingat, tanpa email hasil).
- Belum ada riwayat pengiriman email per penerima.
- Jika queue worker mati, email tertahan di tabel `jobs` sampai worker hidup.
- Pengiriman nyata membutuhkan API key Maily dan domain pengirim terverifikasi;
  tanpa itu email hanya masuk log.
- Maily hanya menerima satu penerima per email dan tidak mendukung cc/bcc atau
  lampiran. Notifikasi aplikasi memang dikirim satu per satu per penerima.
- Log email di dashboard Maily disimpan 7 hari.

## 10. Penyedia email Maily dan hosting DirectAdmin

Maily (`maily.id`) adalah email API di atas AWS SES region `ap-southeast-1`.
Tidak ada SMTP; aplikasi memakai transport `maily` khusus yang didaftarkan di
`AppServiceProvider` dan memanggil `POST https://maily.id/api/v1/emails/send`.

### 10.1 Paket dan batasan Maily

- 200 kredit gratis saat daftar; 1 kredit = 1 email.
- Paket berbayar (harga landing page, cek ulang sebelum membeli):
  Starter Rp 50 rb / 5.000 kredit; Growth Rp 150 rb / 20.000 + 2.000 bonus;
  Scale Rp 400 rb / 60.000 + 10.000 bonus; Pro Rp 1 jt / 175.000 + 25.000 bonus.
  Kredit tidak hangus.
- API key baru aktif setelah email akun diverifikasi.
- Domain pengirim wajib diverifikasi. Maily menyediakan record DKIM,
  MAIL FROM/SPF, dan DMARC untuk disalin ke DNS.
- Batas: satu penerima per request, tanpa cc/bcc/lampiran, HTML maksimal 256 KB,
  600 request/menit per akun. Email diantrekan (respons 202) dan log disimpan
  7 hari.
- Untuk 300 peserta, satu kali pengingat = 300 kredit. Pengingat mingguan
  ditambah email verifikasi dan hasil verifikasi masih di bawah paket Growth.

### 10.2 Checklist paket hosting

Sebelum deploy, pastikan di DirectAdmin:

- PHP **8.2 atau lebih baru** (Laravel 12), ekstensi `pdo_mysql`, `mbstring`,
  `openssl`, `fileinfo`, `curl`, `xml`, `ctype`, `tokenizer`.
- MySQL/MariaDB versi yang didukung Laravel 12; gunakan MySQL, bukan SQLite.
- Document root domain diarahkan ke folder `public/` aplikasi.
- Cron job per menit tersedia.
- Koneksi HTTPS keluar ke `maily.id` (port 443) tidak diblokir. Port SMTP
  587/465 tidak diperlukan.
- SSL Let's Encrypt aktif; `APP_URL` memakai `https://`.
- `storage/` dan `bootstrap/cache/` writable.
- Backup mingguan hosting bukan pengganti dump database harian.
- Softaculous hanya untuk instalasi awal; update aplikasi lewat File Manager
  atau Terminal.
- 15 GB SSD cukup karena bukti konsumsi berupa tautan Google Drive.

### 10.3 Langkah konfigurasi

1. Daftar Maily dan verifikasi email akun.
2. Tambahkan domain pengirim, salin record **DKIM**, **MAIL FROM/SPF**, dan
   **DMARC** ke DNS, lalu verify sampai status `verified`.
3. Buat API key (`ml_live_...`) dari dashboard Maily.
4. Isi `.env` di server (jangan commit):

   ```dotenv
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domain-sekolah.example

   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=nama_database
   DB_USERNAME=nama_user
   DB_PASSWORD=kata_sandi_kuat

   QUEUE_CONNECTION=database

   MAIL_MAILER=maily
   MAILY_API_KEY=ml_live_...
   MAILY_ENDPOINT=https://maily.id/api/v1/emails/send
   MAIL_FROM_ADDRESS="noreply@notif.domain-sekolah.example"
   MAIL_FROM_NAME="Smart TTD"
   ```

5. Deploy aplikasi dan jalankan migrasi. Tanpa SSH, unggah ZIP lewat File
   Manager, lalu jalankan `php artisan migrate --force` lewat Terminal DirectAdmin
   atau satu cron sekali jalan yang dihapus setelah selesai.
6. Pasang SSL Let's Encrypt di DirectAdmin, lalu pastikan `APP_URL` memakai
   `https://`.
7. Tambahkan dua cron job (ganti path sesuai server):

   ```bash
   * * * * * cd /home/USER/domains/DOMAIN/public_html && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1
   * * * * * cd /home/USER/domains/DOMAIN/public_html && /usr/local/bin/php artisan queue:work --stop-when-empty --tries=3 --backoff=30 --max-time=50 >> /dev/null 2>&1
   ```

   Cari path PHP CLI yang benar lewat Terminal (`which php`) atau info PHP
   Selector. `--max-time=50` mencegah worker bertumpuk dengan cron berikutnya.

### 10.4 Verifikasi setelah konfigurasi

- Daftar satu akun uji dan pastikan email verifikasi masuk, lalu klik tautannya.
- Buka dashboard Maily, cek status email: `queued` → `sent` → `delivered`.
- `php artisan ttd:kirim-pengingat --hari=1 --dry-run` — cek calon penerima
  sebelum mengirim sungguhan.
- Kirim satu pengingat uji, lalu periksa header `spf=pass`, `dkim=pass`,
  `dmarc=pass` dan folder spam di Gmail/Outlook.
- `php artisan queue:failed` — pastikan tidak ada job gagal.
- Uji satu siklus penuh: buat jadwal, kirim bukti, verifikasi, dan pastikan
  ketiga jenis email diterima.

### 10.5 Risiko dan biaya

- Cron bisa tertunda saat beban tinggi; email antrean bisa terlambat beberapa
  menit.
- Maily menerima email secara asinkron (202). Status akhir ada di dashboard,
  bukan di respons API.
- Setiap email yang diterima memakai satu kredit. Uji coba juga memakai kredit;
  200 kredit gratis cukup untuk uji terbatas.
- 300 peserta berarti 300 kredit per pengingat. Paket Growth (20.000 kredit)
  cukup untuk sekitar 16 pengingat sebelum top up.
- Jika queue worker mati, email tertahan di tabel `jobs`. Jika respons Maily
  hilang setelah email diterima, retry job dapat mengirim duplikat; pantau
  dashboard Maily dan `failed_jobs`.
- Jangan menjalankan pengingat tanpa `--dry-run` saat peserta asli sudah
  terdaftar; command mengirim ke semua akun remaja.


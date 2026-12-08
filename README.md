# Smart TTD

Aplikasi pemantauan konsumsi **Tablet Tambah Darah (TTD)** untuk remaja putri.
Aplikasi mencakup materi edukasi anemia, jadwal konsumsi, pengumpulan bukti video
melalui tautan Google Drive, verifikasi oleh petugas, dan notifikasi email.

Dibangun dengan Laravel 12, PHP 8.2+, Blade, dan CSS kustom (tanpa ketergantungan
framework CSS eksternal).

## Fitur

### Publik
- Landing page edukasi anemia dan TTD.
- Detail materi edukasi (Markdown) yang sudah diterbitkan.
- Panduan registrasi dan tautan masuk.

### Remaja
- Dashboard ringkasan jadwal, konsumsi, dan status bukti.
- Daftar jadwal TTD mendatang.
- Kirim tautan video Google Drive sebagai bukti konsumsi.
- Riwayat bukti beserta hasil verifikasi dan catatan petugas.

### Petugas
- Dashboard statistik peserta, jadwal, konsumsi, dan bukti.
- Kelola jadwal TTD (tambah, ubah, nonaktifkan, hapus jika belum ada konsumsi).
- Kelola materi edukasi (Markdown, status terbit, urutan).
- Verifikasi bukti dengan filter status dan pencarian nama/email peserta.
- Email otomatis: bukti baru, hasil verifikasi, dan pengingat jadwal.

## Kebutuhan

- PHP 8.2 atau lebih baru dengan ekstensi `pdo`, `mbstring`, `openssl`.
- Composer 2.
- Node.js 20+ dan npm (untuk aset Vite).
- MySQL/MariaDB (disarankan) atau SQLite.

## Instalasi

```bash
composer install
copy .env.example .env        # Windows
# cp .env.example .env        # Linux/macOS
php artisan key:generate
```

Sesuaikan koneksi database di `.env`, lalu:

```bash
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Untuk pengembangan dengan queue worker, Vite dev server, dan log:

```bash
composer dev
```

## Membuat akun petugas

Kolom `role` sengaja tidak mass-assignable. Buat akun lewat Tinker:

```bash
php artisan tinker
```

```php
$user = \App\Models\User::create([
    'name' => 'Administrator',
    'email' => 'admin@contoh.test',
    'password' => 'GantiDenganSandiKuat123!',
]);

$user->forceFill([
    'role' => 'petugas',
    'email_verified_at' => now(),
])->save();
```

Akun yang mendaftar melalui halaman registrasi otomatis menjadi `remaja` dan wajib
memverifikasi email sebelum dapat membuka dashboard. Akun petugas yang dibuat
manual langsung dianggap terverifikasi.

## Notifikasi email

Status saat ini: **mekanisme dan transport Maily sudah tersedia; pengiriman
nyata aktif setelah API key dan domain diverifikasi**. Nilai bawaan
`MAIL_MAILER=log` hanya menulis email ke `storage/logs/laravel.log`.

Email yang tersedia:

- Verifikasi email saat registrasi akun remaja.
- Pengingat H-1 untuk jadwal TTD (dijadwalkan pukul 18.00 WIB), dengan
  cadangan pagi hari-H pukul 06.00 WIB untuk jadwal yang baru dibuat.
- Notifikasi bukti baru kepada seluruh petugas.
- Notifikasi hasil verifikasi kepada remaja.

Langkah produksi:

1. Buat akun [Maily](https://maily.id), verifikasi email akun, tambahkan domain
   pengirim, lalu pasang record DKIM/SPF/DMARC yang diberikan.
2. Buat API key, lalu isi `.env`: `MAIL_MAILER=maily`, `MAILY_API_KEY`,
   `MAIL_FROM_ADDRESS`, dan `MAIL_FROM_NAME`.
3. Jalankan queue worker: `php artisan queue:work --tries=3 --backoff=30`.
4. Jalankan scheduler: `* * * * * php artisan schedule:run` (cron) atau
   `php artisan schedule:work` saat pengembangan.
5. Uji dengan `php artisan ttd:kirim-pengingat --hari=1 --dry-run`, lalu tanpa
   `--dry-run` setelah yakin.

Rencana lengkap, matriks pemicu, keamanan domain email, dan tahap peluncuran ada di
[`docs/notifikasi-email.md`](docs/notifikasi-email.md).

## Pengujian

```bash
php artisan test
```

Test menggunakan SQLite in-memory dan `Notification::fake()`, sehingga tidak
mengirim email nyata dan tidak menyentuh database pengembangan.

## Struktur penting

```text
app/
  Console/Commands/KirimPengingatJadwal.php   # command pengingat email
  Http/Controllers/                            # auth, dashboard, jadwal, edukasi, bukti
  Notifications/                               # 3 notifikasi email
  Rules/GoogleDriveFileLink.php                # validasi tautan Drive
  Support/GoogleDriveLink.php                  # parsing & normalisasi tautan Drive
resources/views/
  layouts/app.blade.php                        # layout + CSS utama
  mail/                                        # template email Markdown
  pagination/sahabat.blade.php                 # pagination kustom
docs/notifikasi-email.md                       # rencana notifikasi email
```

## Catatan keamanan

- Ganti kata sandi akun contoh dan set `APP_DEBUG=false` di produksi.
- Jangan mengimpor `database/seeders/sahabat_ttd.sql` ke produksi. Berkas itu adalah
  dump lama yang berisi kata sandi contoh dalam bentuk plaintext dan data sesi.
- Tautan bukti dibatasi ke host `drive.google.com` / `docs.google.com` dan harus
  memiliki ID file; tautan folder atau domain lain ditolak.
- Login dibatasi 5 percobaan per menit per alamat IP.
- Bukti hanya dapat dikirim 1 jam sebelum sampai 1 jam sesudah jadwal.

## Lisensi

MIT.

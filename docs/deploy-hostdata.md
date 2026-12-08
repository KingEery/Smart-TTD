# Upload Smart TTD ke Hostdata

## Sebelum beli

Paket **Developer** tercantum Rp20.000 per bulan dan menyediakan MySQL, SSH/Terminal, PHP Selector, serta SSL. Cek harga akhir saat checkout. [Halaman paket Hostdata](https://hostdata.id/web-hosting-indonesia/)

Kirim pesan ini ke support Hostdata sebelum beli.

> Saya mau menjalankan aplikasi Laravel 12 di paket Developer. Apakah PHP 8.2+ dan Composer 2 bisa dipakai lewat SSH? Apakah folder yang dibuka dari internet bisa diarahkan ke folder `public` Laravel? Apakah cron boleh berjalan setiap menit dan server bisa mengakses `https://maily.id` lewat HTTPS?

## Upload dan tes website

1. Di komputer, jalankan `npm ci` lalu `npm run build`. Sertakan folder `public/build` saat mengunggah kode.
2. Buat database MySQL lewat DirectAdmin. Simpan nama database, nama pengguna, dan kata sandinya.
3. Upload kode aplikasi. Tinggalkan `.env` lokal, `.git`, `node_modules`, dan data peserta di komputer. Minta Hostdata mengarahkan domain ke folder `public` Laravel agar `.env` dan file internal tetap di luar folder yang bisa dibuka dari internet.
4. Aktifkan SSL di DirectAdmin. Di server, salin `.env.example` menjadi `.env`, lalu isi `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-kamu.com`, dan pengaturan `DB_*` dari DirectAdmin. Pakai `MAIL_MAILER=log` untuk tes awal.
5. Di Terminal Hostdata, masuk ke folder yang berisi `artisan`. Pada instalasi baru, jalankan perintah berikut.

   ```sh
   composer install --no-dev --optimize-autoloader
   php artisan key:generate
   php artisan migrate --force
   php artisan storage:link
   ```

6. Buka website dengan HTTPS dan daftar memakai akun percobaan. Dengan `MAIL_MAILER=log`, email verifikasi tersimpan di log Laravel. Buat akun petugas sesuai petunjuk di README.

## Sekolah dan kode undangan

Setelah login sebagai petugas, buka menu **Sekolah** dan buat profil sekolah.
Smart TTD akan membuat kode undangan 8 karakter. Bagikan kode itu ke siswa;
mereka dapat memasukkannya saat mendaftar atau setelah login. Setelah siswa
memasukkan kode, buka menu **Siswa** untuk menyetujui keanggotaan. Data jadwal,
bukti, dan statistik otomatis dibatasi ke sekolah petugas tersebut.

`php artisan storage:link` wajib dijalankan agar foto materi edukasi yang
diunggah ke disk `public` bisa diakses lewat browser.

## Aktifkan email sungguhan dengan SMTP Hostdata

Buat satu alamat email pengirim di DirectAdmin, misalnya
`noreply@domain-kamu.com`. Minta nilai host SMTP, port, jenis keamanan, dan
batas pengiriman dari Hostdata. Umumnya pengaturannya memakai port 465 dengan
SSL atau port 587 dengan TLS, tetapi gunakan nilai yang diberikan Hostdata.

Isi `.env` di server dengan nilai tersebut.

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=host-smtp-dari-hostdata
MAIL_PORT=465
MAIL_USERNAME=noreply@domain-kamu.com
MAIL_PASSWORD=password_email_hosting
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=noreply@domain-kamu.com
MAIL_FROM_NAME="Smart TTD"
QUEUE_CONNECTION=database
```

Setelah itu jalankan `php artisan config:clear`, lalu uji dengan satu akun
siswa. Email jadwal akan diproses oleh antrean Laravel.

Hostdata menyebutkan batas pengiriman maksimal **200 email per hari**. Hitung
jumlah penerima sebelum mengaktifkan pengingat untuk semua siswa. Jika ada 80
siswa, satu pengumuman jadwal memakai sekitar 80 email.

## Jika memakai Maily

Di Maily, verifikasi akun dan domain pengirim, lalu buat API key. Isi `.env` di server.

```dotenv
MAIL_MAILER=maily
MAILY_API_KEY=isi_dari_dashboard_maily
MAIL_FROM_ADDRESS=noreply@domain-kamu.com
MAIL_FROM_NAME="Smart TTD"
QUEUE_CONNECTION=database
```

Jalankan `php artisan config:clear`, lalu daftar dengan satu alamat email uji. Buka email verifikasi dan klik tautannya sebelum membagikan website ke peserta.

Untuk email dari antrean dan pengingat otomatis, pasang dua cron job di DirectAdmin setelah uji email berhasil. Ganti contoh path PHP dan folder aplikasi dengan path dari Hostdata.

```cron
* * * * * cd /home/USER/sahabat-ttd && /path/ke/php artisan schedule:run
* * * * * cd /home/USER/sahabat-ttd && /path/ke/php artisan queue:work --stop-when-empty --max-time=50 --tries=3
```

Cek calon penerima pengingat dengan `php artisan ttd:kirim-pengingat --hari=1 --dry-run`. Untuk melihat email antrean yang gagal diproses, jalankan `php artisan queue:failed`.

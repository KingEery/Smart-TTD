<x-mail::message>
# Bukti TTD Baru Menunggu Verifikasi

Halo **{{ $nama }}**,

Ada bukti konsumsi TTD baru yang perlu diperiksa:

- **Peserta:** {{ $peserta }}
- **Jadwal TTD:** {{ $tanggal }}
- **Dikirim pada:** {{ $waktuKirim }}

Silakan buka halaman verifikasi untuk memeriksa tautan Google Drive peserta dan menetapkan hasilnya.

<x-mail::button :url="$url">
Buka Halaman Verifikasi
</x-mail::button>

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>

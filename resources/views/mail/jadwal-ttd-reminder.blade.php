<x-mail::message>
# Pengingat Jadwal TTD

Halo **{{ $nama }}**,

Jangan lupa minum Tablet Tambah Darah (TTD) sesuai jadwal berikut:

- **Hari/Tanggal:** {{ $jadwal->tanggal_jadwal->translatedFormat('l, d F Y') }}
- **Pukul:** {{ substr($jadwal->jam_jadwal, 0, 5) }} WIB
@if ($jadwal->keterangan)
- **Keterangan:** {{ $jadwal->keterangan }}
@endif

Minum **1 tablet** setelah makan, bersama air putih atau jus buah. Hindari teh, kopi, dan susu saat minum TTD karena dapat menghambat penyerapan zat besi.

Setelah minum, kirimkan tautan video Google Drive sebagai bukti. Jendela pengumpulan bukti dibuka **1 jam sebelum sampai 1 jam sesudah** jam jadwal.

<x-mail::button :url="$url">
Buka Dashboard Smart TTD
</x-mail::button>

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>

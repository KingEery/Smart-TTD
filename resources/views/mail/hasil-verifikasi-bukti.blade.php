<x-mail::message>
# {{ $terverifikasi ? 'Bukti TTD Kamu Sudah Terverifikasi' : 'Bukti TTD Perlu Dikirim Ulang' }}

Halo **{{ $nama }}**,

{{ $terverifikasi
    ? 'Bukti konsumsi TTD kamu untuk jadwal berikut sudah diperiksa dan dinyatakan sah.'
    : 'Petugas menemukan masalah pada bukti konsumsi TTD kamu untuk jadwal berikut.' }}

- **Jadwal TTD:** {{ $tanggal }}
- **Hasil:** {{ $terverifikasi ? 'Terverifikasi' : 'Perlu kirim ulang' }}
@if ($catatan)
- **Catatan petugas:** {{ $catatan }}
@endif

@if ($terverifikasi)
Konsumsi TTD kamu sudah tercatat. Pertahankan kebiasaan sehat ini, ya!
@else
Silakan periksa kembali tautan Google Drive kamu (pastikan aksesnya "Siapa saja yang memiliki link") lalu kirimkan ulang bukti melalui tombol di bawah.
@endif

<x-mail::button :url="$url">
{{ $terverifikasi ? 'Lihat Riwayat Bukti' : 'Kirim Ulang Bukti' }}
</x-mail::button>

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>

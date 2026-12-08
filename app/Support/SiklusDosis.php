<?php

namespace App\Support;

use App\Models\BuktiVideo;
use App\Models\JadwalTtd;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Satu siklus dosis TTD untuk satu remaja pada satu jadwal.
 *
 * Status siklus menggabungkan jadwal, bukti terakhir, dan waktu
 * menjadi satu kesimpulan yang dipakai bersama oleh dashboard,
 * halaman jadwal, dan riwayat.
 */
class SiklusDosis
{
    public function __construct(
        public JadwalTtd $jadwal,
        public ?BuktiVideo $bukti = null,
        public ?Carbon $sekarang = null,
    ) {
        $this->sekarang ??= now();
    }

    public static function untuk(
        JadwalTtd $jadwal,
        ?BuktiVideo $bukti = null,
        ?Carbon $sekarang = null,
    ): self {
        return new self($jadwal, $bukti, $sekarang);
    }

    /**
     * Status utama siklus. Status bukti menang atas status jendela,
     * sehingga bukti yang sudah dikirim tidak berubah menjadi
     * "terlewat" hanya karena jendela pengiriman ditutup.
     */
    public function status(): string
    {
        if ($this->bukti !== null) {
            return match ($this->bukti->status_verifikasi) {
                'terverifikasi' => 'terverifikasi',
                'perlu_unggahan_ulang' => 'perlu_perbaikan',
                'menunggu_verifikasi' => 'menunggu_verifikasi',
                default => $this->statusJendela(),
            };
        }

        return $this->statusJendela();
    }

    /**
     * Status jendela pengiriman: belum_dibuka, dibuka, atau ditutup.
     */
    public function statusJendela(): string
    {
        $status = JendelaPengumpulan::status($this->jadwal, $this->sekarang);

        return match ($status) {
            'dibuka' => 'siap_kirim',
            'ditutup' => 'terlewat',
            default => 'belum_dibuka',
        };
    }

    public function bisaKirim(): bool
    {
        return JendelaPengumpulan::status($this->jadwal, $this->sekarang) === 'dibuka';
    }

    public function label(): string
    {
        return match ($this->status()) {
            'siap_kirim' => 'Siap dikirim',
            'menunggu_verifikasi' => 'Menunggu verifikasi',
            'terverifikasi' => 'Terverifikasi',
            'perlu_perbaikan' => 'Perlu perbaikan',
            'terlewat' => 'Terlewat',
            default => 'Belum dibuka',
        };
    }

    public function badgeClass(): string
    {
        return match ($this->status()) {
            'terverifikasi' => 'badge-success',
            'menunggu_verifikasi' => 'badge-warning',
            'perlu_perbaikan', 'terlewat' => 'badge-danger',
            'siap_kirim' => 'badge-success',
            default => 'badge-neutral',
        };
    }

    public function judul(): string
    {
        return match ($this->status()) {
            'siap_kirim' => 'Waktunya minum & kirim bukti',
            'menunggu_verifikasi' => 'Bukti sedang diperiksa',
            'terverifikasi' => 'Minggu ini sudah beres',
            'perlu_perbaikan' => 'Bukti perlu diperbaiki',
            'terlewat' => 'Minggu ini terlewat',
            default => 'Jadwal TTD berikutnya',
        };
    }

    public function deskripsi(): string
    {
        return match ($this->status()) {
            'siap_kirim' => 'Minum TTD, rekam videonya, lalu kirim tautan Google Drive sebelum jendela pengiriman ditutup.',
            'menunggu_verifikasi' => 'Tautan bukti sudah masuk. Petugas akan memeriksa dan memberi hasilnya.',
            'terverifikasi' => 'Bukti minum TTD minggu ini sudah sah. Pertahankan kebiasaan baiknya.',
            'perlu_perbaikan' => 'Tautan bukti perlu diperbaiki. Baca catatan petugas, lalu kirim ulang saat jendela masih dibuka.',
            'terlewat' => 'Tidak ada bukti yang masuk untuk jadwal ini. Kamu masih bisa mengikuti jadwal berikutnya.',
            default => 'Jadwal minum TTD berikutnya sudah ditetapkan petugas. Jendela pengiriman bukti dibuka 1 jam sebelum jadwal.',
        };
    }

    public function hitungMundur(): string
    {
        return match ($this->status()) {
            'siap_kirim' => 'Sisa '.$this->sisaWaktu($this->selesai()).' untuk kirim bukti',
            'menunggu_verifikasi' => 'Menunggu pemeriksaan petugas',
            'terverifikasi' => 'Minggu ini selesai',
            'perlu_perbaikan' => $this->bisaKirim()
                ? 'Sisa '.$this->sisaWaktu($this->selesai()).' untuk kirim ulang'
                : 'Jendela pengiriman sudah ditutup',
            'terlewat' => 'Tidak ada bukti yang masuk',
            default => 'Jendela kirim dibuka dalam '.$this->sisaWaktu($this->mulai()),
        };
    }

    /**
     * Kunci aksi yang dipetakan ke route oleh tampilan.
     */
    public function aksi(): string
    {
        return match ($this->status()) {
            'siap_kirim' => 'kirim',
            'perlu_perbaikan' => $this->bisaKirim() ? 'perbaiki' : 'riwayat',
            'menunggu_verifikasi', 'terverifikasi' => 'riwayat',
            default => 'jadwal',
        };
    }

    public function aksiLabel(): string
    {
        return match ($this->aksi()) {
            'kirim' => 'Kirim bukti sekarang',
            'perbaiki' => 'Perbaiki & kirim ulang',
            'riwayat' => 'Lihat riwayat',
            default => 'Lihat jadwal berikutnya',
        };
    }

    /**
     * Nudge singkat yang hanya muncul saat ada hal yang perlu segera
     * diperhatikan. Status yang sudah selesai tidak menampilkan nudge.
     */
    public function nudge(): ?array
    {
        return match ($this->status()) {
            'siap_kirim' => $this->sisaDetik() <= 1800
                ? [
                    'kind' => 'danger',
                    'pesan' => 'Sisa '.$this->sisaWaktu($this->selesai()).' untuk mengirim bukti. Jangan ditunda.',
                ]
                : [
                    'kind' => 'info',
                    'pesan' => 'Jendela pengiriman dibuka sampai pukul '.$this->selesai()->format('H:i').' WIB.',
                ],
            'belum_dibuka' => $this->mulai()->isSameDay($this->sekarang->copy()->addDay())
                ? [
                    'kind' => 'warning',
                    'pesan' => 'Besok jadwal TTD. Siapkan video bukti malam ini.',
                ]
                : null,
            'perlu_perbaikan' => $this->bisaKirim()
                ? [
                    'kind' => 'warning',
                    'pesan' => 'Bukti perlu diperbaiki. Kirim ulang sebelum pukul '.$this->selesai()->format('H:i').' WIB.',
                ]
                : [
                    'kind' => 'danger',
                    'pesan' => 'Bukti perlu diperbaiki, tetapi jendela pengiriman sudah ditutup.',
                ],
            'terlewat' => [
                'kind' => 'danger',
                'pesan' => 'Minggu ini terlewat karena tidak ada bukti yang masuk.',
            ],
            default => null,
        };
    }

    public function kelasKalender(): string
    {
        return match ($this->status()) {
            'terverifikasi' => 'is-terverifikasi',
            'menunggu_verifikasi' => 'is-menunggu',
            'perlu_perbaikan' => 'is-perbaikan',
            'terlewat' => 'is-terlewat',
            'siap_kirim' => 'is-siap',
            default => 'is-belum',
        };
    }

    public function simbolKalender(): string
    {
        return match ($this->status()) {
            'terverifikasi' => '✓',
            'menunggu_verifikasi' => '•',
            'perlu_perbaikan' => '!',
            'terlewat' => '×',
            'siap_kirim' => '→',
            default => '·',
        };
    }

    public function mulai(): Carbon
    {
        return JendelaPengumpulan::mulai($this->jadwal);
    }

    public function selesai(): Carbon
    {
        return JendelaPengumpulan::selesai($this->jadwal);
    }

    /**
     * Hitung minggu terverifikasi berturut-turut dari siklus terbaru.
     * Siklus yang belum selesai (belum dibuka/siap/menunggu) dilewati,
     * sedangkan terlewat atau perlu perbaikan memutus streak.
     */
    public static function hitungStreak(Collection $daftar): int
    {
        $streak = 0;

        foreach ($daftar->reverse() as $siklus) {
            if (! $siklus instanceof self) {
                continue;
            }

            if ($siklus->status() === 'terverifikasi') {
                $streak++;

                continue;
            }

            if (in_array($siklus->status(), ['menunggu_verifikasi', 'siap_kirim', 'belum_dibuka'], true)) {
                continue;
            }

            break;
        }

        return $streak;
    }

    private function sisaDetik(): int
    {
        return $this->selesai()->getTimestamp() - $this->sekarang->getTimestamp();
    }

    private function sisaWaktu(Carbon $target): string
    {
        if ($target->lessThanOrEqualTo($this->sekarang)) {
            return 'kurang dari 1 menit';
        }

        $selisih = $this->sekarang->diff($target);
        $bagian = [];

        if ($selisih->d > 0) {
            $bagian[] = $selisih->d.' hari';
        }

        if ($selisih->h > 0) {
            $bagian[] = $selisih->h.' jam';
        }

        if ($selisih->i > 0 && $selisih->d === 0) {
            $bagian[] = $selisih->i.' menit';
        }

        if ($bagian === []) {
            $bagian[] = 'kurang dari 1 menit';
        }

        return implode(' ', array_slice($bagian, 0, 2));
    }
}

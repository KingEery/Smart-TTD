<?php

namespace App\Support;

use App\Models\JadwalTtd;
use Carbon\Carbon;

/**
 * Aturan jendela pengumpulan bukti konsumsi TTD.
 *
 * Bukti hanya boleh dikirim mulai 1 jam sebelum jadwal sampai
 * 1 jam sesudah jadwal. Logika ini dipakai bersama oleh controller
 * dan tampilan agar status yang dilihat remaja selalu konsisten
 * dengan aturan yang berlaku di server.
 */
class JendelaPengumpulan
{
    public const MENIT_SEBELUM = 60;

    public const MENIT_SESUDAH = 60;

    /**
     * Waktu jadwal sebagai objek Carbon (tanggal + jam, zona aplikasi).
     */
    public static function waktu(JadwalTtd $jadwal): Carbon
    {
        return Carbon::parse(
            $jadwal->tanggal_jadwal->format('Y-m-d')
            . ' '
            . $jadwal->jam_jadwal
        );
    }

    /**
     * Awal jendela pengumpulan.
     */
    public static function mulai(JadwalTtd $jadwal): Carbon
    {
        return self::waktu($jadwal)->subMinutes(self::MENIT_SEBELUM);
    }

    /**
     * Akhir jendela pengumpulan.
     */
    public static function selesai(JadwalTtd $jadwal): Carbon
    {
        return self::waktu($jadwal)->addMinutes(self::MENIT_SESUDAH);
    }

    /**
     * Status jendela pada waktu tertentu:
     * belum_dibuka, dibuka, atau ditutup.
     */
    public static function status(JadwalTtd $jadwal, ?Carbon $sekarang = null): string
    {
        $sekarang ??= now();

        if ($sekarang->lt(self::mulai($jadwal))) {
            return 'belum_dibuka';
        }

        if ($sekarang->gt(self::selesai($jadwal))) {
            return 'ditutup';
        }

        return 'dibuka';
    }

    /**
     * Label ramah untuk status jendela.
     */
    public static function label(string $status): string
    {
        return match ($status) {
            'dibuka' => 'Jendela pengiriman dibuka',
            'ditutup' => 'Jendela pengiriman sudah ditutup',
            default => 'Jendela pengiriman belum dibuka',
        };
    }
}

<?php

namespace Tests\Unit;

use App\Models\BuktiVideo;
use App\Models\JadwalTtd;
use App\Support\SiklusDosis;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Tests\TestCase;

class SiklusDosisTest extends TestCase
{
    public function test_status_mengikuti_jendela_waktu(): void
    {
        $jadwal = $this->jadwal();

        $this->assertSame(
            'belum_dibuka',
            SiklusDosis::untuk($jadwal, null, Carbon::parse('2026-12-07 17:00:00'))->status()
        );

        $this->assertSame(
            'siap_kirim',
            SiklusDosis::untuk($jadwal, null, Carbon::parse('2026-12-07 18:30:00'))->status()
        );

        $this->assertSame(
            'terlewat',
            SiklusDosis::untuk($jadwal, null, Carbon::parse('2026-12-07 20:30:00'))->status()
        );
    }

    public function test_status_bukti_menang_atas_status_jendela(): void
    {
        $jadwal = $this->jadwal();
        $setelahJendela = Carbon::parse('2026-12-07 21:00:00');

        $this->assertSame(
            'menunggu_verifikasi',
            SiklusDosis::untuk($jadwal, $this->bukti('menunggu_verifikasi'), $setelahJendela)->status()
        );

        $this->assertSame(
            'terverifikasi',
            SiklusDosis::untuk($jadwal, $this->bukti('terverifikasi'), $setelahJendela)->status()
        );

        $this->assertSame(
            'perlu_perbaikan',
            SiklusDosis::untuk($jadwal, $this->bukti('perlu_unggahan_ulang'), $setelahJendela)->status()
        );
    }

    public function test_aksi_mengikuti_status_dan_jendela(): void
    {
        $jadwal = $this->jadwal();
        $saatJendela = Carbon::parse('2026-12-07 19:30:00');
        $setelahJendela = Carbon::parse('2026-12-07 21:00:00');

        $siap = SiklusDosis::untuk($jadwal, null, $saatJendela);
        $this->assertSame('kirim', $siap->aksi());
        $this->assertSame('Kirim bukti sekarang', $siap->aksiLabel());

        $perbaiki = SiklusDosis::untuk($jadwal, $this->bukti('perlu_unggahan_ulang'), $saatJendela);
        $this->assertSame('perbaiki', $perbaiki->aksi());

        $lihatCatatan = SiklusDosis::untuk($jadwal, $this->bukti('perlu_unggahan_ulang'), $setelahJendela);
        $this->assertSame('riwayat', $lihatCatatan->aksi());
        $this->assertSame('Lihat riwayat', $lihatCatatan->aksiLabel());

        $terlewat = SiklusDosis::untuk($jadwal, null, $setelahJendela);
        $this->assertSame('jadwal', $terlewat->aksi());
    }

    public function test_hitung_mundur_memakai_bahasa_sederhana(): void
    {
        $jadwal = $this->jadwal();

        $this->assertSame(
            'Jendela kirim dibuka dalam 1 jam',
            SiklusDosis::untuk($jadwal, null, Carbon::parse('2026-12-07 17:00:00'))->hitungMundur()
        );

        $this->assertSame(
            'Sisa 1 jam 30 menit untuk kirim bukti',
            SiklusDosis::untuk($jadwal, null, Carbon::parse('2026-12-07 18:30:00'))->hitungMundur()
        );

        $this->assertSame(
            'Tidak ada bukti yang masuk',
            SiklusDosis::untuk($jadwal, null, Carbon::parse('2026-12-07 20:30:00'))->hitungMundur()
        );
    }

    public function test_streak_menghitung_minggu_terverifikasi_berturut_turut(): void
    {
        $sekarang = Carbon::parse('2026-12-07 19:30:00');

        $daftar = new Collection([
            SiklusDosis::untuk($this->jadwal('2026-11-16'), $this->bukti('terverifikasi'), $sekarang),
            SiklusDosis::untuk($this->jadwal('2026-11-23'), $this->bukti('terverifikasi'), $sekarang),
            SiklusDosis::untuk($this->jadwal('2026-11-30'), $this->bukti('terverifikasi'), $sekarang),
            SiklusDosis::untuk($this->jadwal('2026-12-07'), $this->bukti('menunggu_verifikasi'), $sekarang),
        ]);

        $this->assertSame(3, SiklusDosis::hitungStreak($daftar));
    }

    public function test_streak_putus_saat_ada_minggu_terlewat(): void
    {
        $sekarang = Carbon::parse('2026-12-07 21:00:00');

        $daftar = new Collection([
            SiklusDosis::untuk($this->jadwal('2026-11-23'), $this->bukti('terverifikasi'), $sekarang),
            SiklusDosis::untuk($this->jadwal('2026-11-30'), null, $sekarang),
            SiklusDosis::untuk($this->jadwal('2026-12-07'), $this->bukti('terverifikasi'), $sekarang),
        ]);

        $this->assertSame(1, SiklusDosis::hitungStreak($daftar));
    }

    public function test_nudge_muncul_saat_jadwal_besok(): void
    {
        $nudge = SiklusDosis::untuk(
            $this->jadwal('2026-12-07'),
            null,
            Carbon::parse('2026-12-06 10:00:00')
        )->nudge();

        $this->assertSame('warning', $nudge['kind']);
        $this->assertStringContainsString('Besok jadwal TTD', $nudge['pesan']);
    }

    public function test_nudge_info_saat_jendela_baru_dibuka(): void
    {
        $nudge = SiklusDosis::untuk(
            $this->jadwal('2026-12-07'),
            null,
            Carbon::parse('2026-12-07 18:10:00')
        )->nudge();

        $this->assertSame('info', $nudge['kind']);
        $this->assertStringContainsString('Jendela pengiriman dibuka sampai pukul 20:00', $nudge['pesan']);
    }

    public function test_nudge_merah_saat_sisa_30_menit(): void
    {
        $nudge = SiklusDosis::untuk(
            $this->jadwal('2026-12-07'),
            null,
            Carbon::parse('2026-12-07 19:35:00')
        )->nudge();

        $this->assertSame('danger', $nudge['kind']);
        $this->assertStringContainsString('Sisa 25 menit', $nudge['pesan']);
    }

    public function test_nudge_tidak_muncul_saat_sudah_terverifikasi(): void
    {
        $nudge = SiklusDosis::untuk(
            $this->jadwal('2026-12-07'),
            $this->bukti('terverifikasi'),
            Carbon::parse('2026-12-07 21:00:00')
        )->nudge();

        $this->assertNull($nudge);
    }

    private function jadwal(string $tanggal = '2026-12-07', string $jam = '19:00'): JadwalTtd
    {
        return new JadwalTtd([
            'tanggal_jadwal' => $tanggal,
            'jam_jadwal' => $jam,
            'is_active' => true,
        ]);
    }

    private function bukti(string $status): BuktiVideo
    {
        return new BuktiVideo([
            'status_verifikasi' => $status,
        ]);
    }
}

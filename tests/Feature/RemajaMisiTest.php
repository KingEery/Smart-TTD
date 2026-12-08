<?php

namespace Tests\Feature;

use App\Models\BuktiVideo;
use App\Models\JadwalTtd;
use App\Models\KonsumsiTtd;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RemajaMisiTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_dashboard_menampilkan_misi_dan_kalender(): void
    {
        Carbon::setTestNow('2026-12-07 18:30:00');

        $petugas = User::factory()->petugas()->create();
        $remaja = User::factory()->create();

        JadwalTtd::create([
            'tanggal_jadwal' => '2026-12-07',
            'jam_jadwal' => '19:00',
            'keterangan' => 'Jadwal uji misi',
            'is_active' => true,
            'created_by' => $petugas->id,
        ]);

        $response = $this->actingAs($remaja)->get(route('dashboard.remaja'));

        $response->assertOk()
            ->assertSee('Misi Minggu Ini')
            ->assertSee('Waktunya minum &amp; kirim bukti', false)
            ->assertSee('Siap dikirim')
            ->assertSee('12 Minggu Terakhir')
            ->assertSee('Progresmu')
            ->assertSee('Riwayat Terbaru');
    }

    public function test_streak_dan_timeline_muncul_di_dashboard_dan_riwayat(): void
    {
        Carbon::setTestNow('2026-12-07 19:30:00');

        $petugas = User::factory()->petugas()->create();
        $remaja = User::factory()->create();

        foreach (['2026-11-16', '2026-11-23', '2026-11-30'] as $tanggal) {
            $this->buatSiklus($petugas, $remaja, $tanggal, 'terverifikasi');
        }

        $this->buatSiklus($petugas, $remaja, '2026-12-07', 'menunggu_verifikasi');

        $this->actingAs($remaja)
            ->get(route('dashboard.remaja'))
            ->assertOk()
            ->assertSee('3 minggu berturut-turut')
            ->assertSee('Bukti sedang diperiksa')
            ->assertSee('Buka tautan Google Drive');

        $this->actingAs($remaja)
            ->get(route('remaja.bukti-video.index'))
            ->assertOk()
            ->assertSee('Buka tautan Google Drive')
            ->assertSee('Menunggu verifikasi');
    }

    public function test_halaman_jadwal_dan_form_bukti_memakai_status_siklus_yang_sama(): void
    {
        Carbon::setTestNow('2026-12-07 18:30:00');

        $petugas = User::factory()->petugas()->create();
        $remaja = User::factory()->create();

        JadwalTtd::create([
            'tanggal_jadwal' => '2026-12-07',
            'jam_jadwal' => '19:00',
            'keterangan' => 'Jadwal uji status',
            'is_active' => true,
            'created_by' => $petugas->id,
        ]);

        $this->actingAs($remaja)
            ->get(route('remaja.jadwal.index'))
            ->assertOk()
            ->assertSee('Siap dikirim')
            ->assertSee('Kirim bukti sekarang');

        $this->actingAs($remaja)
            ->get(route('remaja.bukti-video.create'))
            ->assertOk()
            ->assertSee('Kirim Bukti dalam 3 Langkah')
            ->assertSee('Cek tautan')
            ->assertSee('Siap dikirim')
            ->assertSee('infoJendela', false);
    }

    private function buatSiklus(
        User $petugas,
        User $remaja,
        string $tanggal,
        string $statusVerifikasi,
    ): void {
        $jadwal = JadwalTtd::create([
            'tanggal_jadwal' => $tanggal,
            'jam_jadwal' => '19:00',
            'keterangan' => 'Jadwal uji',
            'is_active' => true,
            'created_by' => $petugas->id,
        ]);

        $konsumsi = KonsumsiTtd::create([
            'user_id' => $remaja->id,
            'jadwal_ttd_id' => $jadwal->id,
            'tanggal_konsumsi' => $jadwal->tanggal_jadwal,
            'status_konsumsi' => $statusVerifikasi === 'terverifikasi' ? 'sudah' : 'tidak_diketahui',
        ]);

        BuktiVideo::create([
            'user_id' => $remaja->id,
            'konsumsi_ttd_id' => $konsumsi->id,
            'link_drive' => 'https://drive.google.com/file/d/abc_123/view',
            'status_verifikasi' => $statusVerifikasi,
        ]);
    }
}

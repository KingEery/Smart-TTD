<?php

namespace Tests\Feature;

use App\Models\BuktiVideo;
use App\Models\JadwalTtd;
use App\Models\KonsumsiTtd;
use App\Models\School;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardPetugasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-12-06 10:00:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_petugas_melihat_section_grafik_monitoring(): void
    {
        $petugas = User::factory()->petugas()->create();

        $this->actingAs($petugas)
            ->get(route('dashboard.admin'))
            ->assertOk()
            ->assertSee('Grafik Monitoring Peserta')
            ->assertSee('Pertumbuhan Peserta')
            ->assertSee('Status Verifikasi Bukti')
            ->assertSee('Partisipasi per Jadwal');
    }

    public function test_data_grafik_menghitung_peserta_status_dan_partisipasi(): void
    {
        $petugas = User::factory()->petugas()->create();

        // Peserta lama (di luar jendela 6 bulan) menjadi baseline kumulatif,
        // peserta baru masuk ke bulan Oktober 2026.
        $remajaLama = User::factory()->create([
            'created_at' => now()->subMonths(8),
        ]);
        $remajaBaru = User::factory()->create([
            'created_at' => now()->subMonths(2),
        ]);

        $jadwal = JadwalTtd::create([
            'tanggal_jadwal' => today()->subWeek()->toDateString(),
            'jam_jadwal' => '10:00',
            'keterangan' => 'Jadwal uji grafik',
            'is_active' => true,
            'created_by' => $petugas->id,
        ]);

        $konsumsi = KonsumsiTtd::create([
            'user_id' => $remajaBaru->id,
            'jadwal_ttd_id' => $jadwal->id,
            'tanggal_konsumsi' => $jadwal->tanggal_jadwal,
            'status_konsumsi' => 'sudah',
        ]);

        BuktiVideo::create([
            'user_id' => $remajaBaru->id,
            'konsumsi_ttd_id' => $konsumsi->id,
            'link_drive' => 'https://drive.google.com/file/d/abc_123/view',
            'status_verifikasi' => 'terverifikasi',
        ]);

        $response = $this->actingAs($petugas)
            ->get(route('dashboard.admin'))
            ->assertOk();

        $response->assertViewHas('totalRemaja', 2);
        $response->assertViewHas('totalBukti', 1);

        $pesertaPerBulan = $response->viewData('pesertaPerBulan');

        $this->assertCount(6, $pesertaPerBulan);
        $this->assertSame(2, $pesertaPerBulan->last()['kumulatif']);
        $this->assertSame(1, collect($pesertaPerBulan)->sum('baru'));

        $statusBukti = collect($response->viewData('statusBukti'));

        $this->assertSame(1, $statusBukti->firstWhere('label', 'Terverifikasi')['jumlah']);
        $this->assertSame(100.0, $statusBukti->firstWhere('label', 'Terverifikasi')['persen']);
        $this->assertSame(0, $statusBukti->firstWhere('label', 'Menunggu Verifikasi')['jumlah']);

        $partisipasi = $response->viewData('partisipasiJadwal');

        $this->assertCount(1, $partisipasi);
        $this->assertSame(1, $partisipasi->first()['pengirim']);
        $this->assertSame(2, $partisipasi->first()['total']);
        $this->assertSame(50.0, $partisipasi->first()['persen']);
    }

    public function test_dashboard_petugas_menampilkan_empty_state_grafik(): void
    {
        $petugas = User::factory()->petugas()->create();

        $this->actingAs($petugas)
            ->get(route('dashboard.admin'))
            ->assertOk()
            ->assertSee('Belum ada peserta')
            ->assertSee('Belum ada bukti')
            ->assertSee('Belum ada jadwal');
    }

    public function test_remaja_tidak_bisa_mengakses_dashboard_petugas(): void
    {
        $remaja = User::factory()->create();

        $this->actingAs($remaja)
            ->get(route('dashboard.admin'))
            ->assertForbidden();
    }

    public function test_petugas_melihat_jumlah_bukti_menunggu_dari_sekolahnya(): void
    {
        $school = School::factory()->create();
        $petugas = User::factory()->petugas()->create(['school_id' => $school->id]);
        $siswaSekolah = User::factory()->create(['school_id' => $school->id]);
        $siswaLain = User::factory()->create();

        foreach ([$siswaSekolah, $siswaLain] as $siswa) {
            $jadwal = JadwalTtd::create([
                'tanggal_jadwal' => today(),
                'jam_jadwal' => '10:00',
                'is_active' => true,
                'created_by' => $petugas->id,
                'school_id' => $siswa->school_id,
            ]);
            $konsumsi = KonsumsiTtd::create([
                'user_id' => $siswa->id,
                'jadwal_ttd_id' => $jadwal->id,
                'tanggal_konsumsi' => today(),
                'status_konsumsi' => 'tidak_diketahui',
            ]);
            BuktiVideo::create([
                'user_id' => $siswa->id,
                'konsumsi_ttd_id' => $konsumsi->id,
                'link_drive' => 'https://drive.google.com/file/d/pending-'.$siswa->id.'/view',
                'status_verifikasi' => 'menunggu_verifikasi',
            ]);
        }

        $this->actingAs($petugas)
            ->get(route('dashboard.petugas'))
            ->assertOk()
            ->assertSee('Buka Bukti Menunggu Verifikasi (1)');
    }
}

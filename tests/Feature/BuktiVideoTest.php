<?php

namespace Tests\Feature;

use App\Models\BuktiVideo;
use App\Models\JadwalTtd;
use App\Models\KonsumsiTtd;
use App\Models\School;
use App\Models\User;
use App\Notifications\BuktiVideoDiterima;
use App\Notifications\HasilVerifikasiBukti;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class BuktiVideoTest extends TestCase
{
    use RefreshDatabase;

    private User $petugas;

    private User $remaja;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-12-06 10:00:00');

        $this->petugas = User::factory()->petugas()->create();
        $this->remaja = User::factory()->create(['name' => 'Remaja Uji']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_remaja_bisa_mengirim_link_drive_yang_valid(): void
    {
        Notification::fake();

        $jadwal = $this->buatJadwal();

        $response = $this->actingAs($this->remaja)->post(route('remaja.bukti-video.store'), [
            'jadwal_ttd_id' => $jadwal->id,
            'link_drive' => 'https://drive.google.com/file/d/abc_123/view?usp=sharing',
            'catatan' => 'Diminum setelah makan.',
        ]);

        $response->assertRedirect(route('remaja.bukti-video.index'));

        $this->assertDatabaseHas('bukti_video', [
            'user_id' => $this->remaja->id,
            'link_drive' => 'https://drive.google.com/file/d/abc_123/view',
            'status_verifikasi' => 'menunggu_verifikasi',
        ]);

        $this->assertDatabaseHas('konsumsi_ttd', [
            'user_id' => $this->remaja->id,
            'jadwal_ttd_id' => $jadwal->id,
            'status_konsumsi' => 'tidak_diketahui',
        ]);

        Notification::assertSentTo($this->petugas, BuktiVideoDiterima::class);
    }

    public function test_link_yang_menyamar_sebagai_google_drive_ditolak(): void
    {
        $jadwal = $this->buatJadwal();

        $response = $this->actingAs($this->remaja)->post(route('remaja.bukti-video.store'), [
            'jadwal_ttd_id' => $jadwal->id,
            'link_drive' => 'https://evil.example/?drive.google.com/file/d/abc/view',
        ]);

        $response->assertSessionHasErrors('link_drive');

        $this->assertDatabaseCount('bukti_video', 0);
    }

    public function test_bukti_di_luar_jendela_waktu_ditolak(): void
    {
        $jadwal = $this->buatJadwal([
            'tanggal_jadwal' => today()->addDay()->toDateString(),
        ]);

        $response = $this->actingAs($this->remaja)->post(route('remaja.bukti-video.store'), [
            'jadwal_ttd_id' => $jadwal->id,
            'link_drive' => 'https://drive.google.com/file/d/abc_123/view',
        ]);

        $response->assertSessionHas('error');

        $this->assertDatabaseCount('bukti_video', 0);
    }

    public function test_bukti_ganda_untuk_jadwal_yang_sama_ditolak(): void
    {
        $jadwal = $this->buatJadwal();

        $payload = [
            'jadwal_ttd_id' => $jadwal->id,
            'link_drive' => 'https://drive.google.com/file/d/abc_123/view',
        ];

        $this->actingAs($this->remaja)
            ->post(route('remaja.bukti-video.store'), $payload)
            ->assertRedirect(route('remaja.bukti-video.index'));

        $this->actingAs($this->remaja)
            ->post(route('remaja.bukti-video.store'), $payload)
            ->assertSessionHas('error');

        $this->assertDatabaseCount('bukti_video', 1);
    }

    public function test_cek_tautan_mengembalikan_tautan_kanonik(): void
    {
        $this->actingAs($this->remaja)
            ->postJson(route('remaja.bukti-video.check-link'), [
                'link_drive' => 'https://drive.google.com/file/d/abc_123/view?usp=sharing',
            ])
            ->assertOk()
            ->assertJson([
                'valid' => true,
                'canonical' => 'https://drive.google.com/file/d/abc_123/view',
                'sudah_dipakai' => false,
            ]);
    }

    public function test_cek_tautan_menolak_folder_dan_domain_lain(): void
    {
        $this->actingAs($this->remaja)
            ->postJson(route('remaja.bukti-video.check-link'), [
                'link_drive' => 'https://drive.google.com/drive/folders/abc_123',
            ])
            ->assertStatus(422)
            ->assertJson(['valid' => false]);

        $this->actingAs($this->remaja)
            ->postJson(route('remaja.bukti-video.check-link'), [
                'link_drive' => 'https://evil.example/file/d/abc_123/view',
            ])
            ->assertStatus(422)
            ->assertJson(['valid' => false]);
    }

    public function test_cek_tautan_memberi_pesan_saat_jadwal_belum_dibuka(): void
    {
        $jadwal = $this->buatJadwal([
            'tanggal_jadwal' => today()->addDay()->toDateString(),
        ]);

        $this->actingAs($this->remaja)
            ->postJson(route('remaja.bukti-video.check-link'), [
                'link_drive' => 'https://drive.google.com/file/d/abc_123/view',
                'jadwal_ttd_id' => $jadwal->id,
            ])
            ->assertOk()
            ->assertJsonPath('pesan_jadwal', 'Jendela pengiriman untuk jadwal ini belum dibuka.');
    }

    public function test_cek_tautan_memberi_tahu_jika_tautan_sudah_pernah_dipakai(): void
    {
        $this->buatBukti();

        $this->actingAs($this->remaja)
            ->postJson(route('remaja.bukti-video.check-link'), [
                'link_drive' => 'https://drive.google.com/file/d/abc_123/view?usp=sharing',
            ])
            ->assertOk()
            ->assertJson([
                'valid' => true,
                'sudah_dipakai' => true,
            ]);
    }

    public function test_petugas_memverifikasi_dan_remaja_mendapat_email_hasil(): void
    {
        Notification::fake();

        $video = $this->buatBukti();

        $this->actingAs($this->petugas)
            ->post(route('admin.bukti-video.verify', $video), [
                'hasil' => 'terverifikasi',
                'catatan_verifikasi' => 'Video jelas.',
            ])
            ->assertRedirect(route('admin.bukti-video.index'));

        $this->assertDatabaseHas('bukti_video', [
            'id' => $video->id,
            'status_verifikasi' => 'terverifikasi',
        ]);

        $this->assertDatabaseHas('konsumsi_ttd', [
            'id' => $video->konsumsi_ttd_id,
            'status_konsumsi' => 'sudah',
        ]);

        Notification::assertSentTo(
            $this->remaja,
            HasilVerifikasiBukti::class,
            fn (HasilVerifikasiBukti $notification) => $notification->hasil === 'terverifikasi'
        );
    }

    public function test_petugas_sekolah_bisa_memverifikasi_bukti_siswanya_sendiri(): void
    {
        Notification::fake();

        $school = School::factory()->create();
        $petugasSekolah = User::factory()->create([
            'role' => 'pengurus',
            'pengurus_status' => 'disetujui',
            'school_id' => $school->id,
            'school_status' => 'disetujui',
            'email_verified_at' => now(),
        ]);
        $siswa = User::factory()->create([
            'school_id' => $school->id,
            'school_status' => 'disetujui',
        ]);
        $jadwal = JadwalTtd::create([
            'tanggal_jadwal' => today(),
            'jam_jadwal' => now()->format('H:i'),
            'keterangan' => 'Jadwal sekolah',
            'is_active' => true,
            'created_by' => $petugasSekolah->id,
            'school_id' => $school->id,
        ]);
        $konsumsi = KonsumsiTtd::create([
            'user_id' => $siswa->id,
            'jadwal_ttd_id' => $jadwal->id,
            'tanggal_konsumsi' => $jadwal->tanggal_jadwal,
            'status_konsumsi' => 'tidak_diketahui',
        ]);
        $video = BuktiVideo::create([
            'user_id' => $siswa->id,
            'konsumsi_ttd_id' => $konsumsi->id,
            'link_drive' => 'https://drive.google.com/file/d/school-proof/view',
            'status_verifikasi' => 'menunggu_verifikasi',
        ]);

        $this->actingAs($petugasSekolah)
            ->post(route('admin.bukti-video.verify', $video), [
                'hasil' => 'terverifikasi',
            ])
            ->assertRedirect(route('admin.bukti-video.index'));

        $this->assertDatabaseHas('bukti_video', [
            'id' => $video->id,
            'status_verifikasi' => 'terverifikasi',
        ]);
        $this->assertDatabaseHas('konsumsi_ttd', [
            'id' => $konsumsi->id,
            'status_konsumsi' => 'sudah',
        ]);
    }

    public function test_pengurus_sekolah_bisa_membuka_daftar_bukti_verifikasi(): void
    {
        $school = School::factory()->create();
        $petugasSekolah = User::factory()->create([
            'role' => 'pengurus',
            'pengurus_status' => 'disetujui',
            'school_id' => $school->id,
            'school_status' => 'disetujui',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($petugasSekolah)
            ->get(route('admin.bukti-video.index'))
            ->assertOk()
            ->assertSee('Verifikasi Bukti Konsumsi TTD');
    }

    public function test_permintaan_kirim_ulang_wajib_menyertakan_catatan(): void
    {
        $video = $this->buatBukti();

        $this->actingAs($this->petugas)
            ->post(route('admin.bukti-video.verify', $video), [
                'hasil' => 'perlu_unggahan_ulang',
            ])
            ->assertSessionHasErrors('catatan_verifikasi');

        $this->assertDatabaseHas('bukti_video', [
            'id' => $video->id,
            'status_verifikasi' => 'menunggu_verifikasi',
        ]);
    }

    public function test_filter_status_verifikasi_hanya_menampilkan_data_yang_cocok(): void
    {
        $videoTerverifikasi = $this->buatBukti(status: 'terverifikasi');
        $videoMenunggu = $this->buatBukti(status: 'menunggu_verifikasi', remaja: User::factory()->create(['name' => 'Peserta Lain']));

        $response = $this->actingAs($this->petugas)->get(route('admin.bukti-video.index', [
            'status' => 'terverifikasi',
        ]));

        $response->assertOk()
            ->assertSee($videoTerverifikasi->user->name)
            ->assertDontSee($videoMenunggu->user->name);
    }

    private function buatJadwal(array $overrides = []): JadwalTtd
    {
        return JadwalTtd::create(array_merge([
            'tanggal_jadwal' => today()->toDateString(),
            'jam_jadwal' => now()->format('H:i'),
            'keterangan' => 'Jadwal uji',
            'is_active' => true,
            'created_by' => $this->petugas->id,
        ], $overrides));
    }

    private function buatBukti(
        string $status = 'menunggu_verifikasi',
        ?User $remaja = null,
        ?JadwalTtd $jadwal = null,
    ): BuktiVideo {
        $remaja ??= $this->remaja;
        $jadwal ??= $this->buatJadwal();

        $konsumsi = KonsumsiTtd::create([
            'user_id' => $remaja->id,
            'jadwal_ttd_id' => $jadwal->id,
            'tanggal_konsumsi' => $jadwal->tanggal_jadwal,
            'status_konsumsi' => 'tidak_diketahui',
        ]);

        return BuktiVideo::create([
            'user_id' => $remaja->id,
            'konsumsi_ttd_id' => $konsumsi->id,
            'link_drive' => 'https://drive.google.com/file/d/abc_123/view',
            'status_verifikasi' => $status,
        ]);
    }
}

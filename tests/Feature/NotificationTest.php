<?php

namespace Tests\Feature;

use App\Models\BuktiVideo;
use App\Models\JadwalTtd;
use App\Models\KonsumsiTtd;
use App\Models\School;
use App\Models\User;
use App\Notifications\BuktiVideoDiterima;
use App\Notifications\HasilVerifikasiBukti;
use App\Notifications\JadwalTtdReminder;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_command_mengirim_pengingat_h_min_1_dan_tidak_mengulang(): void
    {
        Carbon::setTestNow('2026-12-06 18:00:00');

        $petugas = User::factory()->petugas()->create();
        $remajaA = User::factory()->create(['name' => 'Remaja A']);
        $remajaB = User::factory()->create(['name' => 'Remaja B']);

        $jadwal = JadwalTtd::create([
            'tanggal_jadwal' => today()->addDay()->toDateString(),
            'jam_jadwal' => '10:00',
            'keterangan' => 'Jadwal besok',
            'is_active' => true,
            'created_by' => $petugas->id,
        ]);

        Notification::fake();

        $this->artisan('ttd:kirim-pengingat')->assertSuccessful();

        Notification::assertSentTo($remajaA, JadwalTtdReminder::class);
        Notification::assertSentTo($remajaB, JadwalTtdReminder::class);
        $this->assertNotNull($jadwal->fresh()->reminder_sent_at);

        $this->artisan('ttd:kirim-pengingat')->assertSuccessful();

        Notification::assertCount(2);
    }

    public function test_dry_run_tidak_mengirim_dan_tidak_menandai_jadwal(): void
    {
        Carbon::setTestNow('2026-12-06 18:00:00');

        User::factory()->create();
        $jadwal = JadwalTtd::create([
            'tanggal_jadwal' => today()->addDay()->toDateString(),
            'jam_jadwal' => '10:00',
            'is_active' => true,
        ]);

        Notification::fake();

        $this->artisan('ttd:kirim-pengingat --dry-run')->assertSuccessful();

        Notification::assertNothingSent();
        $this->assertNull($jadwal->fresh()->reminder_sent_at);
    }

    public function test_pengingat_hanya_dikirim_ke_siswa_dari_sekolah_jadwal(): void
    {
        Carbon::setTestNow('2026-12-06 18:00:00');

        $sekolahA = School::factory()->create();
        $sekolahB = School::factory()->create();
        $remajaA = User::factory()->create(['school_id' => $sekolahA->id]);
        $remajaB = User::factory()->create(['school_id' => $sekolahB->id]);
        $jadwal = JadwalTtd::create([
            'tanggal_jadwal' => today()->addDay()->toDateString(),
            'jam_jadwal' => '10:00',
            'is_active' => true,
            'school_id' => $sekolahA->id,
        ]);

        Notification::fake();

        $this->artisan('ttd:kirim-pengingat')->assertSuccessful();

        Notification::assertSentTo($remajaA, JadwalTtdReminder::class);
        Notification::assertNotSentTo($remajaB, JadwalTtdReminder::class);
        $this->assertNotNull($jadwal->fresh()->reminder_sent_at);
    }

    public function test_opsi_force_mengirim_ulang_pengingat_yang_sudah_ditandai(): void
    {
        Carbon::setTestNow('2026-12-06 18:00:00');

        $remaja = User::factory()->create();
        $jadwal = JadwalTtd::create([
            'tanggal_jadwal' => today()->addDay()->toDateString(),
            'jam_jadwal' => '10:00',
            'is_active' => true,
        ]);

        $jadwal->forceFill(['reminder_sent_at' => now()])->save();

        Notification::fake();

        $this->artisan('ttd:kirim-pengingat --hari=1 --force')->assertSuccessful();

        Notification::assertSentTo($remaja, JadwalTtdReminder::class);
    }

    public function test_tiga_template_email_dapat_dirender(): void
    {
        Carbon::setTestNow('2026-12-06 10:00:00');

        $petugas = User::factory()->petugas()->create();
        $remaja = User::factory()->create(['name' => 'Remaja Uji']);

        $jadwal = JadwalTtd::create([
            'tanggal_jadwal' => today()->toDateString(),
            'jam_jadwal' => '10:00',
            'keterangan' => 'Jadwal uji',
            'is_active' => true,
            'created_by' => $petugas->id,
        ]);

        $konsumsi = KonsumsiTtd::create([
            'user_id' => $remaja->id,
            'jadwal_ttd_id' => $jadwal->id,
            'tanggal_konsumsi' => $jadwal->tanggal_jadwal,
            'status_konsumsi' => 'tidak_diketahui',
        ]);

        $bukti = BuktiVideo::create([
            'user_id' => $remaja->id,
            'konsumsi_ttd_id' => $konsumsi->id,
            'link_drive' => 'https://drive.google.com/file/d/abc_123/view',
        ]);

        $reminder = (new JadwalTtdReminder($jadwal))->toMail($remaja)->render()->toHtml();
        $this->assertStringContainsString('Pengingat Jadwal TTD', $reminder);

        $diterima = (new BuktiVideoDiterima($bukti))->toMail($petugas)->render()->toHtml();
        $this->assertStringContainsString('Bukti TTD Baru Menunggu Verifikasi', $diterima);

        $hasil = (new HasilVerifikasiBukti($bukti, 'terverifikasi'))->toMail($remaja)->render()->toHtml();
        $this->assertStringContainsString('Sudah Terverifikasi', $hasil);
    }
}

<?php

namespace Tests\Feature;

use App\Models\School;
use App\Models\User;
use App\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_remaja_belum_verifikasi_diarahkan_ke_halaman_verifikasi(): void
    {
        $remaja = User::factory()->create(['email_verified_at' => null]);

        $this->actingAs($remaja)
            ->get(route('dashboard.remaja'))
            ->assertRedirect(route('verification.notice'));
    }

    public function test_login_akun_belum_verifikasi_diarahkan_ke_halaman_verifikasi(): void
    {
        $remaja = User::factory()->create([
            'email' => 'belum@example.test',
            'email_verified_at' => null,
            'password' => 'rahasia123',
        ]);

        $this->post(route('login.process'), [
            'email' => 'belum@example.test',
            'password' => 'rahasia123',
        ])->assertRedirect(route('verification.notice'));

        $this->assertAuthenticatedAs($remaja);
    }

    public function test_tautan_verifikasi_menandai_email_dan_membuka_dashboard(): void
    {
        $remaja = User::factory()->create(['email_verified_at' => null]);

        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $remaja->id,
            'hash' => sha1($remaja->email),
        ]);

        $this->actingAs($remaja)
            ->get($url)
            ->assertRedirect(route('dashboard.remaja'));

        $this->assertNotNull($remaja->fresh()->email_verified_at);
    }

    public function test_tautan_verifikasi_tanpa_tanda_tangan_ditolak(): void
    {
        $remaja = User::factory()->create(['email_verified_at' => null]);

        $this->actingAs($remaja)
            ->get(route('verification.verify', [
                'id' => $remaja->id,
                'hash' => sha1($remaja->email),
            ]))
            ->assertForbidden();
    }

    public function test_remaja_bisa_meminta_kirim_ulang_tautan_verifikasi(): void
    {
        Notification::fake();

        $remaja = User::factory()->create(['email_verified_at' => null]);

        $this->actingAs($remaja)
            ->post(route('verification.send'))
            ->assertRedirect();

        Notification::assertSentTo($remaja, VerifyEmail::class);
    }

    public function test_halaman_verifikasi_bisa_dibuka(): void
    {
        $remaja = User::factory()->create(['email_verified_at' => null]);

        $this->actingAs($remaja)
            ->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('Verifikasi Email Kamu')
            ->assertSee($remaja->email);
    }

    public function test_registrasi_mengirim_email_verifikasi_lewat_maily(): void
    {
        Http::fake([
            'https://maily.id/*' => Http::response([
                'id' => 'abc123',
                'status' => 'queued',
            ], 202),
        ]);

        config([
            'mail.default' => 'maily',
            'mail.mailers.maily' => [
                'transport' => 'maily',
                'api_key' => 'ml_live_test',
                'endpoint' => 'https://maily.id/api/v1/emails/send',
            ],
        ]);

        Mail::purge('maily');

        School::factory()->create(['kode_unik' => 'ABCD2345']);

        $this->post(route('register.store'), [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.test',
            'kelas' => 'XI IPA 2',
            'sekolah' => 'SMA Negeri 1',
            'school_code' => 'ABCD2345',
            'no_hp' => '081234567890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('verification.notice'));

        Http::assertSent(function (Request $request) {
            $data = $request->data();

            return $request->url() === 'https://maily.id/api/v1/emails/send'
                && $request->hasHeader('X-API-Key', 'ml_live_test')
                && $data['to'] === 'siti@example.test'
                && str_contains($data['html'] ?? '', '/email/verify/');
        });
    }

    public function test_petugas_belum_verifikasi_otomatis_diverifikasi_saat_login(): void
    {
        $petugas = User::factory()->petugas()->create([
            'email' => 'petugas@example.test',
            'email_verified_at' => null,
        ]);

        $this->post(route('login.process'), [
            'email' => 'petugas@example.test',
            'password' => 'password',
        ])->assertRedirect(route('dashboard.admin'));

        $this->assertNotNull($petugas->fresh()->email_verified_at);
    }

    public function test_petugas_belum_verifikasi_diarahkan_ke_dashboard_dari_halaman_verifikasi(): void
    {
        $petugas = User::factory()->petugas()->create(['email_verified_at' => null]);

        $this->actingAs($petugas)
            ->get(route('verification.notice'))
            ->assertRedirect(route('dashboard.admin'));

        $this->assertNotNull($petugas->fresh()->email_verified_at);
    }
}

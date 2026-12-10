<?php

namespace Tests\Feature;

use App\Models\School;
use App\Models\User;
use App\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('dashboard.remaja'))
            ->assertRedirect(route('login'));
    }

    public function test_remaja_tidak_bisa_membuka_area_petugas(): void
    {
        $remaja = User::factory()->create();

        $this->actingAs($remaja)
            ->get(route('admin.jadwal.index'))
            ->assertForbidden();
    }

    public function test_petugas_tidak_bisa_membuka_dashboard_remaja(): void
    {
        $petugas = User::factory()->petugas()->create();

        $this->actingAs($petugas)
            ->get(route('dashboard.remaja'))
            ->assertForbidden();
    }

    public function test_registrasi_membuat_akun_remaja_dan_mengirim_verifikasi(): void
    {
        Notification::fake();
        School::factory()->create(['kode_unik' => 'ABCD2345']);

        $response = $this->post(route('register.store'), [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.test',
            'kelas' => 'XI IPA 2',
            'sekolah' => 'SMA Negeri 1',
            'school_code' => 'ABCD2345',
            'no_hp' => '081234567890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('verification.notice'));

        $this->assertAuthenticated();

        $user = User::where('email', 'siti@example.test')->firstOrFail();

        $this->assertSame('remaja', $user->role);
        $this->assertSame('XI IPA 2', $user->kelas);
        $this->assertNull($user->email_verified_at);

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_percobaan_login_dibatasi_setelah_lima_kali_gagal(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.process'), [
                'email' => 'tidak-ada@example.test',
                'password' => 'salah',
            ])->assertStatus(302);
        }

        $this->post(route('login.process'), [
            'email' => 'tidak-ada@example.test',
            'password' => 'salah',
        ])->assertStatus(429);
    }
}

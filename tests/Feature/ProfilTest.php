<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ProfilTest extends TestCase
{
    use RefreshDatabase;

    public function test_remaja_bisa_membuka_halaman_profil(): void
    {
        $remaja = User::factory()->create([
            'kelas' => 'X IPA 1',
            'sekolah' => 'SMA Negeri 1',
            'no_hp' => '081234567890',
        ]);

        $this->actingAs($remaja)
            ->get(route('profil.edit'))
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertSee('Nomor HP')
            ->assertSee('SMA Negeri 1');
    }

    public function test_petugas_tidak_melihat_field_peserta_di_profil(): void
    {
        $petugas = User::factory()->petugas()->create();

        $this->actingAs($petugas)
            ->get(route('profil.edit'))
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertDontSee('Nomor HP');
    }

    public function test_remaja_bisa_memperbarui_data_profil(): void
    {
        $remaja = User::factory()->create([
            'kelas' => 'X IPA 1',
            'sekolah' => 'SMA Negeri 1',
            'no_hp' => '081234567890',
        ]);

        $this->actingAs($remaja)
            ->put(route('profil.update'), [
                'name' => 'Nama Baru',
                'email' => $remaja->email,
                'kelas' => 'XI IPA 2',
                'sekolah' => 'SMA Negeri 2',
                'no_hp' => '081298765432',
            ])
            ->assertRedirect(route('profil.edit'));

        $remaja->refresh();

        $this->assertSame('Nama Baru', $remaja->name);
        $this->assertSame('XI IPA 2', $remaja->kelas);
        $this->assertSame('SMA Negeri 2', $remaja->sekolah);
        $this->assertSame('081298765432', $remaja->no_hp);
        $this->assertNotNull($remaja->email_verified_at);
    }

    public function test_ganti_email_mereset_verifikasi_dan_mengirim_tautan_baru(): void
    {
        Notification::fake();

        $remaja = User::factory()->create([
            'kelas' => 'X IPA 1',
            'sekolah' => 'SMA Negeri 1',
            'no_hp' => '081234567890',
        ]);

        $this->actingAs($remaja)
            ->put(route('profil.update'), [
                'name' => $remaja->name,
                'email' => 'email-baru@example.test',
                'kelas' => $remaja->kelas,
                'sekolah' => $remaja->sekolah,
                'no_hp' => $remaja->no_hp,
            ])
            ->assertRedirect(route('verification.notice'));

        $remaja->refresh();

        $this->assertSame('email-baru@example.test', $remaja->email);
        $this->assertNull($remaja->email_verified_at);

        Notification::assertSentTo($remaja, VerifyEmail::class);
    }

    public function test_ganti_password_wajib_password_lama(): void
    {
        $remaja = User::factory()->create(['password' => 'rahasia123']);

        $this->actingAs($remaja)
            ->put(route('profil.password'), [
                'current_password' => 'salah',
                'password' => 'baru12345',
                'password_confirmation' => 'baru12345',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('rahasia123', $remaja->fresh()->password));

        $this->actingAs($remaja)
            ->put(route('profil.password'), [
                'current_password' => 'rahasia123',
                'password' => 'baru12345',
                'password_confirmation' => 'baru12345',
            ])
            ->assertRedirect(route('profil.edit'));

        $this->assertTrue(Hash::check('baru12345', $remaja->fresh()->password));
    }

    public function test_petugas_hanya_mengubah_data_dasar(): void
    {
        $petugas = User::factory()->petugas()->create();

        $this->actingAs($petugas)
            ->put(route('profil.update'), [
                'name' => 'Petugas Baru',
                'email' => $petugas->email,
                'kelas' => 'Tidak boleh tersimpan',
                'sekolah' => 'Tidak boleh tersimpan',
                'no_hp' => '081234567890',
            ])
            ->assertRedirect(route('profil.edit'));

        $petugas->refresh();

        $this->assertSame('Petugas Baru', $petugas->name);
        $this->assertNull($petugas->kelas);
        $this->assertNull($petugas->sekolah);
        $this->assertNull($petugas->no_hp);
    }

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('profil.edit'))
            ->assertRedirect(route('login'));
    }
}

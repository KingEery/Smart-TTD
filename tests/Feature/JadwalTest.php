<?php

namespace Tests\Feature;

use App\Models\JadwalTtd;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalTest extends TestCase
{
    use RefreshDatabase;

    public function test_petugas_tidak_bisa_membuat_jadwal_di_masa_lalu(): void
    {
        $petugas = User::factory()->petugas()->create();

        $this->actingAs($petugas)
            ->post(route('admin.jadwal.store'), [
                'tanggal_jadwal' => today()->subDay()->toDateString(),
                'jam_jadwal' => '10:00',
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('tanggal_jadwal');

        $this->assertDatabaseCount('jadwal_ttd', 0);
    }

    public function test_admin_tidak_memiliki_akses_membuat_jadwal(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.jadwal.create'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('admin.jadwal.store'), [
                'tanggal_jadwal' => today()->addDay()->toDateString(),
                'jam_jadwal' => '10:00',
                'is_active' => '1',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('jadwal_ttd', 0);
    }

    public function test_perubahan_waktu_jadwal_mereset_penanda_pengingat(): void
    {
        $petugas = User::factory()->petugas()->create();

        $jadwal = JadwalTtd::create([
            'tanggal_jadwal' => today()->addDay()->toDateString(),
            'jam_jadwal' => '10:00',
            'is_active' => true,
            'created_by' => $petugas->id,
        ]);

        $jadwal->forceFill(['reminder_sent_at' => now()])->save();

        $this->actingAs($petugas)
            ->put(route('admin.jadwal.update', $jadwal), [
                'tanggal_jadwal' => today()->addDays(2)->toDateString(),
                'jam_jadwal' => '11:00',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.jadwal.index'));

        $this->assertNull($jadwal->fresh()->reminder_sent_at);
    }
}

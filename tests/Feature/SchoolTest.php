<?php

namespace Tests\Feature;

use App\Models\JadwalTtd;
use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolTest extends TestCase
{
    use RefreshDatabase;

    public function test_petugas_membuat_sekolah_dan_mendapat_kode_unik(): void
    {
        $petugas = User::factory()->petugas()->create();

        $this->actingAs($petugas)
            ->post(route('admin.sekolah.store'), [
                'nama' => 'SMA Negeri 1 Bandung',
                'alamat' => 'Jl. Contoh No. 1',
            ])
            ->assertRedirect(route('admin.sekolah.edit'));

        $school = School::firstOrFail();
        $petugas->refresh();

        $this->assertSame('SMA Negeri 1 Bandung', $school->nama);
        $this->assertSame($school->id, $petugas->school_id);
        $this->assertSame(8, strlen($school->kode_unik));
    }

    public function test_siswa_daftar_dengan_kode_sekolah_langsung_menunggu_verifikasi(): void
    {
        $school = School::factory()->create([
            'nama' => 'SMA Negeri 2',
            'kode_unik' => 'ABCD2345',
        ]);

        $this->post(route('register.store'), [
            'name' => 'Siti Aisyah',
            'email' => 'siti@example.test',
            'kelas' => 'X IPA 1',
            'no_hp' => '081234567890',
            'school_code' => 'abcd2345',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('verification.notice'));

        $user = User::where('email', 'siti@example.test')->firstOrFail();

        $this->assertSame($school->id, $user->school_id);
        $this->assertSame('menunggu', $user->school_status);
        $this->assertSame('SMA Negeri 2', $user->sekolah);
    }

    public function test_kode_sekolah_tidak_valid_ditolak(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Siti Aisyah',
            'email' => 'siti@example.test',
            'kelas' => 'X IPA 1',
            'no_hp' => '081234567890',
            'school_code' => 'TIDAKADA',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('school_code');

        $this->assertDatabaseMissing('users', ['email' => 'siti@example.test']);
    }

    public function test_siswa_bisa_memasukkan_kode_setelah_login(): void
    {
        $school = School::factory()->create(['kode_unik' => 'EFGH6789']);
        $remaja = User::factory()->create([
            'school_status' => 'belum_terhubung',
            'school_id' => null,
            'sekolah' => null,
        ]);

        $this->actingAs($remaja)
            ->post(route('profil.school'), ['school_code' => 'efgh6789'])
            ->assertRedirect(route('dashboard.remaja'));

        $remaja->refresh();

        $this->assertSame($school->id, $remaja->school_id);
        $this->assertSame('menunggu', $remaja->school_status);
    }

    public function test_petugas_menyetujui_dan_menolak_siswa_sekolahnya(): void
    {
        $school = School::factory()->create();
        $petugas = User::factory()->petugas()->create(['school_id' => $school->id]);
        $siswa = User::factory()->create([
            'school_id' => $school->id,
            'school_status' => 'menunggu',
        ]);

        $this->actingAs($petugas)
            ->post(route('admin.siswa.approve', $siswa))
            ->assertRedirect();

        $this->assertSame('disetujui', $siswa->fresh()->school_status);
        $this->assertSame($petugas->id, $siswa->fresh()->school_verified_by);

        $this->actingAs($petugas)
            ->post(route('admin.siswa.reject', $siswa))
            ->assertRedirect();

        $this->assertSame('ditolak', $siswa->fresh()->school_status);
    }

    public function test_pengurus_yang_sudah_disetujui_bisa_memverifikasi_siswa_sekolahnya_seperti_petugas(): void
    {
        $school = School::factory()->create();
        $pengurus = User::factory()->create([
            'role' => 'pengurus',
            'pengurus_status' => 'disetujui',
            'school_id' => $school->id,
            'school_status' => 'disetujui',
            'email_verified_at' => now(),
        ]);
        $siswa = User::factory()->create([
            'school_id' => $school->id,
            'school_status' => 'menunggu',
        ]);

        $this->actingAs($pengurus)
            ->post(route('admin.siswa.approve', $siswa))
            ->assertRedirect();

        $this->assertSame('disetujui', $siswa->fresh()->school_status);
        $this->assertSame($pengurus->id, $siswa->fresh()->school_verified_by);
    }

    public function test_petugas_tidak_bisa_menyetujui_siswa_sekolah_lain(): void
    {
        $sekolahA = School::factory()->create();
        $sekolahB = School::factory()->create();
        $petugasA = User::factory()->petugas()->create(['school_id' => $sekolahA->id]);
        $siswaB = User::factory()->create([
            'school_id' => $sekolahB->id,
            'school_status' => 'menunggu',
        ]);

        $this->actingAs($petugasA)
            ->post(route('admin.siswa.approve', $siswaB))
            ->assertForbidden();
    }

    public function test_admin_dapat_melihat_siswa_dari_semua_sekolah(): void
    {
        $admin = User::factory()->admin()->create();
        $sekolahA = School::factory()->create(['nama' => 'SMA A']);
        $sekolahB = School::factory()->create(['nama' => 'SMA B']);
        User::factory()->create(['school_id' => $sekolahA->id, 'school_status' => 'disetujui']);
        User::factory()->create(['school_id' => $sekolahB->id, 'school_status' => 'disetujui']);

        $this->actingAs($admin)
            ->get(route('admin.siswa.index'))
            ->assertOk()
            ->assertSee('SMA A')
            ->assertSee('SMA B');
    }

    public function test_siswa_menunggu_verifikasi_tidak_bisa_membuka_jadwal(): void
    {
        $school = School::factory()->create();
        $siswa = User::factory()->create([
            'school_id' => $school->id,
            'school_status' => 'menunggu',
        ]);

        $this->actingAs($siswa)
            ->get(route('remaja.jadwal.index'))
            ->assertRedirect(route('dashboard.remaja'));
    }

    public function test_jadwal_dipisahkan_per_sekolah(): void
    {
        $sekolahA = School::factory()->create();
        $sekolahB = School::factory()->create();
        $petugasA = User::factory()->petugas()->create(['school_id' => $sekolahA->id]);

        JadwalTtd::create([
            'tanggal_jadwal' => today()->addDay(),
            'jam_jadwal' => '10:00',
            'keterangan' => 'Jadwal Sekolah A',
            'is_active' => true,
            'created_by' => $petugasA->id,
            'school_id' => $sekolahA->id,
        ]);

        JadwalTtd::create([
            'tanggal_jadwal' => today()->addDay(),
            'jam_jadwal' => '11:00',
            'keterangan' => 'Jadwal Sekolah B',
            'is_active' => true,
            'created_by' => $petugasA->id,
            'school_id' => $sekolahB->id,
        ]);

        $this->actingAs($petugasA)
            ->get(route('admin.jadwal.index'))
            ->assertOk()
            ->assertSee('Jadwal Sekolah A')
            ->assertDontSee('Jadwal Sekolah B');
    }
}

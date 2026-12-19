<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;

class DummyAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin.dummy@sahabatttd.test'],
            [
                'name' => 'Admin Dummy',
                'password' => 'AdminDummy123!',
                'email_verified_at' => now(),
            ]
        );
        $admin->forceFill(['role' => 'admin'])->save();

        $school = School::updateOrCreate(
            ['kode_unik' => 'DUMMYTTD'],
            [
                'nama' => 'SMA Dummy Sahabat TTD',
                'alamat' => 'Alamat Dummy',
                'is_active' => true,
                'created_by' => $admin->id,
            ]
        );

        $petugas = User::updateOrCreate(
            ['email' => 'petugas.dummy@sahabatttd.test'],
            [
                'name' => 'Petugas Dummy',
                'sekolah' => $school->nama,
                'school_id' => $school->id,
                'school_status' => 'disetujui',
                'school_verified_at' => now(),
                'password' => 'PetugasDummy123!',
                'email_verified_at' => now(),
            ]
        );
        $petugas->forceFill(['role' => 'petugas'])->save();

        $remaja = User::updateOrCreate(
            ['email' => 'remaja.dummy@sahabatttd.test'],
            [
                'name' => 'Remaja Dummy',
                'kelas' => 'XI Dummy',
                'sekolah' => $school->nama,
                'school_id' => $school->id,
                'school_status' => 'disetujui',
                'school_verified_at' => now(),
                'school_verified_by' => $petugas->id,
                'password' => 'RemajaDummy123!',
                'email_verified_at' => now(),
            ]
        );
        $remaja->forceFill(['role' => 'remaja'])->save();

        $this->command?->info('Akun dummy berhasil dibuat atau diperbarui.');
        $this->command?->line('Admin: admin.dummy@sahabatttd.test / AdminDummy123!');
        $this->command?->line('Petugas: petugas.dummy@sahabatttd.test / PetugasDummy123!');
        $this->command?->line('Remaja: remaja.dummy@sahabatttd.test / RemajaDummy123!');
        $this->command?->line('Kode sekolah: DUMMYTTD');
    }
}

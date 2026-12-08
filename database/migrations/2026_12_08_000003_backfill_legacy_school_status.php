<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Akun remaja yang sudah ada sebelum fitur sekolah diaktifkan tidak boleh
     * terkunci. Mereka tetap berstatus disetujui (global lama), lalu bisa
     * memasukkan kode sekolah dari petugas kapan saja.
     */
    public function up(): void
    {
        DB::table('users')
            ->where('role', 'remaja')
            ->whereNull('school_id')
            ->where('created_at', '<', now())
            ->update([
                'school_status' => 'disetujui',
                'school_verified_at' => now(),
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        // Tidak ada perubahan struktural yang perlu dibalik.
    }
};

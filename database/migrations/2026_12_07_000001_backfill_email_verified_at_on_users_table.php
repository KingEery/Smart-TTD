<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Akun yang sudah ada sebelum fitur verifikasi diaktifkan ditandai
     * terverifikasi agar tidak terkunci. Registrasi baru tetap wajib
     * memverifikasi email.
     */
    public function up(): void
    {
        DB::table('users')
            ->whereNull('email_verified_at')
            ->update(['email_verified_at' => now()]);
    }

    public function down(): void
    {
        // Sengaja tidak dibalik: tidak ada cara aman membedakan akun lama
        // dari akun baru yang memang belum terverifikasi.
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom profil peserta untuk monitoring petugas.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('kelas', 50)->nullable()->after('email');
            $table->string('sekolah')->nullable()->after('kelas');
            $table->string('no_hp', 20)->nullable()->after('sekolah');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['kelas', 'sekolah', 'no_hp']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('school_id')
                ->nullable()
                ->after('sekolah')
                ->constrained('schools')
                ->nullOnDelete();

            $table->string('school_status', 20)
                ->default('belum_terhubung')
                ->after('school_id');

            $table->timestamp('school_verified_at')
                ->nullable()
                ->after('school_status');

            $table->foreignId('school_verified_by')
                ->nullable()
                ->after('school_verified_at')
                ->constrained('users')
                ->nullOnDelete();

            $table->index(['role', 'school_id', 'school_status']);
        });

        // Backfill: satu sekolah untuk setiap nama sekolah lama yang berbeda.
        $namaSekolah = DB::table('users')
            ->whereNotNull('sekolah')
            ->where('sekolah', '!=', '')
            ->distinct()
            ->pluck('sekolah');

        foreach ($namaSekolah as $nama) {
            $kode = $this->kodeUnik();

            $schoolId = DB::table('schools')->insertGetId([
                'nama' => $nama,
                'alamat' => null,
                'kode_unik' => $kode,
                'is_active' => true,
                'created_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('users')
                ->where('sekolah', $nama)
                ->update([
                    'school_id' => $schoolId,
                    'school_status' => 'disetujui',
                    'school_verified_at' => now(),
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role', 'school_id', 'school_status']);
            $table->dropConstrainedForeignId('school_verified_by');
            $table->dropColumn('school_verified_at');
            $table->dropColumn('school_status');
            $table->dropConstrainedForeignId('school_id');
        });
    }

    private function kodeUnik(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $kode = '';

            for ($i = 0; $i < 8; $i++) {
                $kode .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
        } while (DB::table('schools')->where('kode_unik', $kode)->exists());

        return $kode;
    }
};

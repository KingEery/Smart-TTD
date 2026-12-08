<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_ttd', function (Blueprint $table) {
            $table->foreignId('school_id')
                ->nullable()
                ->after('created_by')
                ->constrained('schools')
                ->nullOnDelete();

            $table->index(['school_id', 'tanggal_jadwal']);
        });

        // Jadwal lama mengikuti sekolah pembuatnya. Jika pembuat tidak punya
        // sekolah (petugas global lama), jadwal tetap null dan dianggap global.
        DB::table('jadwal_ttd')
            ->select('id', 'created_by')
            ->orderBy('id')
            ->chunkById(200, function ($jadwals) {
                foreach ($jadwals as $jadwal) {
                    if (! $jadwal->created_by) {
                        continue;
                    }

                    $schoolId = DB::table('users')
                        ->where('id', $jadwal->created_by)
                        ->value('school_id');

                    if ($schoolId) {
                        DB::table('jadwal_ttd')
                            ->where('id', $jadwal->id)
                            ->update(['school_id' => $schoolId]);
                    }
                }
            });
    }

    public function down(): void
    {
        Schema::table('jadwal_ttd', function (Blueprint $table) {
            $table->dropIndex(['school_id', 'tanggal_jadwal']);
            $table->dropConstrainedForeignId('school_id');
        });
    }
};

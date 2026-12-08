<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_ttd', function (Blueprint $table) {
            $table->timestamp('reminder_sent_at')->nullable()->after('is_active');
            $table->index(['is_active', 'tanggal_jadwal'], 'jadwal_aktif_tanggal_index');
        });

        Schema::table('bukti_video', function (Blueprint $table) {
            $table->index(['user_id', 'created_at'], 'bukti_user_created_index');
            $table->index('status_verifikasi', 'bukti_status_index');
        });

        Schema::table('edukasi', function (Blueprint $table) {
            $table->index(['is_published', 'urutan'], 'edukasi_publish_urutan_index');
        });
    }

    public function down(): void
    {
        Schema::table('edukasi', function (Blueprint $table) {
            $table->dropIndex('edukasi_publish_urutan_index');
        });

        Schema::table('bukti_video', function (Blueprint $table) {
            $table->dropIndex('bukti_status_index');
            $table->dropIndex('bukti_user_created_index');
        });

        Schema::table('jadwal_ttd', function (Blueprint $table) {
            $table->dropIndex('jadwal_aktif_tanggal_index');
            $table->dropColumn('reminder_sent_at');
        });
    }
};

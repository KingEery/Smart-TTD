<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bukti_video', function (Blueprint $table) {
            $table->string('file_path')->nullable()->change();
            $table->text('link_drive')->nullable()->after('konsumsi_ttd_id');
        });
    }

    public function down(): void
    {
        Schema::table('bukti_video', function (Blueprint $table) {
            $table->dropColumn('link_drive');
            $table->string('file_path')->nullable(false)->change();
        });
    }
};

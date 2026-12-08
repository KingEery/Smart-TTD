
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukti_video', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('konsumsi_ttd_id')
                ->constrained('konsumsi_ttd')
                ->cascadeOnDelete();

            $table->string('file_path');

            $table->string('nama_file_asli')->nullable();

            $table->string('mime_type')->nullable();

            $table->unsignedBigInteger('ukuran_file')->nullable();

            $table->text('catatan')->nullable();

            $table->enum('status_verifikasi', [
                'menunggu_verifikasi',
                'terverifikasi',
                'perlu_unggahan_ulang'
            ])->default('menunggu_verifikasi');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukti_video');
    }
};

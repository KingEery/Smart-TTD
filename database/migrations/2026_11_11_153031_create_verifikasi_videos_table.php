
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verifikasi_video', function (Blueprint $table) {
            $table->id();

            $table->foreignId('bukti_video_id')
                ->unique()
                ->constrained('bukti_video')
                ->cascadeOnDelete();

            $table->foreignId('petugas_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('hasil', [
                'terverifikasi',
                'perlu_unggahan_ulang'
            ]);

            $table->text('catatan_verifikasi')->nullable();

            $table->timestamp('verified_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verifikasi_video');
    }
};

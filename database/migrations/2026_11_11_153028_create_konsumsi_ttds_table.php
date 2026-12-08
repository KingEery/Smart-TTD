
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsumsi_ttd', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('jadwal_ttd_id')
                ->constrained('jadwal_ttd')
                ->cascadeOnDelete();

            $table->date('tanggal_konsumsi');

            $table->enum('status_konsumsi', [
                'sudah',
                'belum',
                'tidak_diketahui'
            ])->default('tidak_diketahui');

            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->unique(
                ['user_id', 'jadwal_ttd_id'],
                'unik_konsumsi_pengguna_jadwal'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsumsi_ttd');
    }
};

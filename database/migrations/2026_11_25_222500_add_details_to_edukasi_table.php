<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('edukasi', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('judul');
            $table->string('kategori')->default('umum')->after('slug');
            $table->text('ringkasan')->nullable()->after('kategori');
            $table->string('icon')->nullable()->after('ringkasan');
            $table->integer('urutan')->default(0)->after('icon');
        });
    }

    public function down(): void
    {
        Schema::table('edukasi', function (Blueprint $table) {
            $table->dropColumn(['slug', 'kategori', 'ringkasan', 'icon', 'urutan']);
        });
    }
};

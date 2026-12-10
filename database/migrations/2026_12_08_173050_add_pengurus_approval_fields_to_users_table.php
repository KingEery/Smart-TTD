<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('pengurus_status', 20)->nullable()->after('role');
            $table->string('pengurus_school_address')->nullable()->after('sekolah');
            $table->timestamp('pengurus_approved_at')->nullable()->after('pengurus_status');
            $table->foreignId('pengurus_approved_by')->nullable()->after('pengurus_approved_at')->constrained('users')->nullOnDelete();
            $table->index(['role', 'pengurus_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role', 'pengurus_status']);
            $table->dropConstrainedForeignId('pengurus_approved_by');
            $table->dropColumn(['pengurus_status', 'pengurus_school_address', 'pengurus_approved_at']);
        });
    }
};

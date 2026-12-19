<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('users')
            ->where('role', 'pengurus')
            ->update(['role' => 'petugas']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Legacy account types cannot be distinguished after the role is unified.
    }
};

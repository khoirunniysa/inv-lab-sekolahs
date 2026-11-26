<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('role', 'peminjam')
            ->update(['role' => 'siswa']);
    }

    public function down(): void
    {
        // Normalized users cannot be distinguished from existing students.
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Default true: saat ini semua akun di tabel users adalah admin (tidak ada pendaftaran publik).
            // Ubah ke false untuk mencabut akses seseorang. Jika kelak ada pendaftaran publik, ganti default ini.
            $table->boolean('is_admin')->default(true)->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_admin');
        });
    }
};
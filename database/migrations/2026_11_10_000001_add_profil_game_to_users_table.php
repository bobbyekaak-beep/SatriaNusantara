<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambah kolom profil pemain & role pada tabel users.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('sekolah', 40)->default('')->after('email');
            $table->unsignedTinyInteger('kelas')->default(1)->after('sekolah');   // 1-6
            $table->unsignedTinyInteger('avatar')->default(1)->after('sekolah');
            $table->string('role', 10)->default('user')->after('avatar');   // admin | user
            $table->unsignedInteger('skor')->default(0)->after('role');
            $table->unsignedTinyInteger('level_terbuka')->default(1)->after('skor');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['sekolah', 'kelas', 'avatar', 'role', 'skor', 'level_terbuka']);
        });
    }
};

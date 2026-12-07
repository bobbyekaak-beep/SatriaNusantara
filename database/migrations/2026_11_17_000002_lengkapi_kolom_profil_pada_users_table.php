<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pengaman: migration add_profil_game_to_users_table juga pernah diubah setelah
     * dijalankan, jadi tabel `users` lama bisa kekurangan kolom profil. Hanya kolom
     * yang belum ada yang ditambahkan; data tidak disentuh.
     */
    public function up(): void
    {
        $kolom = [
            'sekolah'       => fn (Blueprint $t) => $t->string('sekolah', 40)->default(''),
            'kelas'         => fn (Blueprint $t) => $t->unsignedTinyInteger('kelas')->default(1),
            'avatar'        => fn (Blueprint $t) => $t->unsignedTinyInteger('avatar')->default(1),
            'role'          => fn (Blueprint $t) => $t->string('role', 10)->default('user'),
            'skor'          => fn (Blueprint $t) => $t->unsignedInteger('skor')->default(0),
            'level_terbuka' => fn (Blueprint $t) => $t->unsignedTinyInteger('level_terbuka')->default(1),
        ];

        foreach ($kolom as $nama => $buat) {
            if (! Schema::hasColumn('users', $nama)) {
                Schema::table('users', fn (Blueprint $table) => $buat($table));
            }
        }
    }

    public function down(): void
    {
        // Sengaja kosong: kolom ini dimiliki oleh migration add_profil_game_to_users_table.
    }
};

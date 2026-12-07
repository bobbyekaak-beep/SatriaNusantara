<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * PERBAIKAN error: Unknown column 'kelas' in 'order clause'.
     *
     * Kolom `kelas` ditambahkan ke migration create_soal_table SETELAH tabel `soal`
     * di MySQL terlanjur dibuat, sedangkan `php artisan migrate` tidak pernah
     * menjalankan ulang migration yang sudah tercatat. Migration ini menambahkan
     * kolomnya ke tabel lama. Aman dijalankan di instalasi baru (dilewati bila
     * kolom sudah ada) dan tidak menghapus data apa pun.
     */
    public function up(): void
    {
        if (! Schema::hasTable('soal') || Schema::hasColumn('soal', 'kelas')) {
            return;
        }

        Schema::table('soal', function (Blueprint $table) {
            $table->unsignedTinyInteger('kelas')->default(4)->after('id');   // 1-6 (kelas SD)
        });

        // Soal lama (sebelum ada kolom kelas) adalah soal bawaan SoalSeeder = kelas 6.
        DB::table('soal')->update(['kelas' => 6]);
    }

    public function down(): void
    {
        if (Schema::hasTable('soal') && Schema::hasColumn('soal', 'kelas')) {
            Schema::table('soal', function (Blueprint $table) {
                $table->dropColumn('kelas');
            });
        }
    }
};

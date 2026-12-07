<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel bank soal kuis budaya nusantara (dikelola admin lewat CRUD).
     */
    public function up(): void
    {
        Schema::create('soal', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('kelas')->default(4);   // 1-6 (kelas SD)
            $table->unsignedTinyInteger('level');      // 1-3 (Cakil Muda, Cakil Sakti, Cakil dan Pasukan)
            $table->unsignedTinyInteger('kategori');   // 0-4 (pakaian adat ... kuliner)
            $table->string('pertanyaan');
            $table->string('opsi_a', 100);
            $table->string('opsi_b', 100);
            $table->string('opsi_c', 100);
            $table->string('opsi_d', 100);
            $table->string('jawaban_benar', 1);        // huruf kunci: A, B, C, atau D
            $table->string('penjelasan', 300);
            $table->timestamps();

            $table->index(['level', 'kategori']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('soal');
    }
};

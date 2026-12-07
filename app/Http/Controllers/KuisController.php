<?php

namespace App\Http\Controllers;

use App\Models\Soal;
use Illuminate\Support\Facades\Auth;

class KuisController extends Controller
{
    /**
     * Contoh MVC yang saling terhubung:
     * Controller ini -> Model Soal (tabel "soal") -> View resources/views/kuis.blade.php
     */
    public function show($id)
    {
        $kategori = (int) $id - 1;
        abort_unless(array_key_exists($kategori, Soal::KATEGORI), 404);

        // READ: ambil satu soal acak untuk kategori babak ini dari database
        $soal = Soal::where('kategori', $kategori)
            ->where('kelas', Auth::user()->kelas)
            ->inRandomOrder()->first();
        abort_if(! $soal, 404, 'Belum ada soal untuk babak ini.');

        $opsi = collect([$soal->teks_benar, ...$soal->teks_pengecoh])->shuffle()->all();

        $petunjuk = 'Jawaban yang benar akan menguatkan '.Soal::PERLENGKAPAN[$kategori].'.';

        $level = Auth::user()->levelSelesai();
        $perlengkapan = [];
        foreach (Soal::PERLENGKAPAN as $nama) {
            $perlengkapan[] = ['nama' => $nama, 'level' => $level];
        }

        return view('kuis', compact('id', 'soal', 'opsi', 'petunjuk', 'perlengkapan'));
    }
}

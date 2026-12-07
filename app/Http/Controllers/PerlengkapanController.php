<?php

namespace App\Http\Controllers;

use App\Models\Soal;
use Illuminate\Support\Facades\Auth;

class PerlengkapanController extends Controller
{
    public function index()
    {
        // Tingkat perlengkapan = jumlah level yang sudah diselesaikan pemain (0-3), dari tabel riwayat_skor
        $level = Auth::user()->levelSelesai();

        $info = [
            ['slot' => 'caping', 'fungsi' => 'Serangan tepat sasaran'],
            ['slot' => 'kotang', 'fungsi' => 'Menahan serangan Cakil'],
            ['slot' => 'tinju', 'fungsi' => 'Kekuatan pukulan'],
            ['slot' => 'terompah', 'fungsi' => 'Menghindar'],
            ['slot' => 'terbang', 'fungsi' => 'Serangan spesial menukik'],
        ];

        $perlengkapan = [];
        foreach ($info as $i => $p) {
            $perlengkapan[] = $p + ['nama' => Soal::PERLENGKAPAN[$i], 'level' => $level];
        }

        return view('perlengkapan', compact('perlengkapan'));
    }
}

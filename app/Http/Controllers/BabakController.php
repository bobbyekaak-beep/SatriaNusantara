<?php

namespace App\Http\Controllers;

use App\Models\Soal;

class BabakController extends Controller
{
    public function index()
    {
        // Satu babak per kategori soal (data dari konstanta pada Model Soal)
        $babak = [];
        foreach (Soal::KATEGORI as $i => $kategori) {
            $babak[] = [
                'nomor' => $i + 1,
                'kategori' => $kategori,
                'perlengkapan' => Soal::PERLENGKAPAN[$i],
            ];
        }

        return view('babak', compact('babak'));
    }
}

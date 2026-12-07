<?php

namespace App\Http\Controllers;

class PanduanController extends Controller
{
    public function index()
    {
        $langkah = [
            'Pilih Main, lalu buka salah satu babak di peta.',
            'Jawab pertanyaan budaya nusantara sebelum waktu habis.',
            'Jawaban benar menguatkan perlengkapan Gatotkaca.',
            'Kumpulkan skor setinggi mungkin untuk naik di papan peringkat.',
        ];

        return view('panduan', compact('langkah'));
    }
}

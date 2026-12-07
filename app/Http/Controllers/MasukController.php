<?php

namespace App\Http\Controllers;

class MasukController extends Controller
{
    public function index()
    {
        $avatar = [
            ['nama' => 'Rafi', 'file' => 'avatar-1.png'],
            ['nama' => 'Dinda', 'file' => 'avatar-2.png'],
            ['nama' => 'Pemuda Jawa', 'file' => 'avatar-3.png'],
            ['nama' => 'Gadis Bali', 'file' => 'avatar-4.png'],
            ['nama' => 'Anak Papua', 'file' => 'avatar-5.png'],
            ['nama' => 'Gadis Minang', 'file' => 'avatar-6.png'],
            ['nama' => 'Pemuda Bugis', 'file' => 'avatar-7.png'],
            ['nama' => 'Gadis berhijab', 'file' => 'avatar-8.png'],
        ];

        return view('masuk', compact('avatar'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class BerandaController extends Controller
{
    public function index()
    {
        $pengguna = Auth::user();

        if ($pengguna) {
            $menu = [
                ['label' => 'Main', 'url' => '/main', 'ikon' => 'main'],
                ['label' => 'Panduan', 'url' => '/panduan', 'ikon' => 'panduan'],
                ['label' => 'Perlengkapan', 'url' => '/perlengkapan', 'ikon' => 'perlengkapan'],
                ['label' => 'Papan Peringkat', 'url' => '/peringkat', 'ikon' => 'peringkat'],
                ['label' => 'Pengaturan', 'url' => '/pengaturan', 'ikon' => 'pengaturan'],
            ];

            // Menu khusus admin (route-nya sendiri juga dilindungi middleware "admin")
            if ($pengguna->adalahAdmin()) {
                $menu[] = ['label' => 'Kelola Soal', 'url' => route('admin.soal.index'), 'ikon' => 'pengaturan'];
            }

            $menu[] = ['label' => 'Keluar', 'url' => route('keluar'), 'ikon' => 'akun', 'method' => 'post'];
        } else {
            // Tamu: boleh melihat panduan & peringkat. "Main" akan dialihkan ke login oleh middleware auth.
            $menu = [
                ['label' => 'Main', 'url' => '/main', 'ikon' => 'main'],
                ['label' => 'Panduan', 'url' => '/panduan', 'ikon' => 'panduan'],
                ['label' => 'Papan Peringkat', 'url' => '/peringkat', 'ikon' => 'peringkat'],
                ['label' => 'Masuk', 'url' => route('masuk'), 'ikon' => 'akun'],
                ['label' => 'Daftar', 'url' => route('daftar'), 'ikon' => 'akun'],
            ];
        }

        $tingkat = $pengguna ? $pengguna->namaTingkat() : null;

        return view('beranda', compact('menu', 'pengguna', 'tingkat'));
    }
}

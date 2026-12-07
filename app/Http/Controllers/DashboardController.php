<?php

namespace App\Http\Controllers;

use App\Models\RiwayatSkor;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * Dashboard pemain: halaman pertama setelah masuk / daftar.
 * Pemain melihat ringkasan dirinya dulu, lalu memilih sendiri mau main atau menu lain.
 */
class DashboardController extends Controller
{
    public function index()
    {
        $pengguna = Auth::user();

        $peringkat = $pengguna->adalahAdmin()
            ? null
            : User::where('role', 'user')->where('skor', '>', $pengguna->skor)->count() + 1;

        return view('dashboard', [
            'pengguna' => $pengguna,
            'tingkat' => $pengguna->namaTingkat(),
            'peringkat' => $peringkat,
            'jumlahMain' => RiwayatSkor::where('user_id', $pengguna->id)->count(),
            'levelTerbuka' => $pengguna->adalahAdmin() ? 3 : max(1, (int) $pengguna->level_terbuka),
        ]);
    }
}

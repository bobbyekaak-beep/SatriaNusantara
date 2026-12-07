<?php

namespace App\Http\Controllers;

use App\Models\Soal;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PermainanController extends Controller
{
    public function index()
    {
        // Soal sesuai kelas pemain (admin boleh mencoba kelas lain lewat /main?kelas=1..6).
        // null bila soal kelas itu belum lengkap -> game memakai soal bawaan di duel.js
        $pengguna = Auth::user();
        $kelas = (int) $pengguna->kelas;
        $kelasUji = (int) request('kelas');
        if ($pengguna->adalahAdmin() && $kelasUji >= 1 && $kelasUji <= 6) {
            $kelas = $kelasUji;
        }
        $soal = Soal::untukGame($kelas);

        // Pemain lain untuk papan peringkat di layar hasil
        $peringkat = User::query()
            ->where('role', 'user')
            ->where('id', '!=', Auth::id())
            ->orderByDesc('skor')
            ->limit(10)
            ->get(['name', 'skor', 'avatar'])
            ->map(fn ($u) => [$u->name, (int) $u->skor, (int) $u->avatar])
            ->values()
            ->all();

        return view('permainan', compact('soal', 'peringkat'));
    }
}

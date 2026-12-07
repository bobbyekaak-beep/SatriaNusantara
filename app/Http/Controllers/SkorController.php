<?php

namespace App\Http\Controllers;

use App\Models\RiwayatSkor;
use App\Support\Pesan;
use Illuminate\Http\Request;

class SkorController extends Controller
{
    /**
     * Dipanggil game (fetch POST) saat satu level selesai.
     * CREATE riwayat + UPDATE skor total & level terbuka milik pemain yang login.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'level' => ['required', 'integer', 'between:1,3'],
            'benar' => ['required', 'integer', 'between:0,10'],
            'skor' => ['required', 'integer', 'between:0,1500'],
            'naik' => ['required', 'boolean'],
        ], Pesan::pesan(), Pesan::atribut());

        $user = $request->user();

        // Admin: semua level & item terbuka, tetapi progres permainannya tidak disimpan
        // (tidak ada riwayat, skor, maupun level_terbuka yang berubah).
        if ($user->adalahAdmin()) {
            return response()->json([
                'skor' => (int) $user->skor,
                'level_terbuka' => 3,
                'disimpan' => false,
            ]);
        }

        RiwayatSkor::create([
            'user_id' => $user->id,
            'level' => $data['level'],
            'benar' => $data['benar'],
            'skor' => $data['skor'],
            'naik' => $data['naik'],
        ]);

        // Sama seperti aturan di game: skor hanya bertambah bila pemain naik level
        if ($data['naik']) {
            $user->skor += $data['skor'];
            $user->level_terbuka = max($user->level_terbuka, min(3, $data['level'] + 1));
            $user->save();
        }

        return response()->json([
            'skor' => $user->skor,
            'level_terbuka' => $user->level_terbuka,
            'disimpan' => true,
        ]);
    }
}

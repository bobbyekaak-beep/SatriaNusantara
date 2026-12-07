<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PeringkatController extends Controller
{
    public function index()
    {
        // READ: 20 pemain dengan skor tertinggi (admin tidak ikut peringkat)
        $peringkat = User::query()
            ->where('role', 'user')
            ->orderByDesc('skor')
            ->orderBy('name')
            ->limit(20)
            ->get()
            ->map(fn ($u) => [
                'nama' => $u->name,
                'skor' => $u->skor,
                'avatar' => 'avatar-'.$u->avatar.'.png',
                'saya' => Auth::id() === $u->id,
            ])
            ->all();

        return view('peringkat', compact('peringkat'));
    }
}

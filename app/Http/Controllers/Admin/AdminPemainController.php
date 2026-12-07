<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminPemainController extends Controller
{
    // READ: daftar pemain beserta jumlah riwayat mainnya
    public function index()
    {
        $daftarPemain = User::query()
            ->withCount('riwayat')
            ->orderBy('role')       // 'admin' lebih dulu dari 'user'
            ->orderByDesc('skor')
            ->paginate(10);

        return view('admin.pemain.index', compact('daftarPemain'));
    }

    // DELETE: hapus akun pemain yang melanggar (admin tidak bisa dihapus)
    public function destroy(User $user)
    {
        abort_if($user->adalahAdmin(), 403, 'Akun admin tidak bisa dihapus.');

        $user->riwayat()->delete();
        $user->delete();

        return redirect()->route('admin.pemain.index')->with('sukses', 'Akun pemain berhasil dihapus.');
    }
}

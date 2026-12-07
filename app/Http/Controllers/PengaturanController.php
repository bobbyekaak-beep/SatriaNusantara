<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = [
            ['label' => 'Musik latar', 'ket' => 'Lagu pengiring di beranda dan permainan', 'aktif' => true],
            ['label' => 'Efek suara', 'ket' => 'Bunyi petir serta jawaban benar dan salah', 'aktif' => true],
            ['label' => 'Getaran', 'ket' => 'Getar di HP saat menjawab', 'aktif' => false],
        ];

        return view('pengaturan', [
            'pengaturan' => $pengaturan,
            'avatar' => User::daftarAvatar(),
            'daftarSekolah' => User::daftarSekolah(),
            'pengguna' => Auth::user(),
        ]);
    }

    /** UPDATE: ubah profil pemain yang sedang login. */
    public function updateProfil(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:25'],
            'sekolah' => ['required', 'string', 'max:40'],
            'kelas' => ['bail', 'required', 'regex:/^[1-6]$/'],
            'avatar' => ['required', 'integer', 'between:1,8'],
        ], Pesan::pesan(), Pesan::atribut());

        $data['kelas'] = (int) $data['kelas'];
        $request->user()->update($data);

        return back()->with('sukses', 'Profil berhasil diperbarui.');
    }

    /** DELETE: hapus akun sendiri (wajib konfirmasi password). */
    public function hapusAkun(Request $request)
    {
        $user = $request->user();

        if ($user->adalahAdmin()) {
            return back()->with('galat', 'Akun admin tidak bisa dihapus dari halaman ini.');
        }

        $request->validateWithBag('hapusAkun', [
            'password' => ['required', 'current_password'],
        ], Pesan::pesan(), Pesan::atribut());

        Auth::logout();
        $user->riwayat()->delete();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('sukses', 'Akun kamu sudah dihapus.');
    }
}

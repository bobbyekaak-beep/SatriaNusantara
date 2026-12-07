<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function formMasuk()
    {
        return view('masuk');
    }

    public function masuk(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], Pesan::pesan(), Pesan::atribut());

        // Satu pintu masuk untuk admin dan siswa: role dibaca dari tabel users
        if (! Auth::attempt($data, $request->boolean('ingat'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route('beranda')
            ->with('sukses', 'Selamat datang kembali, '.$request->user()->name.'!');
    }

    public function formDaftar()
    {
        return view('daftar', [
            'avatar' => User::daftarAvatar(),
            'daftarSekolah' => User::daftarSekolah(),
        ]);
    }

    public function daftar(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:25'],
            'sekolah' => ['required', 'string', 'max:40'],
            // Kelas hanya boleh angka 1-6 (bukan huruf / kata seperti "enam")
            'kelas' => ['bail', 'required', 'regex:/^[1-6]$/'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
            'avatar' => ['required', 'integer', 'between:1,8'],
        ], Pesan::pesan(), Pesan::atribut());

        // CREATE: simpan akun baru (password di-hash otomatis oleh cast 'hashed' pada model User)
        $user = User::create([
            'name' => $data['name'],
            'sekolah' => $data['sekolah'],
            'kelas' => (int) $data['kelas'],
            'email' => $data['email'],
            'password' => $data['password'],
            'avatar' => $data['avatar'],
            'role' => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('beranda')->with('sukses', 'Akun berhasil dibuat. Selamat bermain, '.$user->name.'!');
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('masuk')->with('sukses', 'Kamu sudah keluar.');
    }
}

@extends('layouts.papan')
@section('title', 'Pengaturan')
@section('judul', 'Pengaturan')
@section('isi')
    <h2 class="papan-sub">Profil pemain</h2>
    <form method="POST" action="{{ route('profil.update') }}" novalidate>
        @csrf
        @method('PUT')
        @include('komponen.galat-form')

        <label class="papan-sub papan-sub-kecil" for="name">Nama lengkap</label>
        <input id="name" name="name" type="text" class="isian" value="{{ old('name', $pengguna->name) }}" autocomplete="off">

        <div class="grid-dua">
            <div>
                <label class="papan-sub papan-sub-kecil" for="sekolah">Asal sekolah</label>
                <input id="sekolah" name="sekolah" type="text" class="isian" value="{{ old('sekolah', $pengguna->sekolah) }}" maxlength="40" list="daftar-sekolah" autocomplete="off">
                <datalist id="daftar-sekolah">
                    @foreach ($daftarSekolah as $namaSekolah)
                        <option value="{{ $namaSekolah }}"></option>
                    @endforeach
                </datalist>
            </div>
            <div>
                <label class="papan-sub papan-sub-kecil" for="kelas">Kelas</label>
                @include('komponen.isian-kelas', ['nilai' => $pengguna->kelas, 'galatInline' => false])
            </div>
        </div>

        <h3 class="papan-sub papan-sub-kecil">Avatar</h3>
        @include('komponen.pilih-avatar', ['avatar' => $avatar, 'terpilih' => old('avatar', $pengguna->avatar)])

        <button type="submit" class="tombol-emas tombol-penuh">Simpan perubahan</button>
    </form>

    <h2 class="papan-sub">Suara dan getaran</h2>
    @foreach ($pengaturan as $p)
        <label class="baris baris-saklar">
            <span class="baris-teks">
                <strong>{{ $p['label'] }}</strong>
                <small>{{ $p['ket'] }}</small>
            </span>
            <input class="saklar" type="checkbox" role="switch" @checked($p['aktif'])>
        </label>
    @endforeach

    @unless ($pengguna->adalahAdmin())
        <h2 class="papan-sub">Hapus akun</h2>
        <form method="POST" action="{{ route('akun.hapus') }}" novalidate
              onsubmit="return confirm('Yakin ingin menghapus akunmu? Tindakan ini tidak dapat dibatalkan.');">
            @csrf
            @method('DELETE')
            @include('komponen.galat-form', ['bag' => 'hapusAkun'])
            <p class="teks-bantu">Masukkan password untuk menghapus akunmu secara permanen.</p>
            <input type="password" name="password" class="isian" placeholder="Password" autocomplete="current-password">
            <button type="submit" class="tombol-emas tombol-bahaya tombol-penuh">Hapus akun saya</button>
        </form>
    @endunless
@endsection

@extends('layouts.papan')
@section('title', 'Siswa Baru')
@section('judul', 'Siapa Namamu, Satria?')
@section('lebar', 'auth-halaman')
@section('isi')
    @include('komponen.tab-auth', ['aktif' => 'daftar'])

    <form method="POST" action="{{ route('daftar.proses') }}" novalidate data-validasi>
        @csrf
        <div class="auth-grid">
            <div class="auth-kolom">
                <h2 class="langkah">Data siswa</h2>

                <label class="papan-sub papan-sub-kecil" for="name">Nama lengkap</label>
                <input id="name" name="name" type="text" class="isian @error('name') isian-galat @enderror" value="{{ old('name') }}" maxlength="25" autocomplete="off" autofocus data-aturan="wajib" data-nama="Nama lengkap">
                @include('komponen.galat-field', ['nama' => 'name'])

                <div class="grid-dua">
                    <div>
                        <label class="papan-sub papan-sub-kecil" for="sekolah">Asal sekolah</label>
                        <input id="sekolah" name="sekolah" type="text" class="isian @error('sekolah') isian-galat @enderror" value="{{ old('sekolah') }}" maxlength="40"
                               list="daftar-sekolah" placeholder="Ketik atau pilih sekolah" autocomplete="off" data-aturan="wajib" data-nama="Asal sekolah">
                        <datalist id="daftar-sekolah">
                            @foreach ($daftarSekolah as $namaSekolah)
                                <option value="{{ $namaSekolah }}"></option>
                            @endforeach
                        </datalist>
                        @include('komponen.galat-field', ['nama' => 'sekolah'])
                    </div>
                    <div>
                        <label class="papan-sub papan-sub-kecil" for="kelas">Kelas</label>
                        @include('komponen.isian-kelas')
                    </div>
                </div>

                <span class="papan-sub papan-sub-kecil">Pilih avatar</span>
                @include('komponen.pilih-avatar', ['avatar' => $avatar, 'terpilih' => old('avatar', 1)])
                @include('komponen.galat-field', ['nama' => 'avatar'])
            </div>

            <div class="auth-kolom">
                <h2 class="langkah">Akun</h2>

                <label class="papan-sub papan-sub-kecil" for="email">Email</label>
                <input id="email" name="email" type="email" class="isian @error('email') isian-galat @enderror" value="{{ old('email') }}" autocomplete="email" data-aturan="wajib email" data-nama="Email">
                @include('komponen.galat-field', ['nama' => 'email'])

                <div class="grid-dua">
                    <div>
                        <label class="papan-sub papan-sub-kecil" for="password">Password</label>
                        <input id="password" name="password" type="password" class="isian @error('password') isian-galat @enderror" placeholder="Min. 8 karakter" autocomplete="new-password" data-aturan="wajib min" data-min="8" data-nama="Password">
                    </div>
                    <div>
                        <label class="papan-sub papan-sub-kecil" for="password_confirmation">Ulangi password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="isian" autocomplete="new-password" data-aturan="sama" data-sama="password">
                    </div>
                </div>
                @include('komponen.galat-field', ['nama' => 'password'])

                <button type="submit" class="tombol-emas tombol-penuh">Daftar dan Masuk</button>

                <p class="teks-bantu">Sudah punya akun? <a href="{{ route('masuk') }}">Masuk di sini</a></p>
            </div>
        </div>
    </form>
    <script src="{{ asset('js/validasi-langsung.js') }}"></script>
@endsection

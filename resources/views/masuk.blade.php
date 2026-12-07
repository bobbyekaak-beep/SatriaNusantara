@extends('layouts.papan')
@section('title', 'Masuk')
@section('judul', 'Masuk, Satria!')
@section('lebar', 'auth-halaman auth-admin')
@section('isi')
    @include('komponen.tab-auth', ['aktif' => 'masuk'])

    <form method="POST" action="{{ route('masuk.proses') }}" novalidate data-validasi>
        @csrf
        <h2 class="langkah">Akun</h2>

        <div class="grid-dua">
            <div>
                <label class="papan-sub papan-sub-kecil" for="email">Email</label>
                <input id="email" name="email" type="email" class="isian @error('email') isian-galat @enderror" value="{{ old('email') }}"
                       placeholder="contoh@email.com" autocomplete="email" autofocus data-aturan="wajib email" data-nama="Email">
                @include('komponen.galat-field', ['nama' => 'email'])
            </div>
            <div>
                <label class="papan-sub papan-sub-kecil" for="password">Password</label>
                <input id="password" name="password" type="password" class="isian @error('password') isian-galat @enderror"
                       autocomplete="current-password" data-aturan="wajib" data-nama="Password">
                @include('komponen.galat-field', ['nama' => 'password'])
            </div>
        </div>

        <label class="ingat"><input type="checkbox" name="ingat" value="1"><span class="ingat-kotak" aria-hidden="true"></span> Ingat saya</label>

        <button type="submit" class="tombol-emas tombol-penuh">Masuk</button>
    </form>

    <p class="teks-bantu">Belum punya akun? <a href="{{ route('daftar') }}">Daftar sebagai siswa baru</a></p>

    <script src="{{ asset('js/validasi-langsung.js') }}"></script>
@endsection

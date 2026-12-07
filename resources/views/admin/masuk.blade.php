@extends('layouts.papan')
@section('title', 'Masuk Admin')
@section('judul', 'Masuk Admin')
@section('lebar', 'auth-halaman auth-admin')
@section('isi')
    <form method="POST" action="{{ route('admin.masuk.proses') }}" novalidate>
        @csrf
        <h2 class="langkah">Akun</h2>

        <div class="grid-dua">
            <div>
                <label class="papan-sub papan-sub-kecil" for="email">Email</label>
                <input id="email" name="email" type="email" class="isian @error('email') isian-galat @enderror" value="{{ old('email') }}" placeholder="admin@email.com" autocomplete="email" autofocus>
                @include('komponen.galat-field', ['nama' => 'email'])
            </div>
            <div>
                <label class="papan-sub papan-sub-kecil" for="password">Password</label>
                <input id="password" name="password" type="password" class="isian @error('password') isian-galat @enderror" autocomplete="current-password">
                @include('komponen.galat-field', ['nama' => 'password'])
            </div>
        </div>

        <label class="ingat"><input type="checkbox" name="ingat" value="1"><span class="ingat-kotak" aria-hidden="true"></span> Ingat saya</label>

        <button type="submit" class="tombol-emas tombol-penuh">Masuk</button>
    </form>

    <p class="teks-bantu teks-admin">Bukan admin? <a href="{{ route('masuk') }}">Masuk sebagai siswa</a></p>
@endsection

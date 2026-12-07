@extends('layouts.papan')
@section('title', 'Dashboard')
@section('judul', 'Dashboard Satria')
@section('lebar', 'lebar')
@section('isi')
    <div class="dash-profil">
        <img class="dash-avatar" src="{{ asset('img/avatar/avatar-' . $pengguna->avatar . '.png') }}" alt="Avatar {{ $pengguna->name }}">
        <div class="dash-identitas">
            <h2 class="dash-nama">Halo, {{ $pengguna->name }}!</h2>
            <p class="dash-sekolah">{{ $pengguna->sekolah }} &middot; Kelas {{ $pengguna->kelas }}</p>
            <span class="lencana">{{ $tingkat }}@if ($pengguna->adalahAdmin()) &middot; Admin @endif</span>
        </div>
    </div>

    <div class="dash-statistik">
        <div class="dash-stat">
            <span class="dash-angka">{{ number_format($pengguna->skor, 0, ',', '.') }}</span>
            <span class="dash-label">Total skor</span>
        </div>
        <div class="dash-stat">
            <span class="dash-angka">{{ $levelTerbuka }}<small>/3</small></span>
            <span class="dash-label">Level terbuka</span>
        </div>
        <div class="dash-stat">
            <span class="dash-angka">{{ $peringkat ? '#'.$peringkat : '-' }}</span>
            <span class="dash-label">Peringkat</span>
        </div>
        <div class="dash-stat">
            <span class="dash-angka">{{ $jumlahMain }}</span>
            <span class="dash-label">Permainan dimainkan</span>
        </div>
    </div>

    <a href="{{ route('main') }}" class="tombol-emas tombol-penuh dash-main">Mulai Bermain</a>

    <h2 class="papan-sub">Menu lainnya</h2>
    <div class="dash-menu">
        <a href="{{ route('panduan') }}" class="dash-menu-item"><img src="{{ asset('img/ikon/panduan.png') }}" alt=""><span>Panduan</span></a>
        <a href="{{ route('perlengkapan') }}" class="dash-menu-item"><img src="{{ asset('img/ikon/perlengkapan.png') }}" alt=""><span>Perlengkapan</span></a>
        <a href="{{ route('peringkat') }}" class="dash-menu-item"><img src="{{ asset('img/ikon/peringkat.png') }}" alt=""><span>Papan Peringkat</span></a>
        <a href="{{ route('pengaturan') }}" class="dash-menu-item"><img src="{{ asset('img/ikon/pengaturan.png') }}" alt=""><span>Pengaturan</span></a>
        @if ($pengguna->adalahAdmin())
            <a href="{{ route('admin.soal.index') }}" class="dash-menu-item"><img src="{{ asset('img/ikon/pengaturan.png') }}" alt=""><span>Kelola Soal</span></a>
        @endif
        <form method="POST" action="{{ route('keluar') }}" class="dash-menu-form">
            @csrf
            <button type="submit" class="dash-menu-item"><img src="{{ asset('img/ikon/akun.png') }}" alt=""><span>Keluar</span></button>
        </form>
    </div>

    @include('komponen.sinkron-game')
@endsection

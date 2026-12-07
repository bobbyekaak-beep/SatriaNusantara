@extends('layouts.app')
@section('title', 'Beranda')
@section('main-class', 'beranda')
@section('content')
<div class="panggung" id="panggung">
    <canvas class="efek-petir" id="efek-petir" aria-hidden="true"></canvas>
    <img class="beranda-logo" src="{{ asset('img/logo.png') }}" alt="Gatotkaca - Pahlawan Nusantara">

    <div class="beranda-kontrol">
        <button type="button" class="kontrol" data-kontrol="suara" aria-label="Suara" aria-pressed="true"><img src="{{ asset('img/kontrol/suara.png') }}" alt=""></button>
        <button type="button" class="kontrol" data-kontrol="musik" aria-label="Musik" aria-pressed="true"><img src="{{ asset('img/kontrol/musik.png') }}" alt=""></button>
        <button type="button" class="kontrol" aria-label="Bahasa"><img src="{{ asset('img/kontrol/bahasa.png') }}" alt=""></button>
    </div>

    <blockquote class="beranda-kutipan">
        <p class="kutipan-teks">“Kekuatan sejati<br>lahir dari hati yang bersih.”</p>
        <footer class="kutipan-penulis">– Gatotkaca –</footer>
    </blockquote>
</div>

<div class="beranda-sisi">
    @if ($pengguna)
        <header class="profil" id="profil">
            <img class="profil-avatar" id="profil-avatar" src="{{ asset('img/avatar/avatar-' . $pengguna->avatar . '.png') }}" alt="Avatar {{ $pengguna->name }}">
            <div class="profil-teks">
                <h1 class="profil-nama">Halo, <span id="profil-nama">{{ $pengguna->name }}</span>! <img src="{{ asset('img/ikon/mahkota.png') }}" alt=""></h1>
                <small class="profil-tingkat" id="profil-tingkat">{{ $tingkat }}@if ($pengguna->adalahAdmin()) · Admin @endif</small>
            </div>
        </header>
    @endif

    <nav class="menu" aria-label="Menu utama">
        @foreach ($menu as $m)
            @if (($m['method'] ?? 'get') === 'post')
                <form method="POST" action="{{ $m['url'] }}" class="menu-form">
                    @csrf
                    <button type="submit" class="menu-tombol">
                        <span class="menu-ikon"><img src="{{ asset('img/ikon/' . $m['ikon'] . '.png') }}" alt=""></span>
                        <span class="menu-label">{{ $m['label'] }}</span>
                        <img class="menu-panah" src="{{ asset('img/ikon/panah.png') }}" alt="">
                    </button>
                </form>
            @else
                <a href="{{ $m['url'] }}" class="menu-tombol {{ $loop->first ? 'utama' : '' }}">
                    <span class="menu-ikon"><img src="{{ asset('img/ikon/' . $m['ikon'] . '.png') }}" alt=""></span>
                    <span class="menu-label">{{ $m['label'] }}</span>
                    <img class="menu-panah" src="{{ asset('img/ikon/panah.png') }}" alt="">
                </a>
            @endif
        @endforeach
    </nav>
</div>

@include('komponen.sinkron-game')
<script src="{{ asset('js/petir.js') }}"></script>
<script src="{{ asset('js/kontrol.js') }}"></script>
@endsection

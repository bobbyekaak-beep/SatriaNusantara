@extends('layouts.app')
@section('body-class', 'latar-papan')
@section('main-class', 'halaman')
@section('content')
<div class="papan-bungkus @yield('lebar')">
    <header class="papan-kepala">
        <a href="/" class="papan-kembali"><span aria-hidden="true">‹</span> Kembali</a>
    </header>
    <section class="papan">
        <h1 class="papan-judul">@yield('judul')</h1>
        <div class="papan-isi">
            @yield('isi')
        </div>
    </section>
</div>
@endsection

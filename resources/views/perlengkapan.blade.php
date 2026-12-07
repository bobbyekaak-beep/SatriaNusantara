@extends('layouts.papan')
@section('title', 'Perlengkapan')
@section('judul', 'Perlengkapan Gatotkaca')
@section('lebar', 'perlengkapan-halaman')
@section('isi')
    <div class="perlengkapan-daftar">
        @foreach($perlengkapan as $p)
            <div class="kotak kotak-baris {{ $p['level'] === 0 ? 'kotak-belum' : '' }}">
                <div class="kotak-teks">
                    <strong class="kotak-nama">{{ $p['nama'] }}</strong>
                    <small class="kotak-ket">{{ $p['fungsi'] }}</small>
                </div>
                <div class="kotak-ikon-baris">
                    @foreach([0, 1, 2, 3] as $tingkat)
                        <img class="kotak-ikon {{ $tingkat === $p['level'] ? 'ikon-aktif' : ($tingkat > $p['level'] ? 'ikon-terkunci' : '') }}"
                             src="{{ asset('img/perlengkapan/' . $p['slot'] . '-' . ($tingkat === 0 ? 'batu' : $tingkat) . '.png') }}"
                             alt="{{ $p['nama'] }}, tingkat {{ $tingkat }}">
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endsection

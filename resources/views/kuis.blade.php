@extends('layouts.app')
@section('title', 'Kuis Babak ' . $id)
@section('content')
@include('komponen.tombol-keluar')
<div class="row">
    <div class="col-md-8 mb-3">
        <div class="kartu-game mb-3">
            <small>Babak {{ $id }} dari 5 - {{ $soal->nama_kategori }}</small>
            <h3>{{ $soal->pertanyaan_bersih }}</h3>
        </div>
        <div class="row">
            @foreach ($opsi as $i => $teks)
                @include('komponen.pilihan-jawaban', ['huruf' => chr(65 + $i), 'teks' => $teks])
            @endforeach
        </div>
        <div class="kartu-game mt-2">{{ $petunjuk }}</div>
    </div>
    <div class="col-md-4">
        <div class="gambar-karakter mb-3">Gatotkaca</div>
        <div class="row g-1">
            @foreach ($perlengkapan as $p)
                <div class="col mb-2">
                    <div class="slot">
                        <strong>{{ $p['nama'] }}</strong>
                        <div class="bintang">{{ str_repeat('★', $p['level']) }}{{ str_repeat('☆', 3 - $p['level']) }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

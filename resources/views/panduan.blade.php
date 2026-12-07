@extends('layouts.papan')
@section('title', 'Panduan')
@section('judul', 'Cara Bermain')
@section('isi')
    @foreach($langkah as $l)
        <div class="baris">
            <span class="nomor">{{ $loop->iteration }}</span>
            <span class="baris-teks">{{ $l }}</span>
        </div>
    @endforeach
@endsection

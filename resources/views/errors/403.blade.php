@extends('layouts.papan')
@section('title', 'Akses ditolak')
@section('judul', 'Akses Ditolak')
@section('isi')
    <p class="kosong">{{ $exception->getMessage() ?: 'Kamu tidak punya izin untuk membuka halaman ini.' }}</p>
    <a href="/" class="tombol-emas">Kembali ke beranda</a>
@endsection

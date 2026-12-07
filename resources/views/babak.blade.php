@extends('layouts.app')
@section('title', 'Peta Babak')
@section('content')
@include('komponen.tombol-keluar')
<div class="kartu-game mb-3"><h2 class="mb-0">Peta Babak Budaya</h2></div>
<div class="row">
    @forelse($babak as $b)
        @include('komponen.kartu-babak', ['nomor' => $b['nomor'], 'kategori' => $b['kategori'], 'perlengkapan' => $b['perlengkapan']])
    @empty
        <p>Belum ada babak.</p>
    @endforelse
</div>
@endsection

@extends('layouts.papan')
@section('title', 'Papan Peringkat')
@section('judul', 'Papan Peringkat')
@section('isi')
    @forelse($peringkat as $i => $p)
        <div class="baris peringkat-{{ $i < 3 ? $i + 1 : 'lain' }} {{ !empty($p['saya']) ? 'saya' : '' }}">
            <span class="nomor">{{ $i + 1 }}</span>
            <img class="baris-avatar" src="{{ asset('img/avatar/' . $p['avatar']) }}" alt="">
            <span class="baris-nama">{{ $p['nama'] }}@if(!empty($p['saya'])) <small class="lencana">Kamu</small>@endif</span>
            <span class="skor">{{ number_format($p['skor']) }}</span>
        </div>
    @empty
        <p class="kosong">Belum ada pemain. Jadilah yang pertama!</p>
    @endforelse
@endsection

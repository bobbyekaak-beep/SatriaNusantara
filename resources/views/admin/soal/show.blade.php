@extends('layouts.papan')
@section('title', 'Detail Soal')
@section('judul', 'Detail Soal')
@section('lebar', 'detail-soal')
@section('isi')
    @php
        $namaLevel = [1 => 'Cakil Muda', 2 => 'Cakil Sakti', 3 => 'Cakil dan Pasukan'];
    @endphp

    <div class="detail-meta">
        <span class="chip">Kelas {{ $soal->kelas }}</span>
        <span class="chip">Level {{ $soal->level }} - {{ $namaLevel[$soal->level] ?? '' }}</span>
        <span class="chip">{{ $soal->nama_kategori }}</span>
    </div>

    <p class="detail-tanya">{{ $soal->pertanyaan_bersih }}</p>

    <ul class="detail-opsi">
        @foreach (['A', 'B', 'C', 'D'] as $huruf)
            <li class="{{ $soal->jawaban_benar === $huruf ? 'benar' : '' }}">
                <span class="huruf-opsi">{{ $huruf }}.</span>
                <span class="teks">{{ $soal->{'opsi_'.strtolower($huruf)} }}@if ($soal->jawaban_benar === $huruf) (jawaban benar)@endif</span>
            </li>
        @endforeach
    </ul>

    @if ($soal->penjelasan)
        <div class="detail-penjelasan">
            <strong>Penjelasan</strong>
            {{ $soal->penjelasan }}
        </div>
    @endif

    <div class="detail-aksi">
        <a href="{{ route('admin.soal.index') }}" class="tombol-kecil">‹ Daftar soal</a>
        <a href="{{ route('admin.soal.edit', $soal) }}" class="tombol-kecil tombol-kecil-emas">Ubah</a>
        <form method="POST" action="{{ route('admin.soal.destroy', $soal) }}" class="form-inline"
              onsubmit="return confirm('Hapus soal ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="tombol-kecil tombol-kecil-bahaya">Hapus</button>
        </form>
    </div>
@endsection

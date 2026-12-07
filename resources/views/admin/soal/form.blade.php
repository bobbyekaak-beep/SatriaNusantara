@extends('layouts.papan')
@section('title', $soal->exists ? 'Ubah Soal' : 'Tambah Soal')
@section('judul', $soal->exists ? 'Ubah Soal' : 'Tambah Soal')
@section('lebar', 'form-soal')
@section('isi')
    @php
        $kelasDipilih = (int) old('kelas', $soal->kelas);
        $levelDipilih = (int) old('level', $soal->level);
        $kategoriDipilih = (int) old('kategori', $soal->kategori);
        $namaLevel = [1 => 'Level 1 - Cakil Muda', 2 => 'Level 2 - Cakil Sakti', 3 => 'Level 3 - Cakil dan Pasukan'];
        $kunciDipilih = old('jawaban_benar', $soal->jawaban_benar);
        $daftarJawaban = [
            ['nama' => 'opsi_a', 'label' => 'Pilihan jawaban A'],
            ['nama' => 'opsi_b', 'label' => 'Pilihan jawaban B'],
            ['nama' => 'opsi_c', 'label' => 'Pilihan jawaban C'],
            ['nama' => 'opsi_d', 'label' => 'Pilihan jawaban D'],
        ];
    @endphp

    <form method="POST" action="{{ $soal->exists ? route('admin.soal.update', $soal) : route('admin.soal.store') }}" novalidate>
        @csrf
        @if ($soal->exists)
            @method('PUT')
        @endif

        <div class="grid-tiga">
            <div>
                <label class="papan-sub papan-sub-kecil" for="kelas">Kelas</label>
                <select id="kelas" name="kelas" class="isian @error('kelas') isian-galat @enderror">
                    @foreach (range(1, 6) as $k)
                        <option value="{{ $k }}" @selected($kelasDipilih === $k)>Kelas {{ $k }}</option>
                    @endforeach
                </select>
                @include('komponen.galat-field', ['nama' => 'kelas'])
            </div>
            <div>
                <label class="papan-sub papan-sub-kecil" for="level">Level</label>
                <select id="level" name="level" class="isian @error('level') isian-galat @enderror">
                    @foreach ($namaLevel as $nilai => $label)
                        <option value="{{ $nilai }}" @selected($levelDipilih === $nilai)>{{ $label }}</option>
                    @endforeach
                </select>
                @include('komponen.galat-field', ['nama' => 'level'])
            </div>
            <div>
                <label class="papan-sub papan-sub-kecil" for="kategori">Kategori</label>
                <select id="kategori" name="kategori" class="isian @error('kategori') isian-galat @enderror">
                    @foreach (\App\Models\Soal::KATEGORI as $nilai => $label)
                        <option value="{{ $nilai }}" @selected($kategoriDipilih === $nilai)>{{ $label }}</option>
                    @endforeach
                </select>
                @include('komponen.galat-field', ['nama' => 'kategori'])
            </div>
        </div>

        <div class="soal-grid">
            <div class="soal-kolom">
                <label class="papan-sub papan-sub-kecil" for="pertanyaan">Pertanyaan</label>
                <textarea id="pertanyaan" name="pertanyaan" rows="3" class="isian @error('pertanyaan') isian-galat @enderror">{{ old('pertanyaan', $soal->pertanyaan) }}</textarea>
                <small class="teks-bantu">Beri tanda *bintang* pada kata yang ingin dicetak tebal di game.</small>
                @include('komponen.galat-field', ['nama' => 'pertanyaan'])

                <label class="papan-sub papan-sub-kecil" for="penjelasan">Penjelasan (tampil setelah menjawab)</label>
                <textarea id="penjelasan" name="penjelasan" rows="2" class="isian @error('penjelasan') isian-galat @enderror">{{ old('penjelasan', $soal->penjelasan) }}</textarea>
                @include('komponen.galat-field', ['nama' => 'penjelasan'])
            </div>

            <div class="soal-kolom">
                <h3 class="papan-sub papan-sub-kecil">Pilihan jawaban</h3>
                @foreach ($daftarJawaban as $j)
                    <div class="kotak-jawaban">
                        <label for="{{ $j['nama'] }}">{{ $j['label'] }}</label>
                        <input id="{{ $j['nama'] }}" name="{{ $j['nama'] }}" type="text" class="isian @error($j['nama']) isian-galat @enderror" maxlength="100" value="{{ old($j['nama'], $soal->{$j['nama']}) }}" autocomplete="off">
                        @include('komponen.galat-field', ['nama' => $j['nama']])
                    </div>
                @endforeach

                <div class="kotak-jawaban kotak-jawaban-benar">
                    <label for="jawaban_benar">Jawaban benar</label>
                    <select id="jawaban_benar" name="jawaban_benar" class="isian @error('jawaban_benar') isian-galat @enderror">
                        <option value="">-- Pilih kunci --</option>
                        @foreach (['A', 'B', 'C', 'D'] as $h)
                            <option value="{{ $h }}" @selected($kunciDipilih === $h)>{{ $h }}</option>
                        @endforeach
                    </select>
                    @include('komponen.galat-field', ['nama' => 'jawaban_benar'])
                </div>
                <small class="teks-bantu">Pilih huruf pilihan yang menjadi jawaban benar. Posisi jawaban diacak di game.</small>
            </div>
        </div>

        <div class="aksi-form">
            <button type="submit" class="tombol-emas">{{ $soal->exists ? 'Simpan perubahan' : 'Simpan soal' }}</button>
            <a href="{{ route('admin.soal.index') }}" class="tombol-batal">Batal</a>
        </div>
    </form>
@endsection

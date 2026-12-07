@extends('layouts.papan')
@section('title', 'Kelola Soal')
@section('judul', 'Kelola Soal')
@section('lebar', 'lebar tabel-lebar')
@section('isi')
    <div class="aksi-bar">
        <div class="aksi-kiri">
            <a href="{{ route('admin.soal.create') }}" class="tombol-kecil tombol-kecil-emas">+ Tambah soal</a>
            <a href="{{ route('admin.pemain.index') }}" class="tombol-kecil">Kelola pemain</a>
        </div>

        <form method="GET" action="{{ route('admin.soal.index') }}" class="filter-bar" id="filter-soal">
            <select name="kelas" class="isian" aria-label="Filter kelas">
                <option value="">Semua kelas ({{ $totalSoal }})</option>
                @foreach (range(1, 6) as $k)
                    <option value="{{ $k }}" @selected($kelas === $k)>Kelas {{ $k }} ({{ $jumlahPerKelas[$k] ?? 0 }})</option>
                @endforeach
            </select>
            <select name="level" class="isian" aria-label="Filter level">
                <option value="">Semua level</option>
                @foreach ([1, 2, 3] as $l)
                    <option value="{{ $l }}" @selected($level === $l)>Level {{ $l }}</option>
                @endforeach
            </select>
            <noscript><button type="submit" class="tombol-kecil">Terapkan</button></noscript>
        </form>
    </div>

    @unless ($gameMemakaiDb)
        <div class="galat-form" role="alert">
            Soal di database belum lengkap (minimal 2 soal untuk tiap kategori di setiap level),
            jadi game masih memakai soal bawaan{{ $kelas ? ' untuk kelas '.$kelas : '' }}.
        </div>
    @endunless

    @php
        $namaLevel = [1 => 'Cakil Muda', 2 => 'Cakil Sakti', 3 => 'Cakil dan Pasukan'];
        $nomorAwal = ($daftarSoal->currentPage() - 1) * $daftarSoal->perPage();
        $kelompokSebelumnya = null;
    @endphp

    <div class="tabel-soal-bungkus">
        <table class="tabel-soal">
            <colgroup>
                <col class="k-no"><col class="k-kelas"><col class="k-level"><col class="k-kategori">
                <col class="k-tanya"><col class="k-benar"><col class="k-aksi">
            </colgroup>
            <thead>
                <tr>
                    <th scope="col" class="tengah">No</th>
                    <th scope="col" class="tengah">Kelas</th>
                    <th scope="col" class="tengah">Level</th>
                    <th scope="col">Kategori</th>
                    <th scope="col">Pertanyaan</th>
                    <th scope="col">Jawaban benar</th>
                    <th scope="col" class="tengah">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarSoal as $s)
                    @php
                        $kelompok = $s->kelas.'-'.$s->level;
                        $barisBaruKelompok = $kelompokSebelumnya !== null && $kelompokSebelumnya !== $kelompok;
                        $kelompokSebelumnya = $kelompok;
                    @endphp
                    <tr class="{{ $barisBaruKelompok ? 'awal-kelompok' : '' }}">
                        <td class="tengah sel-no">{{ $nomorAwal + $loop->iteration }}</td>
                        <td class="tengah"><span class="chip">Kelas {{ $s->kelas }}</span></td>
                        <td class="tengah"><span class="chip" title="{{ $namaLevel[$s->level] ?? '' }}">Level {{ $s->level }}</span></td>
                        <td><span class="chip">{{ $s->nama_kategori }}</span></td>
                        <td class="sel-tanya">{{ $s->pertanyaan_bersih }}</td>
                        <td><span class="chip chip-benar">{{ $s->jawaban_benar }}. {{ $s->teks_benar }}</span></td>
                        <td class="tengah">
                            <div class="aksi-baris">
                                <a href="{{ route('admin.soal.show', $s) }}" class="tombol-kecil">Detail</a>
                                <a href="{{ route('admin.soal.edit', $s) }}" class="tombol-kecil">Ubah</a>
                                <form method="POST" action="{{ route('admin.soal.destroy', $s) }}" class="form-inline"
                                      onsubmit="return confirm('Hapus soal ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="tombol-kecil tombol-kecil-bahaya">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="kosong">Belum ada soal.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="halaman-nav">
        @if ($daftarSoal->previousPageUrl())
            <a href="{{ $daftarSoal->previousPageUrl() }}" class="tombol-kecil">‹ Sebelumnya</a>
        @endif
        <span>Halaman {{ $daftarSoal->currentPage() }} dari {{ $daftarSoal->lastPage() }}</span>
        @if ($daftarSoal->nextPageUrl())
            <a href="{{ $daftarSoal->nextPageUrl() }}" class="tombol-kecil">Berikutnya ›</a>
        @endif
    </div>

    <script>
        // Filter langsung bekerja saat pilihan diganti; pilihan "Semua" tidak ikut ke alamat URL
        (function () {
            var form = document.getElementById('filter-soal');
            var pilihan = form.querySelectorAll('select');
            form.addEventListener('change', function () {
                pilihan.forEach(function (el) { if (el.value === '') el.disabled = true; });
                form.submit();
            });
            window.addEventListener('pageshow', function () {
                pilihan.forEach(function (el) { el.disabled = false; });
            });
        })();
    </script>
@endsection

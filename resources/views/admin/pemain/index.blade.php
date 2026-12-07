@extends('layouts.papan')
@section('title', 'Kelola Pemain')
@section('judul', 'Kelola Pemain')
@section('lebar', 'lebar tabel-lebar')
@section('isi')
    <div class="aksi-bar">
        <div class="aksi-kiri">
            <a href="{{ route('admin.soal.index') }}" class="tombol-kecil">‹ Kelola soal</a>
        </div>
        <span class="info-total">Total {{ $daftarPemain->total() }} akun</span>
    </div>

    @php $nomorAwal = ($daftarPemain->currentPage() - 1) * $daftarPemain->perPage(); @endphp

    <div class="tabel-soal-bungkus">
        <table class="tabel-soal">
            <colgroup>
                <col class="k-no"><col class="k-nama"><col class="k-email"><col class="k-sekolah">
                <col class="k-kelas"><col class="k-role"><col class="k-skor"><col class="k-main"><col class="k-aksi-kecil">
            </colgroup>
            <thead>
                <tr>
                    <th scope="col" class="tengah">No</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Email</th>
                    <th scope="col">Sekolah</th>
                    <th scope="col" class="tengah">Kelas</th>
                    <th scope="col" class="tengah">Role</th>
                    <th scope="col" class="tengah">Skor</th>
                    <th scope="col" class="tengah">Main</th>
                    <th scope="col" class="tengah">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarPemain as $p)
                    <tr>
                        <td class="tengah sel-no">{{ $nomorAwal + $loop->iteration }}</td>
                        <td class="sel-tanya">
                            <span class="sel-pemain">
                                <img src="{{ asset('img/avatar/avatar-'.max(1, min(8, (int) $p->avatar)).'.png') }}" alt="" width="30" height="30">
                                <span>{{ $p->name }}</span>
                            </span>
                        </td>
                        <td class="sel-tanya">{{ $p->email }}</td>
                        <td class="sel-tanya">{{ $p->sekolah }}</td>
                        <td class="tengah"><span class="chip">Kelas {{ $p->kelas }}</span></td>
                        <td class="tengah"><span class="chip {{ $p->adalahAdmin() ? 'chip-benar' : '' }}">{{ $p->role }}</span></td>
                        <td class="tengah">{{ number_format($p->skor) }}</td>
                        <td class="tengah">{{ $p->riwayat_count }}x</td>
                        <td class="tengah">
                            <div class="aksi-baris">
                                @unless ($p->adalahAdmin())
                                    <form method="POST" action="{{ route('admin.pemain.destroy', $p) }}" class="form-inline"
                                          onsubmit="return confirm('Hapus akun pemain ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="tombol-kecil tombol-kecil-bahaya">Hapus</button>
                                    </form>
                                @else
                                    <span class="sel-no">-</span>
                                @endunless
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="kosong">Belum ada pemain.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="halaman-nav">
        @if ($daftarPemain->previousPageUrl())
            <a href="{{ $daftarPemain->previousPageUrl() }}" class="tombol-kecil">‹ Sebelumnya</a>
        @endif
        <span>Halaman {{ $daftarPemain->currentPage() }} dari {{ $daftarPemain->lastPage() }}</span>
        @if ($daftarPemain->nextPageUrl())
            <a href="{{ $daftarPemain->nextPageUrl() }}" class="tombol-kecil">Berikutnya ›</a>
        @endif
    </div>
@endsection

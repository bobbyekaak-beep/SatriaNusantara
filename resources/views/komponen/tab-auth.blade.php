{{-- Tab Masuk / Daftar di halaman awal. Pakai ['aktif' => 'masuk'|'daftar'] --}}
<nav class="tab-auth" aria-label="Masuk atau daftar">
    <a href="{{ route('masuk') }}" class="{{ $aktif === 'masuk' ? 'aktif' : '' }}" @if ($aktif === 'masuk') aria-current="page" @endif>Masuk</a>
    <a href="{{ route('daftar') }}" class="{{ $aktif === 'daftar' ? 'aktif' : '' }}" @if ($aktif === 'daftar') aria-current="page" @endif>Siswa baru</a>
</nav>

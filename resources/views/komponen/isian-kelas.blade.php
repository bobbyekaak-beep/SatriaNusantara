{{-- Isian kelas biasa: boleh mengetik apa saja. Nilai di luar 1-6 ditolak server dan memunculkan pesan galat di bawah kolom. --}}
<input id="kelas" name="kelas" type="text" inputmode="numeric" class="isian @error('kelas') isian-galat @enderror"
       value="{{ old('kelas', $nilai ?? '') }}" placeholder="1 sampai 6" autocomplete="off" data-aturan="wajib kelas" data-nama="Kelas">
@if ($galatInline ?? true)
    @include('komponen.galat-field', ['nama' => 'kelas'])
@endif
<small class="galat-field" id="galat-kelas" role="alert" hidden>Kelas hanya boleh diisi angka 1 sampai 6.</small>
<script>
    // Pesan langsung saat mengetik (tidak memblokir ketikan; pemeriksaan resmi tetap di server)
    (function () {
        var el = document.getElementById('kelas'), pesan = document.getElementById('galat-kelas');
        if (!el || !pesan || el.form.hasAttribute('data-validasi')) return; // form ber-data-validasi memakai validasi-langsung.js
        el.addEventListener('input', function () {
            var salah = el.value.trim() !== '' && !/^[1-6]$/.test(el.value.trim());
            pesan.hidden = !salah;
            el.classList.toggle('isian-galat', salah);
        });
    })();
</script>

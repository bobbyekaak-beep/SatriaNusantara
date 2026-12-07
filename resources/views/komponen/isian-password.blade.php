{{-- Isian password dengan tombol lihat/sembunyikan. Pakai ['autocomplete' => 'current-password'] bila perlu. --}}
<div class="isian-sandi">
    <input id="password" name="password" type="password" class="isian @error('password') isian-galat @enderror"
           placeholder="Masukkan password" autocomplete="{{ $autocomplete ?? 'current-password' }}">
    <button type="button" class="lihat-sandi" aria-label="Tampilkan password" aria-pressed="false">Lihat</button>
</div>
@include('komponen.galat-field', ['nama' => 'password'])
<script>
    (function () {
        var el = document.getElementById('password'); if (!el) return;
        var t = el.parentElement.querySelector('.lihat-sandi');
        t.addEventListener('click', function () {
            var tampak = el.type === 'password';
            el.type = tampak ? 'text' : 'password';
            t.textContent = tampak ? 'Sembunyi' : 'Lihat';
            t.setAttribute('aria-pressed', tampak ? 'true' : 'false');
            t.setAttribute('aria-label', tampak ? 'Sembunyikan password' : 'Tampilkan password');
        });
    })();
</script>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Main - Satria Nusantara</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600&family=Nunito:wght@400;700&display=swap">
<link rel="stylesheet" href="{{ asset('css/duel.css') }}">
</head>
<body>
<div id="cv">
<button class="bk f" id="bk" hidden>Keluar</button><div id="seg" hidden></div>

<section class="s" id="lvl"><div class="ab" id="ttl"><span>Pilih Level</span></div><div id="chip" hidden></div><div id="lcards"></div><div class="ab" id="lh">Selesaikan level 1 untuk membuka level berikutnya.</div></section>

<section class="s" id="duel"><div id="sg"><div class="bar l"><span class="lbl">Semangat Gatotkaca</span><div class="hb"><b></b><b class="g" id="hg"></b></div></div><div class="lv" id="lvb"></div><div class="bar r"><span class="lbl" id="cn">Cakil</span><div class="hb"><b></b><b class="c" id="hc"></b></div></div><div class="w" id="GW"><img id="G" alt="Gatotkaca"></div><div class="w" id="CW"><img id="C" alt="Bambang Cakil"></div><div class="cap" id="cap" aria-live="polite"></div><i class="fr"></i></div>
<div id="tr"><div id="eqt"></div></div>
<div id="qc"><div id="tg"></div><p id="qt"></p><button id="rd" aria-label="Baca soal"></button></div>
<div id="op"></div>
<div id="fb" class="fb hint" aria-live="polite"><div id="fh"></div><p id="fp"></p><button class="btn" id="nx" hidden>Lanjut <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7"/></svg></button></div></section>

<section class="s" id="res">
<div class="nine rc" id="rc1"><img id="ri" alt=""><div id="rs2"></div><h1 id="rt"></h1><p id="rk"></p></div>
<div class="nine rc" id="rc2"><div id="rw"></div><div id="rsm"><h3>Ringkasan belajar</h3><div id="sm"></div></div><p id="sy"></p></div>
<div class="nine rc" id="rc3"><h2>Papan peringkat</h2><div id="lb"></div></div>
<div class="ab" id="rb"><button class="btn b2" id="ag">Pilih level</button><button class="btn" id="nx2"></button></div></section>

<div class="ov" id="ov"><div id="dl"></div></div><div id="toast" role="status"></div>
</div>
<div id="rot" hidden>Putar perangkatmu ke mode lanskap agar permainan muat satu layar.</div>


<script>
window.SN = {
    gambar: "{{ asset('img/game') }}/",
    avatar: "{{ asset('img/avatar') }}/",
    beranda: "{{ url('/') }}",
    masuk: "{{ url('/masuk') }}",
    // Soal dari database (null = game memakai soal bawaan di duel.js)
    soal: @json($soal),
    // Pemain lain untuk papan peringkat di layar hasil: [nama, skor, nomor avatar]
    peringkat: @json($peringkat),
    // Kirim hasil satu level ke server (SkorController@store -> tabel riwayat_skor & users)
    simpanUrl: "{{ route('skor.simpan') }}",
    csrf: "{{ csrf_token() }}",
    simpan: function (data) {
        try {
            fetch(this.simpanUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': this.csrf
                },
                body: JSON.stringify(data)
            }).catch(function () {});
        } catch (e) {}
    }
};
</script>
@include('komponen.sinkron-game')
<script src="{{ asset('js/duel.js') }}"></script>
<script src="{{ asset('js/nine.js') }}"></script>
</body>
</html>

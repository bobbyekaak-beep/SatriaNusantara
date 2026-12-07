(function () {
    document.querySelectorAll('.kontrol[data-kontrol]').forEach(function (tombol) {
        const kunci = 'sn_' + tombol.dataset.kontrol;
        let mati = false;
        try { mati = localStorage.getItem(kunci) === 'mati'; } catch (e) {}
        terapkan();
        tombol.addEventListener('click', function () {
            mati = !mati;
            terapkan();
            try { localStorage.setItem(kunci, mati ? 'mati' : 'hidup'); } catch (e) {}
        });
        function terapkan() {
            tombol.classList.toggle('mati', mati);
            tombol.setAttribute('aria-pressed', mati ? 'false' : 'true');
        }
    });
})();

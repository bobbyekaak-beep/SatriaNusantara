// Validasi langsung: pesan galat muncul sejak tombol pertama ditekan (tidak menunggu submit).
// Pemeriksaan resmi tetap dilakukan server (Laravel).
(function () {
    function buatPesan(el) {
        var p = el.closest('.isian-sandi') || el;
        var ada = p.parentNode.querySelector('[data-galat-untuk="' + el.name + '"]');
        if (ada) return ada;
        var kecil = document.createElement('small');
        kecil.className = 'galat-field';
        kecil.setAttribute('role', 'alert');
        kecil.setAttribute('data-galat-untuk', el.name);
        kecil.hidden = true;
        p.insertAdjacentElement('afterend', kecil);
        return kecil;
    }

    var aturan = {
        wajib: function (v, el, f) { return v.trim() === '' ? f(el) + ' wajib diisi.' : ''; },
        email: function (v) { return v !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()) ? 'Format email tidak valid.' : ''; },
        min: function (v, el, f) { var n = +el.dataset.min; return v !== '' && v.length < n ? f(el) + ' minimal ' + n + ' karakter.' : ''; },
        kelas: function (v) { return v.trim() !== '' && !/^[1-6]$/.test(v.trim()) ? 'Kelas hanya boleh diisi angka 1 sampai 6.' : ''; },
        sama: function (v, el) {
            var asal = document.getElementById(el.dataset.sama);
            return v !== '' && asal && v !== asal.value ? 'Konfirmasi password tidak cocok.' : '';
        }
    };

    function periksa(el) {
        var daftar = (el.dataset.aturan || '').split(' ').filter(Boolean);
        var nama = function (e) { return e.dataset.nama || e.name; };
        for (var i = 0; i < daftar.length; i++) {
            var pesan = aturan[daftar[i]](el.value, el, nama);
            if (pesan) return pesan;
        }
        return '';
    }

    function tampilkan(el) {
        var pesan = periksa(el), kotak = buatPesan(el);
        // hapus pesan lama dari server begitu pengguna mulai mengetik
        var lama = el.closest('form').querySelectorAll('.galat-field:not([data-galat-untuk])');
        lama.forEach(function (n) { if (n.previousElementSibling === el || n.previousElementSibling === el.closest('.isian-sandi')) n.remove(); });
        kotak.textContent = pesan;
        kotak.hidden = pesan === '';
        el.classList.toggle('isian-galat', pesan !== '');
        return pesan === '';
    }

    document.querySelectorAll('form[data-validasi]').forEach(function (form) {
        var kolom = form.querySelectorAll('[data-aturan]');
        kolom.forEach(function (el) {
            el.addEventListener('input', function () {
                tampilkan(el);
                // kolom konfirmasi ikut diperiksa saat password diubah
                if (el.id) form.querySelectorAll('[data-sama="' + el.id + '"]').forEach(function (k) { if (k.value !== '') tampilkan(k); });
            });
            el.addEventListener('blur', function () { tampilkan(el); });
        });
        form.addEventListener('submit', function (e) {
            var salah = null;
            kolom.forEach(function (el) { if (!tampilkan(el) && !salah) salah = el; });
            if (salah) { e.preventDefault(); salah.focus(); }
        });
    });
})();

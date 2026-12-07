/*
 * Efek petir interaktif untuk beranda.
 * - Otomatis: Gatotkaca melepas hantaman petir tiap beberapa detik, percikan listrik kecil terus menari di tubuhnya.
 * - Interaktif: ketuk atau klik di mana saja pada ilustrasi, petir menyambar dari langit ke titik itu.
 * - Setiap sambaran meninggalkan kilat, gelombang kejut, retakan tanah, debu, dan pecahan batu
 *   yang terlempar, melayang sebentar, jatuh, memantul, lalu diam dan memudar.
 * Semua digambar dengan canvas, tanpa gambar tambahan. Loop animasi berhenti sendiri saat tidak ada efek.
 */
(function () {
    const panggung = document.getElementById('panggung');
    const kanvas = document.getElementById('efek-petir');
    if (!panggung || !kanvas) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const ctx = kanvas.getContext('2d');
    const GW = 1377, GH = 768; // ukuran asli latar.jpg

    // koordinat dalam piksel gambar asli
    const IMPAK = [735, 640];   // kepalan kanan menghantam
    const TANAH_Y = 672;        // tinggi tanah di sekitar titik hantaman
    const JANGKAR = [[225, 310], [300, 285], [380, 272], [470, 350], [520, 430], [600, 470], [650, 530], [690, 575], [722, 628]];
    const BATU_WARNA = [['#a98860', '#4a3420'], ['#8f7049', '#3b2a1a'], ['#b8956a', '#56402a'], ['#7d5f3e', '#2f2114']];

    let lebar = 0, tinggi = 0;
    let kilat = [], busur = [], cahaya = [], cincin = [], retak = [], percikan = [], batu = [], debu = [];
    let petaCache = null, hemat = false, lambat = 0;
    let berjalan = false, terakhir = 0, ketukTerakhir = -1e4, terlihat = true;

    function buatSprite(ukuranPx, stops) {
        const c = document.createElement('canvas');
        c.width = c.height = ukuranPx;
        const g = c.getContext('2d');
        const r = ukuranPx / 2;
        const gr = g.createRadialGradient(r, r, 0, r, r, r);
        stops.forEach(function (st) { gr.addColorStop(st[0], st[1]); });
        g.fillStyle = gr;
        g.fillRect(0, 0, ukuranPx, ukuranPx);
        return c;
    }
    const spriteDebu = buatSprite(64, [[0, 'rgba(175,145,108,1)'], [1, 'rgba(150,120,88,0)']]);
    const spriteCahaya = buatSprite(128, [[0, 'rgba(230,245,255,1)'], [0.35, 'rgba(90,170,255,0.47)'], [1, 'rgba(60,120,255,0)']]);
    const spriteTanah = buatSprite(128, [[0, 'rgba(150,210,255,1)'], [1, 'rgba(60,120,255,0)']]);

    function ukur() {
        const r = panggung.getBoundingClientRect();
        
        lebar = r.width;
        tinggi = r.height;
        let dpr = Math.min(window.devicePixelRatio || 1, 1.5);
        // batasi jumlah piksel canvas (efek berupa cahaya, tidak perlu resolusi penuh di layar besar)
        const maksPiksel = 1.3e6;
        if (lebar * tinggi * dpr * dpr > maksPiksel) dpr = Math.sqrt(maksPiksel / (lebar * tinggi));
        kanvas.width = Math.round(lebar * dpr);
        kanvas.height = Math.round(tinggi * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        petaCache = hitungPeta();
    }

    // dihitung sekali tiap ukuran berubah, bukan tiap frame
    function peta() { return petaCache; }

    // mengikuti aturan background-size: cover dan background-position di CSS
    function hitungPeta() {
        const g = getComputedStyle(panggung);
        const px = (parseFloat(g.getPropertyValue('--pos-x')) || 50) / 100;
        const py = (parseFloat(g.getPropertyValue('--pos-y')) || 50) / 100;
        const s = Math.max(lebar / GW, tinggi / GH);
        const ox = (lebar - GW * s) * px;
        const oy = (tinggi - GH * s) * py;
        return { s: s, u: Math.max(0.6, s), t: function (x, y) { return { x: ox + x * s, y: oy + y * s }; } };
    }

    function acak(a, b) { return a + Math.random() * (b - a); }
    function pilih(arr) { return arr[Math.floor(Math.random() * arr.length)]; }
    function batasi(v, a, b) { return Math.max(a, Math.min(b, v)); }

    // garis patah bercabang: titik tengah digeser berulang kali
    function jalur(a, b, tahap, gerak) {
        let titik = [a, b];
        for (let i = 0; i < tahap; i++) {
            const baru = [titik[0]];
            for (let j = 0; j < titik.length - 1; j++) {
                const p = titik[j], q = titik[j + 1];
                const dx = q.x - p.x, dy = q.y - p.y;
                const len = Math.hypot(dx, dy) || 1;
                const geser = (Math.random() - 0.5) * gerak * len;
                baru.push({ x: (p.x + q.x) / 2 - dy / len * geser, y: (p.y + q.y) / 2 + dx / len * geser });
                baru.push(q);
            }
            titik = baru;
        }
        return titik;
    }

    // potong garis sampai pecahan f (0..1) dari panjangnya, untuk efek petir yang merambat turun
    function potong(titik, f) {
        if (f >= 1) return titik;
        if (f <= 0) return [];
        const seg = [];
        let total = 0;
        for (let i = 0; i < titik.length - 1; i++) {
            const l = Math.hypot(titik[i + 1].x - titik[i].x, titik[i + 1].y - titik[i].y);
            seg.push(l);
            total += l;
        }
        let sisa = total * f;
        const hasil = [titik[0]];
        for (let i = 0; i < seg.length; i++) {
            if (sisa >= seg[i]) { hasil.push(titik[i + 1]); sisa -= seg[i]; continue; }
            const r = sisa / seg[i];
            hasil.push({ x: titik[i].x + (titik[i + 1].x - titik[i].x) * r, y: titik[i].y + (titik[i + 1].y - titik[i].y) * r });
            break;
        }
        return hasil;
    }

    function bentukKilat(a, b, tahap) {
        const utama = jalur(a, b, tahap, 0.3);
        const cabang = [];
        const n = Math.floor(acak(2, 5));
        for (let i = 0; i < n; i++) {
            const idx = Math.floor(utama.length * acak(0.12, 0.8));
            const p = utama[idx];
            const arah = Math.atan2(b.y - a.y, b.x - a.x) + (Math.random() < 0.5 ? -1 : 1) * acak(0.4, 0.95);
            const panjang = Math.hypot(b.x - a.x, b.y - a.y) * acak(0.12, 0.3);
            const ujung = { x: p.x + Math.cos(arah) * panjang, y: p.y + Math.sin(arah) * panjang };
            cabang.push({ at: idx / utama.length, titik: jalur(p, ujung, 3, 0.36) });
        }
        return { utama: utama, cabang: cabang };
    }

    function garis(titik) {
        if (titik.length < 2) return;
        ctx.beginPath();
        ctx.moveTo(titik[0].x, titik[0].y);
        for (let i = 1; i < titik.length; i++) ctx.lineTo(titik[i].x, titik[i].y);
        ctx.stroke();
    }

    // pendar lebar, pendar biru, inti biru muda, inti putih. Tanpa shadowBlur karena sangat berat di GPU lemah
    function lukisGaris(titik, tebal, alpha, u, ringan) {
        if (titik.length < 2 || alpha <= 0.01) return;
        ctx.lineJoin = 'round';
        ctx.lineCap = 'round';
        if (!ringan && !hemat) {
            ctx.strokeStyle = 'rgba(60,130,255,' + (0.16 * alpha) + ')';
            ctx.lineWidth = 20 * u * tebal;
            garis(titik);
        }
        ctx.strokeStyle = 'rgba(70,150,255,' + (0.45 * alpha) + ')';
        ctx.lineWidth = 9 * u * tebal;
        garis(titik);
        ctx.strokeStyle = 'rgba(150,210,255,' + (0.9 * alpha) + ')';
        ctx.lineWidth = 4.5 * u * tebal;
        garis(titik);
        ctx.strokeStyle = 'rgba(245,252,255,' + alpha + ')';
        ctx.lineWidth = Math.max(1.2, 2 * u * tebal);
        garis(titik);
    }

    function lukisKilat(bentuk, tebal, alpha, f, u, ringan) {
        lukisGaris(potong(bentuk.utama, f), tebal, alpha, u, ringan);
        bentuk.cabang.forEach(function (c) {
            const fc = batasi((f - c.at) / 0.3, 0, 1);
            if (fc > 0) lukisGaris(potong(c.titik, fc), tebal * 0.5, alpha * 0.85, u, ringan);
        });
    }

    // ---------- sumber efek ----------

    function tambahBusur(a, b, tebal, umur, ringan) {
        if (busur.length > 40) return;
        busur.push({ t0: performance.now(), umur: umur, tebal: tebal, ringan: !!ringan, varian: [bentukKilat(a, b, 4), bentukKilat(a, b, 4)] });
    }

    function sambarLangit(x, y, m) {
        const now = performance.now();
        if (now - ketukTerakhir < 380) return;
        ketukTerakhir = now;
        const u = m.u;
        const b = { x: x, y: y };
        const a = { x: x + acak(-90, 90) * u, y: -10 };
        kilat.push({
            t0: now, b: b, gy: batasi(y + acak(10, 24) * u, 0, tinggi - 4), dampak: false,
            varian: [bentukKilat(a, b, 6), bentukKilat(a, b, 6), bentukKilat(a, b, 6)],
        });
        jalankan();
    }

    // hantaman otomatis dari kepalan kanan: kilat menjalar di lengan, lalu meledak di titik hantaman
    function pukulan() {
        if (document.hidden || !terlihat || lebar === 0) return;
        const m = peta();
        const o = m.t(IMPAK[0], IMPAK[1]);
        const gy = m.t(0, TANAH_Y).y;
        [[722, 628, 690, 575], [690, 575, 650, 530], [650, 530, 600, 470], [225, 310, 300, 285]].forEach(function (c) {
            const a = m.t(c[0], c[1]), b = m.t(c[2], c[3]);
            tambahBusur(a, b, 0.8, 380);
        });
        setTimeout(function () { letup(o, gy, m.u); jalankan(); }, 60);
        jalankan();
    }

    // percikan kecil yang terus menari di tubuh dan lengan
    function aura() {
        if (document.hidden || !terlihat || lebar === 0) return;
        const m = peta();
        const j = pilih(JANGKAR);
        const a = m.t(j[0], j[1]);
        const sudut = acak(0, Math.PI * 2);
        const len = acak(28, 90) * m.u;
        tambahBusur(a, { x: a.x + Math.cos(sudut) * len, y: a.y + Math.sin(sudut) * len }, 0.45, acak(120, 200), true);
        jalankan();
    }

    function getar() {
        panggung.classList.remove('getar');
        void panggung.offsetWidth;
        panggung.classList.add('getar');
        setTimeout(function () { panggung.classList.remove('getar'); }, 320);
    }

    function bentukBatu() {
        const n = 6 + Math.floor(Math.random() * 3);
        const pts = [];
        for (let i = 0; i < n; i++) {
            const a = (i / n) * Math.PI * 2 + acak(-0.25, 0.25);
            const r = acak(0.62, 1.08);
            pts.push([Math.cos(a) * r, Math.sin(a) * r * 0.86]);
        }
        return pts;
    }

    // ledakan di titik o, tanah di ketinggian gy
    function letup(o, gy, u) {
        const now = performance.now();
        cahaya.push({ t0: now, o: o, gy: gy });
        cincin.push({ t0: now, x: o.x, y: gy });
        for (let i = 0; i < 7; i++) {
            const ang = acak(0, Math.PI * 2);
            const len = acak(50, 170) * u;
            const awal = { x: o.x, y: gy };
            const akhir = { x: o.x + Math.cos(ang) * len, y: gy + Math.sin(ang) * len * 0.3 };
            retak.push({ t0: now, titik: jalur(awal, akhir, 3, 0.3) });
        }
        for (let i = 0; i < 5; i++) {
            const ang = acak(-3.0, -0.15);
            const len = acak(70, 210) * u;
            tambahBusur(o, { x: o.x + Math.cos(ang) * len, y: o.y + Math.sin(ang) * len }, 0.9, 340);
        }
        for (let i = 0, jml = hemat ? 10 : 22; i < jml; i++) {
            const ang = acak(-Math.PI, 0);
            const laju = acak(140, 520) * u;
            percikan.push({ x: o.x, y: o.y, vx: Math.cos(ang) * laju, vy: Math.sin(ang) * laju, umur: 0, maks: acak(0.4, 0.9) });
        }
        if (batu.length < 70) {
            for (let i = 0, jumlah = hemat ? 9 : 16; i < jumlah; i++) {
                const besar = i < 5;
                const r = (besar ? acak(8, 15) : acak(3, 7)) * u;
                const ang = acak(-Math.PI * 0.95, -Math.PI * 0.05);
                const laju = acak(200, 640) * u * (besar ? 0.72 : 1);
                batu.push({
                    x: o.x + acak(-25, 25) * u, y: o.y + acak(-12, 8) * u,
                    vx: Math.cos(ang) * laju, vy: Math.sin(ang) * laju * 1.1,
                    r: r, sudut: acak(0, 6.28), putar: acak(-7, 7),
                    umur: 0, maks: acak(1.9, 2.9), gy: gy + acak(-6, 14) * u,
                    mantul: 0, diam: false, pts: bentukBatu(), warna: pilih(BATU_WARNA),
                });
            }
        }
        for (let i = 0; i < 9; i++) tambahDebu(o.x + acak(-30, 30) * u, gy, u, true);
        getar();
    }

    function tambahDebu(x, y, u, besar) {
        if (debu.length > 60) return;
        const arah = Math.random() < 0.5 ? -1 : 1;
        debu.push({ x: x, y: y, vx: arah * acak(20, besar ? 150 : 60) * u, vy: -acak(8, 40) * u, r0: acak(8, besar ? 20 : 11) * u, umur: 0, maks: acak(0.7, 1.2) });
    }

    // ---------- menggambar ----------

    function gambarKilat(now, u) {
        ctx.save();
        ctx.globalCompositeOperation = 'lighter';
        kilat = kilat.filter(function (k) { return now - k.t0 < 520; });
        kilat.forEach(function (k) {
            const t = now - k.t0;
            let bentuk, alpha, f;
            if (t < 90) { bentuk = k.varian[0]; alpha = 0.55; f = t / 90; }                 // rambatan awal, tipis
            else if (t < 190) { bentuk = k.varian[0]; alpha = 1; f = 1; }                    // sambaran utama
            else if (t < 250) { bentuk = k.varian[1]; alpha = 0.55; f = 1; }                 // berkedip
            else if (t < 330) { bentuk = k.varian[2]; alpha = 0.85; f = 1; }                 // sambaran susulan
            else { bentuk = k.varian[2]; alpha = 0.85 * (1 - (t - 330) / 190); f = 1; }      // meredup
            if (t >= 90 && !k.dampak) {
                k.dampak = true;
                letup(k.b, k.gy, u);
            }
            lukisKilat(bentuk, f < 1 ? 0.6 : 1, alpha * (Math.random() > 0.15 ? 1 : 0.5), f, u, false);
            // kilat sesaat menerangi seluruh layar
            let flash = 0;
            if (t >= 90 && t < 190) flash = 0.17 * (1 - (t - 90) / 100);
            else if (t >= 250 && t < 330) flash = 0.07 * (1 - (t - 250) / 80);
            if (flash > 0) {
                ctx.fillStyle = 'rgba(140,190,255,' + flash + ')';
                ctx.fillRect(0, 0, lebar, tinggi);
            }
        });
        ctx.restore();
    }

    function gambarBusur(now, u) {
        ctx.save();
        ctx.globalCompositeOperation = 'lighter';
        busur = busur.filter(function (b) { return now - b.t0 < b.umur; });
        busur.forEach(function (b) {
            const t = (now - b.t0) / b.umur;
            const bentuk = t < 0.5 ? b.varian[0] : b.varian[1];
            const alpha = (1 - t * 0.7) * (Math.random() > 0.25 ? 1 : 0.35);
            lukisKilat(bentuk, b.tebal, alpha, 1, u, b.ringan);
        });
        ctx.restore();
    }

    function gambarCahaya(now, u) {
        ctx.save();
        ctx.globalCompositeOperation = 'lighter';
        cahaya = cahaya.filter(function (c) { return now - c.t0 < 1000; });
        cahaya.forEach(function (c) {
            const t = now - c.t0;
            const a1 = t < 60 ? t / 60 : Math.max(0, 1 - (t - 60) / 520);
            if (a1 > 0) {
                const r = 120 * u * (1 + t / 900);
                ctx.globalAlpha = Math.min(1, a1);
                ctx.drawImage(spriteCahaya, c.o.x - r, c.o.y - r, r * 2, r * 2);
            }
            const a2 = Math.max(0, Math.min(t / 120, 1) * (1 - t / 950));
            if (a2 > 0) {
                // cahaya yang memantul di tanah: sprite dipipihkan
                const rx = 240 * u;
                ctx.globalAlpha = 0.55 * a2;
                ctx.drawImage(spriteTanah, c.o.x - rx, c.gy - rx * 0.22, rx * 2, rx * 0.44);
            }
        });
        ctx.restore();
    }

    function gambarCincin(now, u) {
        ctx.save();
        ctx.globalCompositeOperation = 'lighter';
        cincin = cincin.filter(function (c) { return now - c.t0 < 520; });
        cincin.forEach(function (c) {
            const p = (now - c.t0) / 520;
            const r = (20 + 260 * (1 - Math.pow(1 - p, 2))) * u;
            ctx.beginPath();
            ctx.ellipse(c.x, c.y, r, r * 0.28, 0, 0, Math.PI * 2);
            ctx.strokeStyle = 'rgba(170,220,255,' + (0.75 * (1 - p)) + ')';
            ctx.lineWidth = (3 - 1.8 * p) * u;
            ctx.stroke();
        });
        ctx.restore();
    }

    function gambarRetak(now, u) {
        retak = retak.filter(function (r) { return now - r.t0 < 1500; });
        retak.forEach(function (r) {
            const p = (now - r.t0) / 1500;
            const tumbuh = Math.min(1, (now - r.t0) / 120);
            const titik = potong(r.titik, tumbuh);
            ctx.save();
            ctx.lineJoin = 'round';
            ctx.lineCap = 'round';
            ctx.strokeStyle = 'rgba(12,7,3,' + (0.75 * (1 - p)) + ')';
            ctx.lineWidth = 2.4 * u;
            garis(titik);
            if (p < 0.35) {
                ctx.globalCompositeOperation = 'lighter';
                ctx.strokeStyle = 'rgba(130,200,255,' + (0.6 * (1 - p / 0.35)) + ')';
                ctx.lineWidth = 1.1 * u;
                garis(titik);
            }
            ctx.restore();
        });
    }

    function gambarDebu(dt) {
        debu = debu.filter(function (d) { return d.umur < d.maks; });
        debu.forEach(function (d) {
            d.umur += dt;
            d.x += d.vx * dt;
            d.y += d.vy * dt;
            d.vx *= Math.pow(0.35, dt);
            const p = d.umur / d.maks;
            const r = d.r0 * (1 + p * 2.4);
            ctx.globalAlpha = 0.42 * (1 - p);
            ctx.drawImage(spriteDebu, d.x - r, d.y - r, r * 2, r * 2);
        });
        ctx.globalAlpha = 1;
    }

    function gambarPercikan(dt, u) {
        ctx.save();
        ctx.globalCompositeOperation = 'lighter';
        ctx.lineCap = 'round';
        percikan = percikan.filter(function (p) { return p.umur < p.maks; });
        percikan.forEach(function (p) {
            p.umur += dt;
            p.vy += 900 * u * dt;
            const x0 = p.x, y0 = p.y;
            p.x += p.vx * dt;
            p.y += p.vy * dt;
            const a = 1 - p.umur / p.maks;
            ctx.strokeStyle = 'rgba(190,230,255,' + a + ')';
            ctx.lineWidth = Math.max(1, 2 * u * a);
            ctx.beginPath();
            ctx.moveTo(x0 - p.vx * dt * 1.5, y0 - p.vy * dt * 1.5);
            ctx.lineTo(p.x, p.y);
            ctx.stroke();
        });
        ctx.restore();
    }

    function gambarBatu(dt, u) {
        batu = batu.filter(function (b) { return b.umur < b.maks; });
        batu.forEach(function (b) {
            b.umur += dt;
            if (!b.diam) {
                // melayang sebentar di udara (gravitasi kecil), lalu jatuh dengan gravitasi penuh
                const g = 1500 * u * Math.min(1, 0.3 + (b.umur / 0.35) * 0.7);
                b.vy += g * dt;
                b.x += b.vx * dt;
                b.y += b.vy * dt;
                b.sudut += b.putar * dt;
                if (b.y >= b.gy && b.vy > 0) {
                    b.y = b.gy;
                    if (b.vy > 140 * u && b.mantul < 3) {
                        b.vy = -b.vy * 0.36;
                        b.vx *= 0.65;
                        b.putar *= 0.6;
                        b.mantul++;
                        if (b.r > 6 * u) tambahDebu(b.x, b.gy, u, false);
                    } else {
                        b.diam = true;
                        b.vy = 0;
                        b.putar = 0;
                    }
                }
            } else {
                b.x += b.vx * dt;
                b.vx *= Math.pow(0.02, dt);
            }
            const alpha = Math.min(1, (b.maks - b.umur) / (b.maks * 0.3));
            if (b.umur < 0.25) {
                // pendar biru sesaat setelah tersambar
                const rg = b.r * 3;
                ctx.save();
                ctx.globalCompositeOperation = 'lighter';
                ctx.globalAlpha = (1 - b.umur / 0.25) * 0.8;
                ctx.drawImage(spriteCahaya, b.x - rg, b.y - rg, rg * 2, rg * 2);
                ctx.restore();
            }
            ctx.save();
            ctx.globalAlpha = alpha;
            ctx.translate(b.x, b.y);
            ctx.rotate(b.sudut);
            ctx.fillStyle = b.warna[1];
            ctx.strokeStyle = 'rgba(15,9,4,.75)';
            ctx.lineWidth = 1;
            ctx.beginPath();
            b.pts.forEach(function (p, i) {
                if (i === 0) ctx.moveTo(p[0] * b.r, p[1] * b.r); else ctx.lineTo(p[0] * b.r, p[1] * b.r);
            });
            ctx.closePath();
            ctx.fill();
            ctx.stroke();
            // sisi terang di kiri atas memberi kesan bongkahan
            ctx.fillStyle = b.warna[0];
            ctx.globalAlpha = alpha * 0.75;
            ctx.beginPath();
            b.pts.forEach(function (p, i) {
                const x = p[0] * b.r * 0.55 - b.r * 0.16, y = p[1] * b.r * 0.55 - b.r * 0.18;
                if (i === 0) ctx.moveTo(x, y); else ctx.lineTo(x, y);
            });
            ctx.closePath();
            ctx.fill();
            ctx.restore();
        });
    }

    function aktif() {
        return kilat.length || busur.length || cahaya.length || cincin.length || retak.length || percikan.length || batu.length || debu.length;
    }

    function putar() {
        const now = performance.now();
        const selang = now - terakhir;
        const dt = Math.min(0.05, selang / 1000);
        terakhir = now;
        if (!hemat) {
            lambat = selang > 34 ? lambat + 1 : Math.max(0, lambat - 1);
            if (lambat > 8) hemat = true;
        }
        ctx.clearRect(0, 0, lebar, tinggi);
        const u = peta().u;
        gambarRetak(now, u);
        gambarDebu(dt);
        gambarBatu(dt, u);
        gambarCincin(now, u);
        gambarCahaya(now, u);
        gambarBusur(now, u);
        gambarKilat(now, u);
        gambarPercikan(dt, u);
        if (aktif() && !document.hidden) {
            requestAnimationFrame(putar);
        } else {
            berjalan = false;
            ctx.clearRect(0, 0, lebar, tinggi);
        }
    }

    function jalankan() {
        if (berjalan) return;
        berjalan = true;
        terakhir = performance.now();
        requestAnimationFrame(putar);
    }

    // jadwal berulang dengan jeda acak
    function ulangi(fn, min, maks, awal) {
        setTimeout(function () {
            fn();
            ulangi(fn, min, maks);
        }, awal !== undefined ? awal : acak(min, maks));
    }

    ukur();
    if (window.ResizeObserver) new ResizeObserver(ukur).observe(panggung);
    else window.addEventListener('resize', ukur);
    if (window.IntersectionObserver) {
        new IntersectionObserver(function (e) { terlihat = e[0].isIntersecting; }).observe(panggung);
    }

    // ketuk atau klik pada ilustrasi: petir menyambar dari langit ke titik itu
    panggung.addEventListener('pointerdown', function (e) {
        if (e.target.closest('.kontrol')) return;
        const r = panggung.getBoundingClientRect();
        sambarLangit(e.clientX - r.left, e.clientY - r.top, peta());
    });

    ulangi(pukulan, 4000, 8500, 1200);
    ulangi(aura, 220, 520, 400);
})();

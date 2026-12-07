/* nine.js — pengganti CSS border-image supaya frame mulus (tanpa garis grid).
 *
 * Masalah lama: border-image menggambar 9 potongan terpisah. Karena #cv di-scale
 * dengan angka pecahan (fit() di duel.js), batas antar-potongan jatuh di posisi
 * sub-piksel dan muncul garis tipis. Di sini 9 potongan digabung SATU KALI ke
 * dalam satu canvas pada piksel bulat sesuai resolusi layar, lalu dipakai sebagai
 * background tunggal. Hasil: tanpa seam, dan lebih tajam karena diperkecil
 * bertahap dengan kualitas tinggi.
 *
 * Jika script ini gagal, CSS lama (border-image) tetap jalan sebagai cadangan.
 */
(function () {
  'use strict';
  var cv = document.getElementById('cv');
  if (!cv || !window.SN || !document.createElement('canvas').getContext) return;

  var BASE = window.SN.gambar, VER = '?v=4';
  var A = function (n) { return [n, n, n, n]; };           // [atas, kanan, bawah, kiri]
  var H = function (n) { return [0, n, 0, n]; };           // hanya kiri-kanan

  // ---- daftar elemen yang memakai bingkai 9-slice -------------------------
  var CONFIGS = [
    { sel: '#tr',            cfg: function () { return { img: 'u_tray', sl: A(0), bw: A(0), fill: 1 }; } },
    { sel: '#qc',            cfg: function () { return { img: 'u_card', sl: A(110), bw: A(40), fill: 1 }; } },
    { sel: '#dl',            cfg: function () { return { img: 'u_card', sl: A(110), bw: A(44), fill: 1 }; } },
    { sel: '.nine',          cfg: function () { return { img: 'u_card', sl: A(110), bw: A(44), fill: 1 }; } },
    { sel: '#fb',            cfg: function () { return { img: 'u_parch', sl: A(64), bw: A(34), fill: 1 }; } },
    { sel: '#sg .fr',        cfg: function () { return { img: 'u_frame', sl: A(92), bw: A(64), fill: 0 }; } },
    { sel: '.btn.b2',        cfg: function () { return { img: 'u_bar_navy', sl: H(125), bw: H(54), fill: 1 }; } },
    { sel: '.btn',           cfg: function () { return { img: 'u_btn', sl: H(115), bw: H(56), fill: 1 }; } },
    { sel: '.bk',            cfg: function () { return { img: 'u_bar_navy', sl: H(125), bw: H(54), fill: 1 }; } },
    { sel: '#chip',          cfg: function () { return { img: 'u_bar_navy', sl: H(125), bw: H(54), fill: 1 }; } },
    { sel: '#ttl',           cfg: function () { return { img: 'u_bar_navy', sl: H(125), bw: H(70), fill: 1 }; } },
    { sel: '.o', cfg: function (e) {
        var c = e.classList;
        if (c.contains('ok')) return { img: 'u_pill_glow',  sl: H(95),  bw: H(46), fill: 1 };
        if (c.contains('no')) return { img: 'u_pill_cream', sl: H(95),  bw: H(46), fill: 1 };
        return { img: 'u_pill', sl: H(100), bw: H(46), fill: 1 };
      } },
    { sel: '#seg i', cfg: function (e) {
        var c = e.classList;
        return { img: (c.contains('on') || c.contains('x')) ? 'u_seg_gold' : 'u_seg_navy', sl: H(26), bw: H(14), fill: 1 };
      } },
    { sel: '.hb b', cfg: function (e) {
        var c = e.classList;
        return { img: c.contains('g') ? 'u_seg_gold' : c.contains('c') ? 'u_seg_cream' : 'u_seg_navy', sl: H(26), bw: H(13), fill: 1 };
      } }
  ];
  var ALL_SEL = CONFIGS.map(function (c) { return c.sel; }).join(',');

  // ---- muat gambar --------------------------------------------------------
  var IM = {}, pending = 0;
  CONFIGS.forEach(function (c) {
    ['u_tray', 'u_card', 'u_parch', 'u_frame', 'u_bar_navy', 'u_btn', 'u_pill', 'u_pill_glow',
     'u_pill_cream', 'u_seg_gold', 'u_seg_navy', 'u_seg_cream'].forEach(function (k) {
      if (IM[k]) return;
      var i = new Image(); IM[k] = i; pending++;
      i.onload = i.onerror = function () { if (--pending === 0) scanAll(); };
      i.src = BASE + k + '.webp' + VER;
    });
  });

  // ---- skala efektif (skala stage x devicePixelRatio) --------------------
  function scale() {
    var m = /scale\(([\d.]+)\)/.exec(cv.style.transform || '');
    return (m ? parseFloat(m[1]) : 1) * (window.devicePixelRatio || 1);
  }

  // ---- gambar satu potongan, diperkecil bertahap agar halus ---------------
  function blit(ctx, img, sx, sy, sw, sh, dx, dy, dw, dh) {
    var src = img, cx = sx, cy = sy, cw = sw, ch = sh;
    while (cw / dw > 2 || ch / dh > 2) {
      var nw = cw / dw > 2 ? Math.max(dw, Math.ceil(cw / 2)) : cw;
      var nh = ch / dh > 2 ? Math.max(dh, Math.ceil(ch / 2)) : ch;
      var t = document.createElement('canvas'); t.width = nw; t.height = nh;
      var tc = t.getContext('2d'); tc.imageSmoothingEnabled = true; tc.imageSmoothingQuality = 'high';
      tc.drawImage(src, cx, cy, cw, ch, 0, 0, nw, nh);
      src = t; cx = 0; cy = 0; cw = nw; ch = nh;
    }
    ctx.drawImage(src, cx, cy, cw, ch, dx, dy, dw, dh);
  }

  // ---- gabungkan 9 potongan pada piksel bulat -----------------------------
  function render(img, sl, bw, fill, W, H, s) {
    var Wd = Math.max(1, Math.round(W * s)), Hd = Math.max(1, Math.round(H * s));
    var f = Math.min(1, (bw[0] + bw[2]) ? H / (bw[0] + bw[2]) : 1, (bw[1] + bw[3]) ? W / (bw[1] + bw[3]) : 1);
    var bt = Math.round(bw[0] * f * s), br = Math.round(bw[1] * f * s),
        bb = Math.round(bw[2] * f * s), bl = Math.round(bw[3] * f * s);
    var iw = img.naturalWidth, ih = img.naturalHeight;
    var st = sl[0], sr = sl[1], sb = sl[2], sL = sl[3];
    var X = [0, bl, Wd - br, Wd], Y = [0, bt, Hd - bb, Hd];
    var SX = [0, sL, iw - sr, iw], SY = [0, st, ih - sb, ih];
    var c = document.createElement('canvas'); c.width = Wd; c.height = Hd;
    var ctx = c.getContext('2d'); ctx.imageSmoothingEnabled = true; ctx.imageSmoothingQuality = 'high';

    // Urutan gambar anti-seam: TENGAH dulu (dilebarkan 2px ke bawah tepi), lalu 4 TEPI
    // (masuk 1px ke bawah sudut & 2px ke tengah), terakhir 4 SUDUT. Karena potongan saling
    // menumpuk, tidak ada lagi celah transparan setengah-piksel di batas potongan
    // (itulah yang tampak sebagai garis grid terutama di Safari/iPhone).
    var OV = 1, OC = 2;
    function put(i, j, ex0, ey0, ex1, ey1) {
      var dx0 = X[i] - ex0, dy0 = Y[j] - ey0, dx1 = X[i + 1] + ex1, dy1 = Y[j + 1] + ey1;
      var sw = SX[i + 1] - SX[i], sh = SY[j + 1] - SY[j];
      if (X[i + 1] - X[i] <= 0 || Y[j + 1] - Y[j] <= 0 || sw <= 0 || sh <= 0) return;
      dx0 = Math.max(0, dx0); dy0 = Math.max(0, dy0); dx1 = Math.min(Wd, dx1); dy1 = Math.min(Hd, dy1);
      blit(ctx, img, SX[i], SY[j], sw, sh, dx0, dy0, dx1 - dx0, dy1 - dy0);
    }
    if (fill) put(1, 1, OC, OC, OC, OC);
    put(1, 0, OV, 0, OV, OC);   // atas
    put(1, 2, OV, OC, OV, 0);   // bawah
    put(0, 1, 0, OV, OC, OV);   // kiri
    put(2, 1, OC, OV, 0, OV);   // kanan
    put(0, 0, 0, 0, 0, 0); put(2, 0, 0, 0, 0, 0); put(0, 2, 0, 0, 0, 0); put(2, 2, 0, 0, 0, 0);
    return c.toDataURL('image/png');
  }

  // ---- pasang ke elemen ---------------------------------------------------
  var cache = {}, cacheScale = 0, ro = null, seen = new WeakSet();
  if (window.ResizeObserver) ro = new ResizeObserver(function (es) { es.forEach(function (e) { apply(e.target); }); });

  function find(el) {
    for (var i = 0; i < CONFIGS.length; i++) if (el.matches(CONFIGS[i].sel)) return CONFIGS[i];
    return null;
  }
  function apply(el) {
    var d = find(el); if (!d) return;
    if (!seen.has(el)) { seen.add(el); if (ro) ro.observe(el); }
    var W = el.offsetWidth, Ht = el.offsetHeight;
    if (!W || !Ht) return;
    var c = d.cfg(el), img = IM[c.img];
    if (!img || !img.naturalWidth) return;
    var s = scale();
    if (Math.abs(s - cacheScale) > 1e-4) { cache = {}; cacheScale = s; }
    var key = [c.img, c.sl, c.bw, c.fill, Math.round(W * s), Math.round(Ht * s)].join('|');
    var url = cache[key] || (cache[key] = 'url("' + render(img, c.sl, c.bw, c.fill, W, Ht, s) + '")');
    if (el.__nzKey === key) return;
    el.__nzKey = key;
    el.style.setProperty('--nz', url);
    el.setAttribute('data-nz', '1');
  }
  function check(n) {
    if (n.nodeType !== 1) return;
    if (n.matches(ALL_SEL)) apply(n);
    var k = n.querySelectorAll(ALL_SEL);
    for (var i = 0; i < k.length; i++) apply(k[i]);
  }
  function scanAll() { check(cv); document.documentElement.classList.add('nz-on'); }

  new MutationObserver(function (ms) {
    ms.forEach(function (m) {
      if (m.type === 'attributes') { if (m.target.matches(ALL_SEL)) apply(m.target); }
      else m.addedNodes.forEach(check);
    });
  }).observe(cv, { subtree: true, childList: true, attributes: true, attributeFilter: ['class'] });

  var t = 0;
  window.addEventListener('resize', function () {
    clearTimeout(t); t = setTimeout(function () {
      cv.querySelectorAll('[data-nz]').forEach(function (e) { e.__nzKey = null; });
      scanAll();
    }, 90);
  });
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(scanAll);
})();

# Perbaikan bingkai: garis grid & tepi bintik-bintik

## Penyebab
1. **Aset bingkai tidak seragam.** Pita emas di tepi atas/bawah/kiri/kanan `u_card.webp` (dan bingkai lain)
   berisi blok oranye/gelap yang berbeda-beda di sepanjang sisi. Potongan tepi itu diregangkan lebar oleh
   9-slice, jadi terlihat putus-putus/bintik-bintik.
2. **Area krem bernoise & tidak rata.** Kompresi WebP lossy meninggalkan petak-petak blok, dan warna krem
   di potongan tepi sedikit berbeda dari potongan tengah. Selisih warna ini tampak sebagai garis/petak
   persis di batas potongan 9-slice = "grid".
3. **Tepi luar alpha keras (tanpa anti-alias).** Di layar DPR tinggi (iPhone) bingkai tampil ~1:1, sehingga
   tangga piksel di kontur luar kelihatan seperti hasil potongan kasar.
4. **Batas antar potongan di `nine.js` bertemu persis di satu piksel**, sehingga Safari/iPhone dapat
   menyisakan celah setengah-transparan (garis tipis) di sambungan.

## Perbaikan
- `public/img/game/u_*.webp` (11 file) dibangun ulang: tepi dibuat seragam, tengah dibuat rata, sambungan
  sudut-ke-tepi dihaluskan, kontur alpha di-anti-alias, disimpan **lossless**.
  `u_parch` dan `u_frame` hanya dihaluskan tepinya (ornamen sudutnya besar, isinya tidak diubah).
- `public/js/nine.js`: potongan kini saling menumpuk (tengah digambar dulu, lalu tepi, sudut terakhir)
  sehingga tidak ada celah di sambungan.
- Versi cache dinaikkan `?v=3` -> `?v=4` (nine.js dan duel.js) agar browser memuat aset baru.
- Aset sebelum perbaikan disimpan di `storage/app/backup-sebelum-perbaikan-tepi/`.
- `tools/rebuild_frames.py` : skrip pembangun ulang aset (butuh numpy, scipy, pillow).

Setelah memasang, lakukan hard refresh (atau hapus cache) di perangkat.

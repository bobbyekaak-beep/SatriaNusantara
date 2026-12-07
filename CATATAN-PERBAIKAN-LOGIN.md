# Perbaikan halaman masuk

1. `/masuk` kini hanya berisi Email, Password, dan "Ingat saya" (tidak lagi meminta nama, sekolah, kelas, avatar).
   Admin dan siswa memakai satu halaman yang sama; role dibaca dari kolom `users.role`.
2. Tautan "Masuk sebagai admin" dihapus. Halaman, route, dan method `masukAdmin` digabung ke `/masuk`.
   Alamat lama `/admin/masuk` dialihkan ke `/masuk`. `MasukController` lama (tidak terpakai) dihapus.
3. Validasi langsung: `public/js/validasi-langsung.js`. Pesan galat muncul sejak tombol pertama ditekan
   (halaman masuk dan daftar). Validasi server tetap ada.
4. Tes baru: `tests/Feature/AksesRoleTest.php` (4 skenario Lembar 14 + login gabungan). Jalankan `php vendor/bin/phpunit`.

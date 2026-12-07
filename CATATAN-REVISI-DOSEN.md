# Revisi sesuai masukan dosen

1. Halaman awal (tab "Siswa baru" di /daftar): nama, asal sekolah (ketik / pilih dari daftar sekolah yang sudah ada),
   kelas (angka 1-6), lalu pilih avatar. Kelas bukan lagi dropdown; huruf/kata ("enam") ditolak di browser dan di server
   (validasi regex /^[1-6]$/ di AuthController & PengaturanController).
2. Setelah masuk / daftar selalu ke beranda (halaman menu Gatotkaca, "/"), tidak lagi langsung ke permainan.
   Penyebab sebelumnya: `redirect()->intended()` membawa siswa ke /main bila ia menekan "Main" saat belum login.
3. Tabel Kelola Soal: kolom bergaris jelas, header berwarna, kelas/level/kategori berupa label, jawaban benar berlabel hijau,
   urut Kelas > Level > Kategori, garis tebal pemisah antar kelompok kelas-level.
4. Form soal: Jawaban salah 1/2/3 menjadi Jawaban A/B/C. Tata letak grid 2x2:
   [Jawaban benar] [Jawaban A] / [Jawaban B] [Jawaban C]. Kelas, Level, Kategori sejajar satu baris.
   Nama kolom database tidak diubah (tidak perlu migrasi).

## Perbaikan lanjutan
Halaman Masuk (/masuk) kini memuat nama, asal sekolah, kelas (angka 1-6), dan avatar. Data itu disimpan ke profil saat login
berhasil. Akun admin tidak wajib mengisinya.

# Perbaikan: Unknown column 'kelas' in 'order clause' (/admin/soal)

## Penyebab
Halaman Kelola Soal (`AdminSoalController@index`) mengurutkan dengan `orderBy('kelas')`,
tetapi tabel `soal` di database MySQL **belum punya kolom `kelas`**.

Kolom `kelas` ditambahkan ke file migration `create_soal_table` setelah tabel itu
terlanjur dibuat. Laravel mencatat migration yang sudah jalan dan tidak
menjalankannya lagi, sehingga `php artisan migrate` berkata "Nothing to migrate"
sementara tabelnya tetap versi lama. Kodenya benar, skema database yang tertinggal.

## Perbaikan
- `database/migrations/2026_11_17_000001_tambah_kolom_kelas_pada_soal_table.php`
  menambahkan kolom `kelas` ke tabel `soal` bila belum ada. Soal lama diberi
  kelas 6 (soal bawaan lama = SoalSeeder kelas 6). Data tidak dihapus.
- `database/migrations/2026_11_17_000002_lengkapi_kolom_profil_pada_users_table.php`
  pengaman yang sama untuk tabel `users` (kelas, sekolah, avatar, role, skor,
  level_terbuka), karena migration-nya juga pernah diedit setelah dijalankan.

## Cara memasang (paling mudah: klik perbaiki-database.bat)
1. Start MySQL (XAMPP), lalu di folder proyek jalankan:
       php artisan migrate --seed
   (atau cukup klik `jalankan.bat`, yang sudah menjalankan perintah itu)
2. Buka kembali http://127.0.0.1:8000/admin/soal

Seeder memakai `firstOrCreate`, jadi soal tidak akan terduplikasi.

## Alternatif (data soal boleh hilang)
    php artisan migrate:fresh --seed

## Pemulihan otomatis (lingkungan local)
`AppServiceProvider` kini memeriksa kolom `kelas` saat halaman dibuka (hanya bila
APP_ENV=local). Jika masih kurang, migration tertunda dijalankan otomatis.
Untuk produksi, tetap jalankan `php artisan migrate --force` secara manual.

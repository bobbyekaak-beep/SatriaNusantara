# Satria Nusantara – Panduan Pasang & Presentasi (Responsi 1 Pemrograman Web I)

## 1. Cara memasang (timpa file lama)
1. Ekstrak zip ini **ke folder induk** proyek lama (folder `satria-nusantara/` yang sama) lalu pilih *Replace/Timpa*.
2. Buat database kosong **`satria_nusantara`** di MySQL (XAMPP/Laragon → phpMyAdmin → New).
3. Cek bagian DB di `.env` (default: user `root`, password kosong). `APP_KEY` lama Anda tetap dipertahankan.
4. Jalankan di terminal folder proyek:
   ```
   php artisan config:clear
   php artisan migrate --seed
   php artisan serve
   ```
5. Buka http://127.0.0.1:8000

> Tidak mau MySQL? Ubah `DB_CONNECTION=sqlite` di `.env`, lalu jalankan `php artisan migrate --seed` (rubrik menyebut MySQL/PostgreSQL, jadi MySQL lebih aman).
> File lama `app/Http/Controllers/MasukController.php` sudah tidak dipakai (digantikan `AuthController`), boleh dihapus.

## 2. Akun demo
| Role | Email | Password |
|---|---|---|
| Admin | admin@satria.test | admin123 |
| User | rafi@satria.test / rafi123, dinda@satria.test / dinda123, bima@satria.test / bima123 | (lihat AkunSeeder) |

## 3. Bahan presentasi (poin 1)
- **Latar belakang & tujuan:** game kuis edukasi budaya nusantara bertema Gatotkaca vs Cakil, supaya pelajar mengenal pakaian adat, rumah adat, tarian, alat musik, dan kuliner sambil bermain.
- **Batasan sistem:** web game 3 level (10 soal per level, 2 soal per kategori); pemain wajib login untuk bermain; skor hanya bertambah bila semua jawaban benar (naik level).
- **Role user:** **Tamu** (lihat beranda, panduan, peringkat, daftar/masuk) · **User/Pemain** (main, perlengkapan, pengaturan profil, hapus akun) · **Admin** (semua hak user + kelola soal & pemain di `/admin/*`).
- **Alur kerja:** Daftar/Masuk → Beranda → Main → pilih level → jawab 10 soal → hasil & skor tersimpan ke database → papan peringkat & perlengkapan Gatotkaca ikut berubah.

## 4. Peta rubrik → file yang ditunjukkan
| Rubrik | Tunjukkan |
|---|---|
| **Konfigurasi database (20)** | `.env` (baris `DB_*`), `config/database.php` |
| **Migration** | `database/migrations/2026_11_10_000001_…users`, `…000002_create_soal_table`, `…000003_create_riwayat_skor_table`; jalankan `php artisan migrate:status` |
| **MVC** | **Model** `app/Models/Soal.php` → **Controller** `app/Http/Controllers/Admin/AdminSoalController.php` (`show`) → **View** `resources/views/admin/soal/show.blade.php` (buka `/admin/soal/{id}`, atau tombol Detail di Kelola Soal) |
| **CRUD (25)** | **Create:** `AuthController@daftar`, `Admin/AdminSoalController@store`, `SkorController@store` · **Read:** `PeringkatController`, `AdminSoalController@index` · **Update:** `PengaturanController@updateProfil`, `AdminSoalController@update` · **Delete:** `PengaturanController@hapusAkun`, `AdminSoalController@destroy`, `AdminPemainController@destroy`. Tunjukkan perubahannya di phpMyAdmin (tabel `users`, `soal`, `riwayat_skor`). |
| **Validasi (15)** | `app/Http/Requests/SoalRequest.php` (required, min, max, different), `AuthController@daftar` (required, max, email, unique, min, confirmed), pesan Indonesia di `app/Support/Pesan.php`. Demo: kirim form kosong / email salah / email sudah dipakai / jawaban salah sama dengan jawaban benar. |
| **Middleware (15)** | `bootstrap/app.php` (alias `admin`, redirect guest), `app/Http/Middleware/AdminOnly.php`, `routes/web.php` (grup `guest`, `auth`, `auth + admin`). Demo: tamu buka `/main` → dialihkan ke login; user buka `/admin/soal` → **403**; admin → berhasil. |

## 5. Skenario demo (±5 menit)
1. **Tamu:** buka `/` → klik *Main* → dialihkan ke `/masuk` dengan notifikasi (middleware `auth`). Coba `/admin/soal` → dialihkan.
2. **Daftar** dengan data salah (kosong, email salah, password beda) → tampil pesan validasi. Lalu daftar benar → masuk otomatis (**Create**).
3. **Main** satu level sampai selesai → cek tabel `riwayat_skor` & kolom `skor` di `users` → buka **Papan Peringkat** (**Read**).
4. **Pengaturan** → ubah nama/avatar (**Update**) → cek di phpMyAdmin.
5. **Login admin** → *Kelola Soal*: tambah soal (**Create**), ubah (**Update**), hapus (**Delete**); coba simpan soal dengan form tidak valid.
6. **Login user** → buka `/admin/soal` → **403 Akses Ditolak** (middleware role).
7. Tunjukkan kode: `.env`, migration, `AdminSoalController` + `Soal` + `admin/soal/show.blade.php`, `AdminOnly`, `SoalRequest`.

## 6. Catatan teknis
- Game (`public/js/duel.js`) kini memakai soal dari tabel `soal` bila tiap kategori di tiap level punya **minimal 2 soal**; jika kurang, otomatis memakai soal bawaan (halaman admin menampilkan peringatan).
- Hasil tiap level dikirim ke server lewat `POST /skor` (dilindungi `auth` + CSRF + validasi), lalu skor total, level terbuka, perlengkapan, dan peringkat dibaca dari database.
- Data pemain tidak lagi memakai `localStorage` sebagai sumber utama; `localStorage` hanya cache state animasi game dan disinkronkan dari database saat membuka beranda/main.

## 7. Pemulihan database (akun & 180 soal hilang)
- Klik `perbaiki-database.bat` (atau jalankan `php artisan satria:pulihkan`). Tidak menghapus data: membuat database bila belum ada, menjalankan migration, memulihkan admin + 3 pemain demo, dan memasukkan 180 soal (kelas 1-6 x level 1-3 x 10 soal). Hasilnya dilaporkan dalam tabel.
- `reset-database.bat` = `migrate:fresh --seed` (menghapus semua data lalu mengisi ulang). Pakai hanya bila skema rusak parah.
- Sesi dan cache kini memakai `file` (`SESSION_DRIVER=file`, `CACHE_STORE=file`), jadi halaman tetap terbuka walau tabel `sessions` hilang.
- Saat APP_ENV=local, bila tidak ada akun admin atau tabel soal kosong, data dipulihkan otomatis ketika halaman dibuka.
- `AkunSeeder` tidak lagi menimpa skor pemain demo yang sudah ada; hanya akun admin yang dipaksa kembali ke `admin123`.
- Akun: admin@satria.test / admin123; rafi@satria.test / rafi123; dinda@satria.test / dinda123; bima@satria.test / bima123.

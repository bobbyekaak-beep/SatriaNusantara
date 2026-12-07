# Perbaikan sesuai Lembar 14 (Arsitek Data)

## Yang diubah
| Berkas | Perubahan |
|---|---|
| `database/migrations/..._create_soal_table.php` | `opsi_a`-`opsi_d` string(100); `jawaban_benar` string(1) berisi A/B/C/D |
| `app/Http/Requests/SoalRequest.php` | Aturan mengikuti lembar: pertanyaan max:255, opsi max:100, `jawaban_benar` in:A,B,C,D, kelas integer min:1 max:6; pesan kustom per opsi (`opsi_a.required`, dst.) |
| `resources/views/admin/soal/form.blade.php` | Empat input opsi + dropdown kunci jawaban (A-D) |
| `resources/views/admin/soal/index.blade.php` | Kolom jawaban benar tampil "B. teks" |
| `app/Models/Soal.php` | Kolom baru, `teks_benar`, `teks_pengecoh`, `susunOpsi()`; `untukGame()` tetap menghasilkan format lama |
| `app/Http/Controllers/KuisController.php` | Memakai `teks_benar` dan `teks_pengecoh` |
| `database/seeders/*` | Memakai `Soal::susunOpsi()` (kunci diputar A-D) |
| `app/Support/Pesan.php` | Nama atribut `opsi_a`-`opsi_d`, pesan `kelas.min`/`kelas.max` |
| `tests/Feature/SoalValidasiTest.php` | Menguji 4 skenario Lembar 14, batas panjang, Create dan Read |
| `perbaiki-database.bat` | Memakai `migrate:fresh --seed` |

## Cara memasang
Jalankan `php artisan migrate:fresh --seed` (data lama dihapus, skema dibuat ulang), lalu `php artisan serve`.
Pengujian: `php vendor/bin/phpunit`.

<div align="center">

<img src="public/img/banner.png" alt="Banner Satria Nusantara" width="720">

# 🛡️ Satria Nusantara

**Game kuis edukasi budaya Indonesia: bantu Gatotkaca mengalahkan Cakil lewat pengetahuanmu tentang nusantara.**

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Game%20Engine-F7DF1E?logo=javascript&logoColor=black)
![Bootstrap](https://img.shields.io/badge/Bootstrap-UI-7952B3?logo=bootstrap&logoColor=white)
![Status](https://img.shields.io/badge/Status-Aktif-brightgreen)

</div>

---

## 📖 Tentang Proyek

**Satria Nusantara** adalah web game edukasi yang mengajak pelajar mengenal kekayaan budaya Indonesia sambil bermain. Pemain berperan membantu **Gatotkaca**, satria dari dunia pewayangan, melawan **Cakil** dalam duel yang dimenangkan lewat jawaban benar.

Setiap soal yang dijawab dengan benar menguatkan perlengkapan Gatotkaca. Semakin banyak yang benar, semakin kuat ia di arena. Belajar jadi terasa seperti bermain, bukan seperti mengerjakan latihan soal.

## ✨ Fitur Utama

| Fitur | Penjelasan |
|---|---|
| 🎮 **Duel interaktif** | Animasi pertarungan Gatotkaca vs Cakil yang bereaksi terhadap jawaban pemain |
| 📚 **180 soal bawaan** | Kelas 1 sampai 6, masing-masing 3 level, 10 soal per level |
| 🧭 **5 kategori budaya** | Pakaian adat, rumah adat, tarian daerah, alat musik, dan kuliner nusantara |
| 🪖 **Perlengkapan Gatotkaca** | Caping Basunanda, Kotang Antakusuma, Tinju, Terompah Padakacarma, dan Kesaktian terbang |
| 🏆 **Papan peringkat** | Skor tiap pemain tersimpan di database dan bisa dilihat siapa saja |
| 🔐 **Login & role** | Tiga peran: Tamu, Pemain, dan Admin dengan hak akses berbeda |
| 🛠️ **Panel admin** | Admin dapat menambah, mengubah, melihat, dan menghapus soal serta mengelola pemain |
| 🎨 **Kustomisasi profil** | 8 pilihan avatar, asal sekolah, dan kelas |

## 🎯 Cara Bermain

1. Daftar atau masuk, lalu buka menu **Main**.
2. Pilih salah satu babak di peta. Tiap babak mewakili satu kategori budaya.
3. Jawab 10 soal per level sebelum waktu habis.
4. Jawaban benar menguatkan perlengkapan Gatotkaca.
5. Skor bertambah bila semua jawaban benar dan level berikutnya terbuka.
6. Kumpulkan skor setinggi mungkin untuk naik di papan peringkat.

## 👥 Hak Akses

| Peran | Yang bisa dilakukan |
|---|---|
| **Tamu** | Melihat beranda, panduan, dan peringkat, serta mendaftar atau masuk |
| **Pemain** | Semua hak tamu, ditambah bermain, melihat perlengkapan, mengubah profil, dan menghapus akun |
| **Admin** | Semua hak pemain, ditambah mengelola soal dan pemain di `/admin/*` |

## 🧰 Teknologi

- **Backend:** Laravel 12 (PHP 8.2+)
- **Database:** MySQL (SQLite juga bisa dipakai untuk uji coba)
- **Frontend:** Blade, Bootstrap, CSS dan JavaScript murni untuk mesin game
- **Aset build:** Vite dan Tailwind CSS
- **Pengujian:** PHPUnit

## 🚀 Cara Menjalankan

### Syarat

- PHP 8.2 atau lebih baru
- Composer
- Node.js dan npm
- MySQL (misalnya lewat XAMPP atau Laragon)

### Langkah instalasi

```bash
# 1. Clone repository
git clone https://github.com/YOUR_USERNAME/satria-nusantara.git
cd satria-nusantara

# 2. Pasang dependensi
composer install
npm install

# 3. Salin file konfigurasi, lalu buat kunci aplikasi
cp .env.example .env
php artisan key:generate
```

Buat database kosong bernama `satria_nusantara` lewat phpMyAdmin atau terminal MySQL, lalu cek bagian `DB_*` di file `.env`. Bawaannya memakai user `root` dengan password kosong. Sesuaikan jika MySQL Anda berbeda.

```bash
# 4. Buat tabel dan isi data awal (akun demo + 180 soal)
php artisan migrate --seed

# 5. Jalankan server
php artisan serve
```

Buka **http://127.0.0.1:8000** di browser.

> 💡 **Pengguna Windows (XAMPP):** cukup klik dua kali `jalankan.bat`. Skrip ini membuat database, menjalankan migration, lalu menyalakan server.

## 🔑 Akun Demo

Akun berikut dibuat otomatis oleh `AkunSeeder` untuk keperluan uji coba **di komputer lokal**.

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@satria.test` | `admin123` |
| Pemain | `rafi@satria.test` | `rafi123` |
| Pemain | `dinda@satria.test` | `dinda123` |
| Pemain | `bima@satria.test` | `bima123` |

> ⚠️ Ganti atau hapus akun demo ini sebelum aplikasi dipasang di server yang bisa diakses publik.

## 🗂️ Struktur Proyek

```
satria-nusantara/
├── app/
│   ├── Console/Commands/     # Perintah artisan satria:pulihkan
│   ├── Http/
│   │   ├── Controllers/      # Auth, Skor, Peringkat, Pengaturan, dan Admin/
│   │   ├── Middleware/       # AdminOnly (pembatas akses admin)
│   │   └── Requests/         # SoalRequest (validasi form soal)
│   ├── Models/               # User, Soal, RiwayatSkor
│   └── Support/Pesan.php     # Pesan validasi berbahasa Indonesia
├── database/
│   ├── migrations/           # Skema tabel users, soal, riwayat_skor
│   └── seeders/              # Akun demo dan 180 soal
├── public/
│   ├── css/ js/              # Gaya dan mesin game (duel.js, petir.js, nine.js)
│   └── img/                  # Aset gambar karakter, perlengkapan, dan antarmuka
├── resources/views/          # Tampilan Blade (pemain dan admin)
├── routes/web.php            # Seluruh rute aplikasi
├── tests/                    # Pengujian akses role dan validasi
└── *.bat                     # Skrip bantu untuk pengguna Windows
```

## 🗄️ Rancangan Database

| Tabel | Isi |
|---|---|
| `users` | Data akun, profil (sekolah, kelas, avatar), role, skor total, dan level terbuka |
| `soal` | Pertanyaan, empat opsi jawaban, kunci jawaban, penjelasan, kelas, level, dan kategori |
| `riwayat_skor` | Catatan hasil tiap level yang pernah dimainkan pemain |

## 🛡️ Keamanan & Validasi

- Halaman yang butuh login dilindungi middleware `auth`, sedangkan halaman admin dilindungi `auth` dan `admin`.
- Pemain yang membuka URL admin menerima **403 Akses Ditolak**.
- Semua form divalidasi di server dengan pesan berbahasa Indonesia.
- Pengiriman skor dari game dilindungi token CSRF dan validasi rentang nilai.
- Kolom kelas hanya menerima angka 1 sampai 6.

## 🧪 Menjalankan Tes

```bash
php artisan test
```

## 🩹 Pemulihan Data (Windows)

| Skrip | Fungsi |
|---|---|
| `perbaiki-database.bat` | Memulihkan skema, akun demo, dan 180 soal **tanpa menghapus data** |
| `reset-database.bat` | Membuat ulang semua tabel dan **menghapus seluruh data lama** |
| `bersihkan-database-rusak.bat` | Menghapus dan membuat ulang database yang rusak |

Perintah yang setara tanpa skrip: `php artisan satria:pulihkan`

## 🤝 Kontribusi

Saran dan perbaikan sangat diterima. Silakan buat *issue* atau ajukan *pull request*, misalnya untuk menambah soal, kategori budaya baru, atau aset karakter.

## 📜 Lisensi

Dibuat untuk keperluan pembelajaran. Kerangka aplikasi memakai [Laravel](https://laravel.com) yang berlisensi [MIT](https://opensource.org/licenses/MIT).

---

<div align="center">

**Lestarikan budaya, mulai dari bermain.** 🇮🇩

</div>

@echo off
title Bersihkan database rusak Satria Nusantara
cd /d "%~dp0"

set PHP=php
if exist C:\xampp\php\php.exe set PHP=C:\xampp\php\php.exe

set MYSQL=
if exist C:\xampp\mysql\bin\mysql.exe set MYSQL=C:\xampp\mysql\bin\mysql.exe

if not defined MYSQL (
    echo mysql.exe tidak ditemukan di C:\xampp\mysql\bin. Lihat langkah manual di chat.
    pause
    exit /b 1
)

echo Pastikan MySQL di XAMPP sudah Start.
echo Database satria_nusantara akan DIHAPUS dan dibuat ulang (isinya memang sudah rusak/kosong).
choice /m "Lanjutkan"
if errorlevel 2 exit /b 0

"%MYSQL%" -u root -e "DROP DATABASE IF EXISTS satria_nusantara"
if errorlevel 1 (
    echo.
    echo GAGAL menghapus database. Ikuti langkah manual: stop MySQL, hapus folder
    echo C:\xampp\mysql\data\satria_nusantara, start MySQL, lalu jalankan file ini lagi.
    pause
    exit /b 1
)
"%MYSQL%" -u root -e "CREATE DATABASE satria_nusantara CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci"

"%PHP%" artisan optimize:clear
"%PHP%" artisan migrate --force
"%PHP%" artisan satria:pulihkan

echo.
echo Selesai. Jalankan jalankan.bat lalu masuk dengan admin@satria.test / admin123
pause

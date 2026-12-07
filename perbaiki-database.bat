@echo off
title Pulihkan database Satria Nusantara
cd /d "%~dp0"

set PHP=php
if exist C:\xampp\php\php.exe set PHP=C:\xampp\php\php.exe

set MYSQL=
if exist C:\xampp\mysql\bin\mysql.exe set MYSQL=C:\xampp\mysql\bin\mysql.exe

echo Pastikan MySQL di XAMPP sudah Start. Skrip ini TIDAK menghapus data.
echo.

echo [1/3] Membuat database satria_nusantara (jika belum ada)...
if defined MYSQL (
    "%MYSQL%" -u root -e "CREATE DATABASE IF NOT EXISTS satria_nusantara CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci"
) else (
    echo      mysql.exe tidak ditemukan, lewati. Buat database satria_nusantara lewat phpMyAdmin.
)

echo.
echo [2/3] Membersihkan cache...
"%PHP%" artisan optimize:clear

echo.
echo [3/3] Memulihkan skema, akun admin/pemain, dan 180 soal...
"%PHP%" artisan satria:pulihkan

echo.
echo Selesai. Jalankan jalankan.bat lalu buka http://127.0.0.1:8000/masuk
pause

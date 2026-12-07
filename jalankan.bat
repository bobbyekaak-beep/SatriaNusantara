@echo off
title Satria Nusantara
cd /d "%~dp0"

set PHP=php
if exist C:\xampp\php\php.exe set PHP=C:\xampp\php\php.exe

set MYSQL=
if exist C:\xampp\mysql\bin\mysql.exe set MYSQL=C:\xampp\mysql\bin\mysql.exe

echo [1/4] Membuat database satria_nusantara (jika belum ada)...
if defined MYSQL (
    "%MYSQL%" -u root -e "CREATE DATABASE IF NOT EXISTS satria_nusantara CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci"
) else (
    echo      mysql.exe tidak ditemukan, lewati. Buat database satria_nusantara lewat phpMyAdmin.
)

echo [2/4] Membersihkan cache konfigurasi...
"%PHP%" artisan config:clear

echo [3/4] Migration...
"%PHP%" artisan migrate
if errorlevel 1 (
    echo.
    echo GAGAL migrate. Pastikan MySQL di XAMPP sudah Start dan pengaturan DB di .env benar.
    pause
    exit /b 1
)

echo [4/4] Menjalankan server di http://127.0.0.1:8000  (tekan Ctrl+C untuk berhenti)
"%PHP%" artisan serve
pause

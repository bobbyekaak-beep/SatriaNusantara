@echo off
title RESET database Satria Nusantara
cd /d "%~dp0"

set PHP=php
if exist C:\xampp\php\php.exe set PHP=C:\xampp\php\php.exe

echo PERINGATAN: semua tabel dibuat ulang dan SEMUA data lama (akun, skor, soal) dihapus.
echo Setelah itu admin, pemain demo, dan 180 soal bawaan dimasukkan lagi.
echo.
choice /m "Lanjutkan"
if errorlevel 2 exit /b 0

"%PHP%" artisan optimize:clear
"%PHP%" artisan migrate:fresh --force --seed
"%PHP%" artisan satria:pulihkan
pause

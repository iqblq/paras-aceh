@echo off
setlocal EnableDelayedExpansion
title SI-PANTAS - Push Cepat ke 3 Repository GitHub
color 0A

cd /d "%~dp0"
if not exist ".git" (
    echo [ERROR] Folder ini belum terhubung ke Git: "%~dp0"
    pause
    exit /b 1
)

echo =====================================================================
echo   SI-PANTAS - PUSH CEPAT KE 3 GITHUB ^(origin, office, sipantas^)
echo =====================================================================
echo Folder: %CD%
echo.

:: Jika ada perubahan di folder resources/, build aset Vite otomatis agar Vercel up-to-date
set "RES_CHANGED="
for /f "delims=" %%i in ('git status --porcelain -- resources') do set "RES_CHANGED=1"
if defined RES_CHANGED (
    if exist "node_modules" (
        echo [Build] Terdeteksi perubahan di resources/, menjalankan npm run build...
        call npm run build
        if errorlevel 1 goto :fail
        echo.
    )
)

echo [Cek Status Perubahan]
git status -s
echo.

set "HAS_CHANGES="
for /f "delims=" %%i in ('git status --porcelain') do set "HAS_CHANGES=1"

if defined HAS_CHANGES (
    set "COMMIT_MSG=%~1"
    if "!COMMIT_MSG!"=="" (
        for /f %%t in ('powershell -NoProfile -Command "Get-Date -Format yyyy-MM-dd_HH:mm"') do set "NOW_TS=%%t"
        set /p "COMMIT_MSG=Pesan commit [Enter = Update cepat !NOW_TS!]: "
        if "!COMMIT_MSG!"=="" set "COMMIT_MSG=Update cepat !NOW_TS!"
    )

    echo.
    echo [0/3] Staging ^& Commit: "!COMMIT_MSG!"
    git add -A
    if errorlevel 1 goto :fail

    git commit -m "!COMMIT_MSG!"
    if errorlevel 1 goto :fail
) else (
    echo Tidak ada perubahan baru untuk di-commit. Lanjut push commit terakhir...
)

echo.
echo [1/3] Push ke origin ^(iqblq/paras-aceh^)...
git push origin main
if errorlevel 1 goto :fail

echo.
echo [2/3] Push ke office ^(skkiDJPbAceh/paras-aceh^)...
git push office main
if errorlevel 1 goto :fail

echo.
echo [3/3] Push ke sipantas ^(skkiDJPbAceh/sipantas^)...
git push sipantas main
if errorlevel 1 goto :fail

echo.
echo =====================================================================
echo   SUKSES! Ketiga repository GitHub sudah update ke branch main.
echo   Vercel akan otomatis rebuild dalam 1-2 menit.
echo =====================================================================
echo.
if /i not "%~2"=="--nopause" pause
exit /b 0

:fail
echo.
echo =====================================================================
echo   [GAGAL] Proses berhenti karena ada error di atas.
echo   Periksa koneksi internet atau pesan error Git lalu coba lagi.
echo =====================================================================
echo.
if /i not "%~2"=="--nopause" pause
exit /b 1

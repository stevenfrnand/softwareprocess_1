@echo off
echo ==========================================
echo   INSTALASI APLIKASI CRUD LARAVEL
echo ==========================================
echo.

echo [1/5] Install dependency...
call composer install
if errorlevel 1 goto :error

echo.
echo [2/5] Generate APP KEY...
call php artisan key:generate

echo.
echo [3/5] Membuat file database SQLite...
if not exist "database\database.sqlite" (
    type nul > database\database.sqlite
    echo File database.sqlite berhasil dibuat.
) else (
    echo File database.sqlite sudah ada.
)

echo.
echo [4/5] Migrasi database & seeder...
call php artisan migrate --seed

echo.
echo [5/5] Menjalankan server...
echo.
echo Akses aplikasi di: http://127.0.0.1:8000
echo Tekan CTRL+C untuk停止服务器.
echo.
call php artisan serve
goto :eof

:error
echo.
echo Terjadi kesalahan saat instalasi!
exit /b 1

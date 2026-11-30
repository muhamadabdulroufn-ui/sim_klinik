@echo off
echo === Updating SIM Klinik ===
git pull origin feature/frontend-react
if errorlevel 1 goto :error

echo.
echo === Installing NPM dependencies ===
call npm install
if errorlevel 1 goto :error

echo.
echo === Building frontend assets ===
call npm run build
if errorlevel 1 goto :error

echo.
echo === Running database migrations ===
php artisan migrate --force
if errorlevel 1 goto :error

echo.
echo === Clearing view cache ===
php artisan view:clear

echo.
echo === Update selesai! ===
pause
exit /b 0

:error
echo.
echo [ERROR] Update gagal. Cek pesan error di atas.
pause
exit /b 1

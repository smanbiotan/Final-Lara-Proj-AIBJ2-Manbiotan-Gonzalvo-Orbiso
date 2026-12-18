@echo off
echo ============================================================
echo   Clinic Appointment IMS - Local Setup Script (Windows)
echo ============================================================
echo.
echo Make sure MySQL/MariaDB is running and database "clinic_appointment_ims" exists!
echo.

if not exist ".env" (
    echo Copying .env.example to .env ...
    copy .env.example .env
)

echo [1/4] Installing PHP dependencies (creates vendor/ folder)...
call composer install
if errorlevel 1 (
    echo ERROR: composer install failed. Make sure PHP 8.2+ and Composer are installed.
    pause
    exit /b 1
)

echo [2/4] Generating app key and running migrations + seeders...
call php artisan key:generate --ansi
call php artisan migrate --seed
if errorlevel 1 (
    echo ERROR: Database migration failed. Check DB settings in .env and ensure MySQL is running.
    pause
    exit /b 1
)

echo [3/4] Installing Node.js dependencies (creates node_modules/ folder)...
call npm install
if errorlevel 1 (
    echo ERROR: npm install failed. Make sure Node.js 18+ / 20+ is installed.
    pause
    exit /b 1
)

echo [4/4] Building frontend assets...
call npm run build

echo.
echo ============================================================
echo   Setup complete! Run: php artisan serve
echo   Then open: http://127.0.0.1:8000
echo   Admin Login: admin@clinic.local / Admin@12345
echo   Staff Login: staff@clinic.local / Staff@12345
echo ============================================================
pause

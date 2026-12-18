#!/usr/bin/env bash
set -e

echo "============================================================"
echo "  Clinic Appointment IMS - Local Setup Script (macOS/Linux)"
echo "============================================================"
echo "Ensure MySQL/MariaDB is running and database 'clinic_appointment_ims' exists."
echo

if [ ! -f ".env" ]; then
    cp .env.example .env
fi

echo "[1/4] Installing PHP dependencies (creates vendor/ folder)..."
composer install

echo "[2/4] Generating app key and running migrations + seeders..."
php artisan key:generate --ansi
php artisan migrate --seed

echo "[3/4] Installing Node.js dependencies (creates node_modules/ folder)..."
npm install

echo "[4/4] Building frontend assets..."
npm run build

echo
echo "============================================================"
echo "  Setup complete! Run: php artisan serve"
echo "  Then open: http://127.0.0.1:8000"
echo "  Admin Login: admin@clinic.local / Admin@12345"
echo "  Staff Login: staff@clinic.local / Staff@12345"
echo "============================================================"

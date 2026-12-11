#!/usr/bin/env bash
set -e

php artisan config:clear
php artisan view:clear

# Jalankan migrasi & seeder jika database sudah terhubung
php artisan migrate --force || true
php artisan db:seed --force || true

exec php artisan serve --host=0.0.0.0 --port=${PORT:-8080}
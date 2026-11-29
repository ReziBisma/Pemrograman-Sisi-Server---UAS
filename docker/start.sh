#!/bin/sh
set -e

echo "PHP yang dipakai: $(php -r 'echo PHP_VERSION;')"

if [ -z "$APP_KEY" ]; then
    echo "APP_KEY belum diisi di pengaturan Environment Render"
    exit 1
fi

# Apache mendengarkan di port yang diberikan Render
PORT="${PORT:-10000}"
sed -ri "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Buat tabel dari migrasi yang sudah ada
php artisan migrate --force

# Isi akun awal sekali saja (hanya jika RUN_SEED=true dan tabel users masih kosong)
if [ "${RUN_SEED:-false}" = "true" ]; then
    JUMLAH="$(php artisan tinker --execute='echo \App\Models\User::count();' 2>/dev/null | tail -n 1)"
    if [ "$JUMLAH" = "0" ]; then
        php artisan db:seed --class=UserSeeder --force
    fi
fi

php artisan package:discover --ansi
php artisan config:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
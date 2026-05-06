#!/bin/bash
set -e

# .env wajib ada — docker-compose membacanya via env_file: .env
# Tapi kita tetap buat fallback jika dijalankan manual tanpa docker-compose
if [ ! -f .env ]; then
    echo "⚠️  File .env tidak ditemukan, menyalin dari .env.example..."
    cp .env.example .env
fi

# Generate app key jika APP_KEY masih kosong
if [ -z "${APP_KEY}" ]; then
    echo "🔑 Generating APP_KEY..."
    php artisan key:generate --force
fi

# Buat file SQLite jika belum ada
if [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
fi

# Fix permission — harus setelah sqlite dibuat
chown -R www-data:www-data storage bootstrap/cache database/
chmod -R 775 storage bootstrap/cache
chmod 664 database/database.sqlite

# Jalankan migrasi
php artisan migrate --force

# Seed hanya jika tabel users masih kosong
USER_COUNT=$(php artisan tinker --execute="echo \App\Models\User::count();" 2>/dev/null | tail -1)
if [ "$USER_COUNT" = "0" ]; then
    php artisan db:seed --force
fi

# Clear & cache config untuk production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Buat symlink storage
php artisan storage:link --force || true

# Jalankan supervisord (PHP built-in server + queue worker)
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf

#!/bin/sh
# Buat symlink storage jika belum ada
if [ ! -L /app/public/storage ]; then
    php /app/artisan storage:link
fi
# Jalankan server PHP (sesuaikan dengan perintah yang biasa Anda gunakan)
php -S 0.0.0.0:8080 -t /app/public
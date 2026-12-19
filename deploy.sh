#!/usr/bin/env bash
set -euo pipefail

# ==============================================================================
# Script Update / Deploy Multi-Instance SIMRS FKRTL
# Jalankan dari root direktori proyek di server production:
#   ./deploy.sh [branch]
#
# Opsional (untuk shared hosting / cPanel dengan document root terpisah):
#   PUBLIC_HTML_DIR="$HOME/public_html" ./deploy.sh [branch]
# ==============================================================================

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$APP_DIR"

BRANCH="${1:-$(git rev-parse --abbrev-ref HEAD)}"
MAINTENANCE_ON=0

cleanup() {
    if [[ "$MAINTENANCE_ON" -eq 1 ]]; then
        echo ">> Mengakhiri mode maintenance..."
        php artisan up || true
    fi
}
trap cleanup EXIT

echo "============================================================"
echo "  Deploy SIMRS FKRTL (branch: $BRANCH)"
echo "============================================================"

if [[ ! -f ".env" ]]; then
    echo "ERROR: File .env tidak ditemukan. Jalankan 'php artisan simrs:install' terlebih dahulu."
    exit 1
fi

echo ">> Mengaktifkan mode maintenance..."
php artisan down --retry=60
MAINTENANCE_ON=1

echo ">> Mengambil pembaruan kode dari Git ($BRANCH)..."
git fetch origin "$BRANCH"
git pull --ff-only origin "$BRANCH"

echo ">> Menginstal dependensi Composer (production)..."
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction --ignore-platform-req=php

echo ">> Menjalankan migrasi database..."
php artisan migrate --force

if [[ -n "${PUBLIC_HTML_DIR:-}" ]]; then
    echo ">> Menyinkronkan aset public ke ${PUBLIC_HTML_DIR}..."
    rsync -av --exclude='index.php' --exclude='storage' "$APP_DIR/public/" "$PUBLIC_HTML_DIR/"

    if [[ ! -e "${PUBLIC_HTML_DIR}/storage" ]]; then
        echo ">> Membuat symlink storage di ${PUBLIC_HTML_DIR}..."
        ln -s "$APP_DIR/storage/app/public" "${PUBLIC_HTML_DIR}/storage"
    fi
fi

if [[ ! -e "public/storage" ]]; then
    echo ">> Membuat symlink storage..."
    php artisan storage:link
fi

echo ">> Membersihkan dan membangun ulang cache Laravel..."
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo ">> Mengirim sinyal restart ke queue worker..."
php artisan queue:restart || true

echo ">> Menonaktifkan mode maintenance..."
php artisan up
MAINTENANCE_ON=0

echo "============================================================"
echo "  Deploy selesai!"
echo "============================================================"

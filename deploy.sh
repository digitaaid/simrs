#!/usr/bin/env bash
set -euo pipefail

# ==============================================================================
# Script Update / Deploy Multi-Instance SIMRS FKRTL
# Jalankan dari root direktori proyek di server production:
#   ./deploy.sh [branch]
#
# Opsional (untuk shared hosting / cPanel dengan document root terpisah):
#   PUBLIC_HTML_DIR="$HOME/public_html" ./deploy.sh [branch]
# Opsional (lewati build Vite jika aset sudah di-build di CI / lokal):
#   SKIP_NPM=1 ./deploy.sh [branch]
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
if php -r 'exit(function_exists("proc_open") ? 0 : 1);'; then
    composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction --ignore-platform-req=php
else
    echo "   (proc_open nonaktif — menjalankan composer dengan --no-scripts)"
    composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction --no-scripts --ignore-platform-req=php
    php artisan package:discover --ansi
fi

echo ">> Menjalankan migrasi database..."
php artisan migrate --force

if [[ "${SKIP_NPM:-0}" != "1" ]] && [[ -f "package.json" ]]; then
    if command -v npm >/dev/null 2>&1; then
        echo ">> Membangun aset frontend (npm ci && npm run build)..."
        if [[ -f "package-lock.json" ]]; then
            npm ci
        else
            npm install
        fi
        npm run build
    else
        echo "   (npm tidak tersedia — melewati build frontend, pastikan public/build sudah terbaru)"
    fi
fi

if [[ -n "${PUBLIC_HTML_DIR:-}" ]]; then
    echo ">> Menyinkronkan aset public ke ${PUBLIC_HTML_DIR}..."
    if command -v rsync >/dev/null 2>&1; then
        rsync -av --exclude='index.php' --exclude='storage' "$APP_DIR/public/" "$PUBLIC_HTML_DIR/"
    else
        echo "   (rsync tidak tersedia — menyalin menggunakan cp)"
        mkdir -p "$PUBLIC_HTML_DIR"
        if [[ -d "$APP_DIR/public/build" ]]; then
            rm -rf "${PUBLIC_HTML_DIR}/build"
            cp -r "$APP_DIR/public/build" "${PUBLIC_HTML_DIR}/build"
        fi
        for item in "$APP_DIR/public/"* "$APP_DIR/public/".[!.]*; do
            [[ -e "$item" ]] || continue
            base="$(basename "$item")"
            [[ "$base" == "index.php" || "$base" == "storage" || "$base" == "build" ]] && continue
            rm -rf "${PUBLIC_HTML_DIR}/${base}"
            cp -r "$item" "${PUBLIC_HTML_DIR}/${base}"
        done
    fi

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

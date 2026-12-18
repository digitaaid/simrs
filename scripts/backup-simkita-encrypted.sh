#!/usr/bin/env bash
set -euo pipefail
umask 077

# ==============================================================================
# Skrip Backup Harian Terenkripsi Database Produksi SIMRS / RME
# Pemenuhan Kontrol No. 15 SATUSEHAT (AES-256-CBC PBKDF2)
# ==============================================================================

BACKUP_DIR="${SIMKITA_BACKUP_DIR:-/var/backups/simrs}"
KEY_FILE="${SIMKITA_BACKUP_KEY_FILE:-/etc/simrs/backup.key}"
DB_NAME="${DB_DATABASE:-simrs_prod}"
DB_HOST="${DB_HOST:-127.0.0.1}"
DB_PORT="${DB_PORT:-3306}"
DB_USER="${DB_USERNAME:-simrs_backup}"
RETENTION_DAYS="${SIMKITA_BACKUP_RETENTION_DAYS:-90}"

TIMESTAMP="$(date +%Y%m%d_%H%M%S)"
BACKUP_FILE="${BACKUP_DIR}/simkita_${DB_NAME}_${TIMESTAMP}.sql.gz.enc"
CHECKSUM_FILE="${BACKUP_FILE}.sha256"

mkdir -p "${BACKUP_DIR}"
chmod 700 "${BACKUP_DIR}"

if [[ ! -f "${KEY_FILE}" ]]; then
    echo "ERROR: File kunci enkripsi backup tidak ditemukan di ${KEY_FILE}" >&2
    exit 1
fi

chmod 600 "${KEY_FILE}"

echo "[$(date -Iseconds)] Memulai backup terenkripsi AES-256-CBC untuk database ${DB_NAME}..."

mysqldump \
    --host="${DB_HOST}" \
    --port="${DB_PORT}" \
    --user="${DB_USER}" \
    --single-transaction \
    --routines \
    --triggers \
    --quick \
    "${DB_NAME}" \
  | gzip -9 \
  | openssl enc -aes-256-cbc -salt -pbkdf2 -iter 100000 -pass "file:${KEY_FILE}" -out "${BACKUP_FILE}"

chmod 600 "${BACKUP_FILE}"
sha256sum "${BACKUP_FILE}" > "${CHECKSUM_FILE}"
chmod 600 "${CHECKSUM_FILE}"

# Bersihkan arsip backup yang melewati masa retensi operasional
find "${BACKUP_DIR}" -maxdepth 1 -type f -name "simkita_*.sql.gz.enc*" -mtime "+${RETENTION_DAYS}" -delete

echo "[$(date -Iseconds)] Backup terenkripsi berhasil disimpan: ${BACKUP_FILE}"

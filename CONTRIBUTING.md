# Panduan Kontribusi (Contributing Guide)

Terima kasih telah berpartisipasi dalam pengembangan dan audit proyek **SIMRS**.

## Persiapan Lingkungan Lokal

1. Fork repository ini dan buat branch baru dari branch utama (`git checkout -b feat/nama-fitur` atau `fix/nama-perbaikan`).
2. Salin `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database lokal.
3. Install dependensi dan jalankan migrasi dengan data dummy:
   ```bash
   composer install
   npm install && npm run build
   php artisan key:generate
   php artisan migrate --seed
   ```

## Aturan Wajib Sebelum Mengirim Pull Request

1. **Zero Secrets & Zero PII:**
   - Jangan pernah melakukan commit file `.env`, kredensial bridging (BPJS, SATUSEHAT, E-Klaim), sertifikat/private key, dump database, atau data pasien nyata.
   - Jangan menambahkan nama fasilitas kesehatan/klien spesifik ke dalam skrip deploy, seeder, atau konfigurasi inti.
2. **Otorisasi & Audit Log:**
   - Setiap route, menu, atau aksi operasional baru wajib dilindungi permission (`spatie/laravel-permission`).
   - Perubahan data pada modul operasional/master wajib tercatat pada mekanisme `ActivityLog`.
3. **Kualitas Kode & Pengujian:**
   - Format kode PHP menggunakan Laravel Pint:
     ```bash
     vendor/bin/pint --dirty --format agent
     ```
   - Jalankan test terkait sebelum mengirim PR:
     ```bash
     php artisan test --compact
     ```

## Pelaporan Bug & Celah Keamanan

- Untuk bug fungsional biasa, buat Issue baru dengan langkah reproduksi yang jelas.
- Untuk temuan kerentanan keamanan, ikuti prosedur privat pada [SECURITY.md](SECURITY.md).

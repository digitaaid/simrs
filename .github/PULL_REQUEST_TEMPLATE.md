## Ringkasan Perubahan

Jelaskan perubahan yang dilakukan secara singkat dan jelas.

## Checklist Keamanan & Kepatuhan

- [ ] Tidak ada kredensial, API key, token, file `.env`, atau identitas klien spesifik yang ikut ter-commit.
- [ ] Tidak ada data pasien nyata (NIK, No. RM, SEP, diagnosa, dll.) di kode, screenshot, maupun test.
- [ ] Endpoint/komponen baru sudah dilindungi otorisasi (`spatie/laravel-permission`).
- [ ] Mutasi/akses data klinis sensitif sudah mempertimbangkan `ActivityLog`.
- [ ] `vendor/bin/pint --dirty --format agent` sudah dijalankan (untuk perubahan PHP).
- [ ] `php artisan test --compact` lulus.

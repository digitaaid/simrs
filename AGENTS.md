# Aturan Pengembangan Proyek SIMRS

Aturan inti ini berlaku untuk seluruh perubahan kode di proyek SIMRS. Detail domain dimuat *on-demand* melalui skill di `.agents/skills/` agar konteks tetap efisien.

## 0. Klarifikasi Instruksi & Sikap Kritis
- **Pahami konteks dulu, baru bertindak**: Sebelum mengerjakan fitur atau perubahan, periksa konteks yang relevan terlebih dahulu (file aktif, model/tabel, alur Livewire/Controller, dan dampaknya ke modul lain).
- **Proaktif bertanya & mengkritisi (jangan asal menurut)**: Jika instruksi masih ambigu, memiliki celah alur bisnis/data, berpotensi merusak modul terkait (stok, billing, klaim/BPJS, `ActivityLog`, permission), atau ada beberapa opsi implementasi yang sama-sama masuk akal, **wajib berhenti dan tanyakan kembali** beserta opsi dan konsekuensinya sebelum menulis kode. Jangan menebak atau membuat asumsi sepihak.
- **Sadar kapan menyarankan `/compact` & `/learn`**:
  - Sarankan **`/compact`** saat percakapan sudah panjang (banyak baca file/output terminal) atau saat berpindah ke topik/modul baru agar context window tetap ringan.
  - Sarankan **`/learn`** setelah user mengoreksi pendekatan agen atau setelah menyelesaikan setup/pola baru yang berulang agar disimpan permanen ke skill/aturan proyek.

## 1. Tech Stack
- **PHP**: 8.3+ / 8.6 (`declare(strict_types=1);` bila sesuai konvensi file terkait; selalu pakai `{}` untuk control structure, explicit return type & type hint).
- **Backend**: Laravel 13.x (`^13.0`), `spatie/laravel-permission` (`^6.25`), `barryvdh/laravel-dompdf`, `maatwebsite/excel`.
- **Frontend Utama**: Livewire 4.x (`^4.4`) + `jeroennoten/laravel-adminlte` 3.x (`^3.16`).
- **Frontend Sekunder (RILT)**: Inertia v3 + React (`resources/js/pages/`, `rilt.tsx`) — aktifkan skill `inertia-react-development` hanya saat menyentuh area ini.

## 2. Arsitektur, Keamanan & Integritas Data
- **Pemisahan Tugas**: Ekstrak logika bisnis kompleks (bridging BPJS, E-Klaim INACBG, SatuSehat, WhatsApp, stok/keuangan) ke `app/Services/` atau `app/Support/`. Gunakan Form Request untuk endpoint HTTP standar.
- **Database**: Selalu gunakan Eloquent / Query Builder dengan parameter binding, eager loading (`with()`) untuk mencegah N+1 query, dan **Migration** baru untuk perubahan skema.
- **Otorisasi (`spatie/laravel-permission`)**:
  - Batasi route di `routes/web.php` (`middleware(['can:...'])` / `PermissionMiddleware`) dan menu di `config/adminlte.php` (`'can' => ...`).
  - **Dilarang** menambah `Gate::define(...)` kustom di `AppServiceProvider.php` untuk role/permission modul (memicu *infinite recursion*).
  - Di PHP/Livewire, gunakan `$user->hasAnyPermission([...])`, `hasPermissionTo(...)`, atau `$this->authorize(...)`.
- **Privasi ERM & Audit Log**:
  - Jangan pernah me-log data sensitif pasien (NIK, No RM, SEP, diagnosa, CPPT, asesmen, penunjang) atau kredensial bridging ke log/console.
  - Setiap operasi DB (`create`, `update`, `delete`, `restore`) pada modul operasional/master wajib tercatat di `ActivityLog` (`spatie/laravel-activitylog` v5): gunakan trait `App\Models\Concerns\LogsSimrsActivity` pada model baru, atau panggil `activity($logName)->...->log($description)` bila memakai Query Builder/bulk query. Pastikan atribut sensitif pasien/kredensial tetap masuk `default_except_attributes` di `config/activitylog.php`.

## 3. Panduan Skill On-Demand (`.agents/skills/`)
Aktifkan skill yang relevan sebelum mulai mengedit agar tidak mengulang pola secara manual:
- **UI Blade / AdminLTE / Livewire View / Date Picker Indonesia / Toast UX**: baca `simrs-adminlte-ui`.
- **Modul ERM, Bridging, Otorisasi & ActivityLog**: baca `simrs-erm-activity`.
- **Backend Laravel (Controller, Model, Migration, Queue)**: baca `laravel-best-practices`.
- **Reaktivitas Livewire 4**: baca `livewire-development`.
- **Menulis/Review Test**: baca `testing-best-practices`.

## 4. Konvensi Tooling, Format & Testing
- Gunakan `php artisan make:... --no-interaction` untuk membuat file baru Laravel.
- Pada environment PHP 8.6, `composer require` memerlukan `--ignore-platform-req=php` karena constraint `phpoffice/phpspreadsheet` (`<8.5.0`).
- **Format PHP**: Setelah mengubah file PHP, jalankan `vendor/bin/pint --dirty --format agent` sebelum finalisasi.
- **Testing (PHPUnit) & Larangan Keras Operasi Destruktif Database**:
  - **DILARANG KERAS** menggunakan `RefreshDatabase`, `DatabaseMigrations`, `migrate:fresh`, `migrate:refresh`, `migrate:reset`, atau `db:wipe` baik dalam test maupun perintah terminal — sangat berbahaya karena `phpunit.xml` tidak memakai SQLite `:memory:` dan dapat menghapus seluruh data database lokal maupun live/production.
  - Gunakan `DatabaseTransactions` (atau rollback transaksi manual / mock) jika test menulis ke database, serta pastikan koneksi database test aman sebelum menjalankan test.
  - Buat test dengan `php artisan make:test --phpunit {Name}` (tanpa prefix direktori suite).
  - Dalam test, `User::factory()->create()` memerlukan `username` dan `phone` karena tidak memiliki default value di tabel `users`.
  - **Scope Test Ketat (Hemat Token)**: Untuk setiap fitur baru, halaman baru, atau perubahan kode, buat/perbarui dan jalankan test **hanya pada konteks halaman/fitur yang disentuh** (`php artisan test --compact <path_atau_--filter=...>`). **Jangan** menjalankan seluruh test suite (`php artisan test` tanpa filter/path) kecuali diminta eksplisit oleh pengguna.
- Jangan membuat file dokumentasi baru kecuali diminta eksplisit oleh pengguna.

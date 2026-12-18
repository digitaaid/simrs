---
name: simrs-erm-activity
description: >-
  Konvensi modul ERM/SIMRS, audit log database (spatie/laravel-activitylog & LogsSimrsActivity),
  otorisasi Spatie Permission, dan bridging eksternal (BPJS/SatuSehat/INACBG).
  Gunakan skill ini saat membuat atau mengubah model, controller, service,
  komponen Livewire ERM, pendaftaran, farmasi, kasir, klaim, atau migrasi SIMRS.
---

# Konvensi Modul ERM, Audit Log & Otorisasi SIMRS

## 1. Pemisahan Tugas & Service Layer
- Ekstrak logika bisnis kompleks (bridging BPJS VClaim/Antrian/Aplicares/Apotek, E-Klaim INACBG, SatuSehat, WhatsApp, kalkulasi stok/keuangan) ke **Service / Action class** di `app/Services/` atau `app/Support/`, bukan di Controller atau komponen Livewire.
- Gunakan **Form Request** untuk validasi endpoint HTTP standar.
- Struktur komponen Livewire 4: Class-based di `app/Livewire/<Modul>/` dengan view di `resources/views/livewire/`.

## 2. Keamanan Data Pasien & Jejak Audit (`ActivityLog`)
- **Dilarang** mencetak atau me-log data sensitif pasien (NIK, No RM, No SEP/BPJS, diagnosa, CPPT, asesmen medis/keperawatan, hasil penunjang) maupun kredensial bridging ke log aplikasi atau console browser.
- Pertahankan jejak audit (`pic`, `user`, `created_by`, `updated_by`) pada perubahan data ERM, pendaftaran, klaim/casemix, billing, dan farmasi.
- **Wajib Activity Log untuk Create/Update/Delete/Restore (`spatie/laravel-activitylog` v5)**:
  - Model baru pada modul operasional/master wajib menggunakan trait `App\Models\Concerns\LogsSimrsActivity` (dan tambahkan label modul di `LogsSimrsActivity::MODEL_LABELS`).
  - Model custom `App\Models\ActivityLog` otomatis mengisi `ip_address`, `user_agent`, `device`, `browser`, dan `platform`.
  - Pengecualian atribut sensitif ERM/kredensial diatur terpusat di `config/activitylog.php` (`default_except_attributes`); jangan pernah menghapus proteksi ini.
  - Jika memakai Query Builder, bulk update/delete, atau event non-model (Auth/API/MJKN/Security), panggil `activity($logName)->causedBy($user)->log($description)` (atau `->causedByAnonymous()`) tanpa menyertakan data sensitif pasien.
  - Catatan API Spatie v5: gunakan `dontLogEmptyChanges()` (bukan `dontSubmitEmptyLogs()`) dan kolom `attribute_changes` (bukan `properties['old']`).

## 3. Otorisasi (`spatie/laravel-permission`)
- Terapkan pembatasan akses route langsung di `routes/web.php` (`middleware(['can:<permission>'])` atau `\Spatie\Permission\Middleware\PermissionMiddleware::class . ':perm1|perm2'`).
- Atur visibilitas menu cukup di `config/adminlte.php` (`'can' => '<permission>'` atau array `['perm1', 'perm2']`).
- **Dilarang** menambahkan `Gate::define(...)` kustom untuk role/permission modul di `AppServiceProvider.php` (memicu *infinite recursion* jika memanggil `$user->can(...)` dengan nama yang sama).
- Di dalam komponen Livewire / kode PHP, gunakan helper Spatie langsung (`$user->hasAnyPermission([...])`, `hasPermissionTo(...)`, `hasAnyRole([...])`).

## 4. Database, Query & Migration
- Selalu gunakan Eloquent / Query Builder dengan parameter binding (dilarang raw SQL tanpa binding).
- Terapkan eager loading (`with()`) pada daftar pasien, kunjungan, antrian, ERM, dan transaksi untuk mencegah N+1 query.
- Perubahan skema database wajib melalui file **Migration** baru.

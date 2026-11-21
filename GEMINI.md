# Aturan Pengembangan Proyek SIMRS

Aturan ini berlaku untuk seluruh perubahan kode yang dibantu AI di dalam proyek SIMRS (`C:\laragon\www\simrs`).

## 1. Tech Stack & Referensi Resmi
- **PHP**: Minimal PHP 8.3+ dengan strict typing (`declare(strict_types=1);`) bila sesuai dengan konvensi file terkait.
- **Backend Framework**: Laravel 13.x — https://laravel.com/docs/13.x
- **Frontend Interaktif**: Livewire 4.x — https://livewire.laravel.com
- **Tema & Komponen UI**: `jeroennoten/laravel-adminlte` versi 3.x
  - Dokumentasi Resmi v3: https://jeroennoten.github.io/Laravel-AdminLTE/v3/
  - Referensi Komponen: https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Components-Categories

---

## 2. Konvensi Laravel 13
- **PHP 8 Attributes**: Gunakan attribute bawaan Laravel 13 pada Eloquent Model dan Queue/Job baru bila sesuai (misalnya `#[Table(...)]`, `#[Fillable([...])]`, `#[Hidden([...])]`, `#[Tries(...)]`, `#[MaxExceptions(...)]`), atau ikuti pola yang sudah ada pada model/job lama agar konsisten.
- **Arsitektur & Pemisahan Tugas**:
  - Jangan menumpuk logika bisnis kompleks di Controller atau komponen Livewire; ekstrak ke **Service / Action class**.
  - Gunakan **Form Request** untuk validasi endpoint HTTP standar.
- **Database & Query**:
  - Selalu gunakan Eloquent / Query Builder dengan parameter binding (dilarang raw SQL tanpa binding).
  - Terapkan eager loading (`with()`) untuk mencegah N+1 query, terutama pada daftar pasien, kunjungan, dan transaksi SIMRS.
  - Jangan mengubah struktur tabel secara langsung; setiap perubahan skema wajib melalui file **Migration** baru.
- **Testing**: Manfaatkan assertion properti langsung pada fake Laravel 13 (misalnya `Queue::assertPushed(..., [...])`) saat menulis unit/feature test.

---

## 3. Konvensi Livewire 4
- **Struktur Komponen**: Ikuti pola komponen Livewire 4 yang digunakan proyek (Single-File Components `.wire.php` di `resources/views/components/`, Multi-File Components, atau Class-based components).
- **Slots & Attributes**: Manfaatkan **native Blade-style slots dan component attributes** untuk membuat komponen UI yang reusable.
- **Optimasi Performa**:
  - Gunakan **Islands** untuk bagian halaman yang menjalankan query berat atau sering diperbarui agar render tetap terisolasi.
  - Manfaatkan direktif bawaan Livewire 4 seperti `@placeholder` (loading/skeleton), `@persist`, dan `wire:sort` sebelum menambahkan JavaScript kustom.
- **Keamanan Action**: Setiap public action Livewire yang membaca atau memodifikasi data sensitif SIMRS wajib melakukan validasi input dan pengecekan otorisasi (`$this->authorize(...)`).

---

## 4. Konvensi Tema Laravel-AdminLTE 3.x (`jeroennoten/laravel-adminlte`)
Mengacu pada dokumentasi resmi [Laravel-AdminLTE v3](https://jeroennoten.github.io/Laravel-AdminLTE/v3/) dan [Components Categories](https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Components-Categories):

### A. Struktur Layout & Blade Template
- Gunakan master layout bawaan `@extends('adminlte::page')` untuk halaman utama (atau `@extends('adminlte::auth.login')` dan varian auth bawaan untuk autentikasi).
- Manfaatkan section standar: `@section('title')`, `@section('content_header')`, `@section('content')`, `@section('css')`, dan `@section('js')` (atau `@push('css')` / `@push('js')`).
- Aktifkan plugin JS/CSS secara **per-halaman** menggunakan `@section('plugins.<NamaPlugin>', true)` (misalnya `@section('plugins.Datatables', true)`, `@section('plugins.Select2', true)`) daripada mengaktifkan semua plugin secara global.

### B. Konfigurasi (`config/adminlte.php`)
- **Menu & Otorisasi**: Definisikan navigasi sidebar/navbar di key `menu` dan manfaatkan `can` (Laravel Gate / Spatie Permission) serta `active` pattern untuk menandai menu aktif secara otomatis.
- **Layout & Tampilan**: Atur opsi layout (`layout_fixed_sidebar`, `layout_fixed_navbar`, `layout_dark_mode`, `sidebar_collapse`, dll.) melalui `config/adminlte.php`, bukan dengan memodifikasi file vendor.
- **Plugins**: Daftarkan plugin pihak ketiga (Select2, Datatables, SweetAlert2, dll.) di bagian `plugins` pada `config/adminlte.php` dengan `active => false` secara default bila hanya dipakai di halaman tertentu.

### C. Blade Components (`<x-adminlte-... />`)
Prioritaskan penggunaan Blade `<x-adminlte-... />` components bawaan `jeroennoten/laravel-adminlte` v3.x dibanding menulis markup HTML Bootstrap 4 / AdminLTE mentah:
1. **Forms Basic**:
   - `Input`, `InputGroup`, `Textarea`, `Select`, `Select2`, `Options` (radio/checkbox), `InputFile`, `Button`.
   - Contoh: `<x-adminlte-input>`, `<x-adminlte-input-group>`, `<x-adminlte-textarea>`, `<x-adminlte-select>`, `<x-adminlte-select2>`, `<x-adminlte-options>`, `<x-adminlte-input-file>`, `<x-adminlte-button>`.
2. **Forms Advanced** *(pastikan plugin terkait aktif di `config/adminlte.php` atau via `@section('plugins.<Nama>', true)`)*:
   - `DateRange`, `InputDate`, `InputColor`, `InputSlider`, `InputSwitch`, `InputFileKrajee`, `SelectBs`, `TextEditor`.
3. **Tools**:
   - `Datatables` (`<x-adminlte-datatable>`) dan `Modal` (`<x-adminlte-modal>`).
4. **Widgets**:
   - `Card` (`<x-adminlte-card>`), `InfoBox`, `SmallBox`, `Alert`, `Callout`, `ProgressBar`, `Timeline`, `DirectChat`, `ProfileWidget`.

### D. Integrasi AdminLTE + Livewire 4
- Saat menggunakan komponen berbasis plugin JS (seperti `Select2`, `DateRange`, `Datatables`, `TextEditor`, atau `Modal`) di dalam komponen Livewire 4, gunakan `wire:ignore` pada wrapper plugin bila diperlukan dan inisialisasi ulang melalui event/hook Livewire agar state JS tidak rusak saat DOM morphing.

---

## 5. Keamanan & Integritas Data SIMRS
- Jangan pernah mencetak atau me-log data sensitif pasien (NIK, nomor rekam medis, diagnosa, hasil lab) ke log aplikasi maupun console browser.
- Pertahankan jejak audit (`created_by`, `updated_by`, atau mekanisme activity log proyek) pada setiap perubahan data klinis, billing, dan farmasi.

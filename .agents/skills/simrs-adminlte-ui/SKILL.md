---
name: simrs-adminlte-ui
description: >-
  Panduan UI/UX SIMRS berbasis jeroennoten/laravel-adminlte 3.x, Livewire 4,
  dan Date Picker format Indonesia. Gunakan skill ini saat membuat atau
  mengubah halaman Blade, komponen Livewire view, form, modal, tabel data,
  filter tanggal Indonesia, atau notifikasi toast/validasi di proyek SIMRS.
---

# Panduan UI AdminLTE 3.x & Livewire 4 (SIMRS)

## 1. Struktur Layout & Plugin Halaman
- Gunakan `@extends('adminlte::page')` (atau `@extends('adminlte::auth.login')` untuk auth).
- Section standar: `@section('title')`, `@section('content_header')`, `@section('content')`, `@section('css')`, `@section('js')` (atau `@push('css')` / `@push('js')`).
- Aktifkan plugin JS/CSS **per-halaman** via `@section('plugins.<NamaPlugin>', true)` (mis. `Datatables`, `Select2`), bukan secara global di `config/adminlte.php` (biarkan `active => false` secara default).
- Atur opsi layout (`layout_fixed_sidebar`, `layout_fixed_navbar`, `layout_dark_mode`, `sidebar_collapse`) di `config/adminlte.php`, jangan ubah file vendor.

## 2. Blade Components (`<x-adminlte-... />`)
Prioritaskan komponen bawaan `jeroennoten/laravel-adminlte` v3.x dibanding HTML Bootstrap 4 mentah:
- **Forms Basic**: `<x-adminlte-input>`, `<x-adminlte-input-group>`, `<x-adminlte-textarea>`, `<x-adminlte-select>`, `<x-adminlte-select2>`, `<x-adminlte-options>`, `<x-adminlte-input-file>`, `<x-adminlte-button>`.
- **Forms Advanced** *(aktifkan plugin terkait dulu)*: `DateRange`, `InputDate`, `InputColor`, `InputSlider`, `InputSwitch`, `InputFileKrajee`, `SelectBs`, `TextEditor`.
- **Tools & Widgets**: `<x-adminlte-datatable>`, `<x-adminlte-modal>`, `<x-adminlte-card>`, `InfoBox`, `SmallBox`, `Alert`, `Callout`, `ProgressBar`, `Timeline`, `DirectChat`, `ProfileWidget`.
- **Komponen Internal Proyek**: Gunakan `<x-loading-overlay>`, `<x-flash-message>`, dan `<x-select2>` (kompatibel Livewire).

## 3. Integrasi AdminLTE + Livewire 4
- Bungkus elemen plugin JS (`Select2`, `DateRange`, `Datatables`, `TextEditor`, `Modal`) dengan `wire:ignore` bila perlu dan inisialisasi ulang lewat event/hook Livewire agar DOM morphing tidak merusak state JS.
- Manfaatkan `@placeholder`, `@persist`, `wire:sort`, dan Islands untuk query berat.

## 4. Gaya Desain & Kepadatan Visual
- **Skala & Tema**: Mode padat (`text-xs` pada body & konten, `sidebar-dark-primary`, `navbar-white navbar-light`, tanpa Google Fonts eksternal atau Tailwind CDN).
- **Ringkasan KPI**: Baris `<x-adminlte-small-box>` dalam grid `col-lg-3 col-6` dengan tema semantik (`primary`, `success`, `warning`, `danger`, `info`). Jika berfungsi sebagai filter cepat, tandai state aktif dengan `border border-<theme> rounded shadow-sm`.
- **Card Utama**: `<x-adminlte-card title="..." theme="secondary" icon="fas fa-...">`. Gunakan `toolsSlot` untuk badge loading (`wire:loading` + `badge-warning`), jumlah data (`badge-light`), dan tombol reset/aksi (`btn-xs` / `btn-tool`).
- **Form & Tombol**: Gunakan ukuran kompak (`igroup-size="sm"`, `input-group-sm`, `form-control-sm`, `btn-group-sm`, `btn-xs`), ikon FontAwesome 5 (`fas fa-...`), dan label `small font-weight-bold`.
- **Tabel Data**: Bungkus `.table-responsive`, gunakan `table table-sm table-hover table-bordered` + `<thead class="thead-light">`. Gunakan `badge` semantik Bootstrap untuk status, serta sediakan *empty state* (`alert-info`/`alert-warning` atau baris kosong `fas fa-inbox`) + tombol reset filter.
- **Bahasa**: Bahasa Indonesia ringkas sesuai terminologi SIMRS (No RM, SEP, DPJP, Kunjungan, Ranap, Rajal, IGD).
- **Referensi View Acuan**:
  - `resources/views/livewire/ranap/kunjungan-ranap.blade.php`
  - `resources/views/livewire/user/log-aktifitas.blade.php`

## 5. Standar UX & Umpan Balik Aksi
- **Tidak boleh silent failure**: Setiap aksi (simpan, ubah, hapus, kirim, sinkronisasi) wajib memberi notifikasi jelas (`success`, `error`/`warning`, `danger`).
- **Toast / Floating Alert**: Untuk form panjang atau modal, dispatch event Livewire (`$this->dispatch(...)`) untuk menampilkan toast (`Swal.fire` atau fallback Bootstrap floating alert pojok kanan atas) selain `flash(...)`.
- **Validasi Form Panjang**: Tangkap `ValidationException` bila perlu agar ringkasan error dikirim ke `flash(..., 'danger')` + toast, lalu auto-scroll dan fokus ke `.is-invalid` pertama.
- **Error Eksekusi & Anti Double-Submit**: Bungkus proses eksternal/DB dengan `try / catch (\Throwable $e)` (tanpa membocorkan data sensitif pasien) dan tambahkan `wire:loading.attr="disabled"` + indikator `wire:loading` pada tombol aksi.

## 6. Date Picker Format Indonesia
Jika membuat input tanggal ramah pengguna (tampilan `19 November 2026`, nilai terkirim `Y-m-d` untuk DB & BPJS VClaim), baca referensi lengkapnya di [date-picker-indonesia.md](./references/date-picker-indonesia.md).

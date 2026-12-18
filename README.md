# SIMRS (Sistem Informasi Manajemen Rumah Sakit)

Aplikasi **Sistem Informasi Manajemen Rumah Sakit (SIMRS)** berbasis web yang modern, reaktif, dan terintegrasi untuk mengelola alur pelayanan klinis, rekam medis elektronik (RME), farmasi, penunjang medis, keuangan/kasir, kepegawaian, serta bridger eksternal (**BPJS Kesehatan** & **SATUSEHAT Kemenkes RI**).

> 📖 **Buku Panduan Penggunaan & SOP Operasional:**  
> Panduan lengkap penggunaan per peran/modul yang dapat diklik langsung di GitHub atau diakses via GitHub Pages tersedia di:  
> 👉 **[Buka Panduan Penggunaan SIMRS (docs/README.md)](docs/README.md)**

---

## Tech Stack Utama

- **PHP**: `^8.3`
- **Backend Framework**: [Laravel 13.x](https://laravel.com/docs/13.x)
- **Frontend Interaktif**: [Livewire 4.x](https://livewire.laravel.com)
- **UI & Admin Template**: [Laravel-AdminLTE 3.x](https://jeroennoten.github.io/Laravel-AdminLTE/v3/) (`jeroennoten/laravel-adminlte`)
- **Otorisasi & Role**: `spatie/laravel-permission`
- **Laporan & Dokumen**: `barryvdh/laravel-dompdf` (PDF), `maatwebsite/excel` (Excel), `simplesoftwareio/simple-qrcode` (QR Code)
- **Data Wilayah & Utilitas**: `laravolt/indonesia`, `akaunting/laravel-money`, `nullpunkt/lz-string-php` (dekripsi payload BPJS), `opcodesio/log-viewer`

---

## Fitur & Modul Utama

### 1. Anjungan & Manajemen Antrian
- **Anjungan Antrian Mandiri (Kiosk)**: Pengambilan tiket antrian pasien Mandiri, Umum, dan BPJS beserta cetak karcis.
- **Pendaftaran Online & Check-in**: Pendaftaran antrian daring dan verifikasi kode booking.
- **Layar Display Antrian**: Display antrian poliklinik, farmasi, dan informasi ketersediaan tempat tidur rawat inap (*Display Ranap*).

### 2. Pelayanan Klinis Terpadu
- **Rawat Jalan (Rajal)**: Pendaftaran, Asesmen Keperawatan, Pemeriksaan Dokter (SOAP & E-Resep), Farmasi Rajal, Kasir Rajal, dan Casemix.
- **Instalasi Gawat Darurat (IGD)**: Pendaftaran IGD, Triase (skala ATS & tanda vital), Asesmen Awal Medis & Keperawatan IGD, Observasi, Tindakan, Farmasi IGD, Kasir IGD, Discharge Planning, dan Resume Medis IGD.
- **Rawat Inap (Ranap)**: Pendaftaran & Surat Perintah Rawat Inap (SPRI), Manajemen Kamar & Bed, Asesmen Awal Ranap, CPPT, Grafik Tanda Vital, Handover, Implementasi & Evaluasi Keperawatan, Perintah Lisan, Discharge Planning, Resume Medis & Keperawatan Ranap.

### 3. Pelayanan Penunjang & Farmasi
- **Penunjang Medis**: Pencatatan dan hasil pemeriksaan Laboratorium, Radiologi, serta Penunjang Lainnya.
- **Farmasi & Apotek**: Master Obat (termasuk pemetaan kode KFA SATUSEHAT), Satuan & Kemasan, Supplier, Pemesanan Obat, Stok Obat & Stok Opname, Pelayanan Resep (Rajal/IGD/Ranap), Penjualan Obat, serta cetak Etiket & Nota.

### 4. Rekam Medis Elektronik (RME) & Cetakan Klinis
- Manajemen dan riwayat Rekam Medis untuk IGD, Rawat Jalan, dan Rawat Inap.
- Cetak dokumen medis & administratif lengkap: Label & Gelang Pasien, Resume Medis, Triase, Asesmen, CPPT, Grafik Ranap, SPRI, SEP, Surat Kontrol, Resep, Etiket, dan Nota Kasir.

### 5. Integrasi Eksternal (Bridging)
- **BPJS Kesehatan**:
  - **Antrean Online & Mobile JKN (MJKN)**: Referensi poli/dokter/jadwal, fingerprint, update Task ID, dashboard waktu tunggu harian/bulanan, serta endpoint webhook MJKN (`/api/antrian/*`).
  - **VClaim**: Pembuatan & cetak SEP, Surat Kontrol, SPRI, Rujukan, PRB, Lembar Pengajuan Klaim (LPK), dan monitoring kunjungan/klaim/Jasa Raharja.
  - **Aplicares**: Referensi kelas kamar dan sinkronisasi ketersediaan tempat tidur rumah sakit.
- **SATUSEHAT (Kemenkes RI)**:
  - Manajemen OAuth2 Token dan pengiriman resource FHIR (`Patient`, `Practitioner`, `Organization`, `Location`, `Encounter`, `Condition`, serta bundle IGD).
- **INA-CBG / Kode Medis**: Referensi dan pengaturan kode medis untuk klaim casemix.

### 6. Kepegawaian, Absensi & Administrasi Sistem
- **SDM & Kepegawaian**: Master data Pegawai, Dokter, Perawat, Apoteker, dan Jadwal Praktik Dokter.
- **Absensi Berbasis Lokasi**: Shift absensi, jadwal shift pegawai, presensi masuk/pulang dengan validasi geolokasi, dan cetak laporan absensi.
- **Manajemen Akses & Audit**: Pengaturan Role & Permission berbasis Gate/Spatie, manajemen User, Pengaturan Aplikasi, serta Log Aktivitas.

---

## Struktur Direktori Penting

- `app/Livewire/` — Komponen antarmuka reaktif per modul (`Rajal`, `Igd`, `Ranap`, `Farmasi`, `Rekammedis`, `Bpjs`, `Satusehat`, `Absensi`, dll.).
- `app/Http/Controllers/` — Controller untuk API bridging BPJS/MJKN, SATUSEHAT, dan pencetakan dokumen PDF.
- `app/Services/` — Layanan logika bisnis khusus (seperti `SatusehatIgdBundleService`, `GrafikChartService`).
- `app/Models/` — Model Eloquent untuk entitas klinis, administrasi, farmasi, dan log integrasi.
- `config/adminlte.php` — Konfigurasi tata letak, plugin UI, dan struktur navigasi menu berbasis permission (`can`).
- `routes/web.php` & `routes/api.php` — Definisi routing aplikasi web dan endpoint API eksternal.

---

## Panduan Instalasi & Menjalankan Proyek

1. **Clone repositori & masuk ke direktori proyek**
   ```bash
   git clone <repository-url> simrs
   cd simrs
   ```

2. **Instal dependensi PHP & Node.js**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) pada file `.env`.

4. **Jalankan migrasi & seeder database**
   ```bash
   php artisan migrate --seed
   ```

5. **Kompilasi aset & jalankan server pengembangan**
   ```bash
   npm run build
   php artisan serve
   ```
   Jika menggunakan **Laragon**, proyek dapat langsung diakses melalui virtual host lokal (misalnya `http://simrs.test` atau `http://localhost/simrs`).

---

## Lisensi

Proyek ini dikembangkan di atas kerangka kerja Laravel dengan lisensi [MIT](https://opensource.org/licenses/MIT).

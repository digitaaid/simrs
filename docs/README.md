# 🏥 BUKU PANDUAN PENGGUNAAN SIMRS
### Sistem Informasi Manajemen Rumah Sakit Terintegrasi

Selamat datang di portal dokumentasi dan panduan operasional SIMRS (Sistem Informasi Manajemen Rumah Sakit). Panduan ini dirancang untuk memudahkan seluruh staf medis, paramedis, farmasi, penunjang, kasir, dan manajemen dalam menjalankan tugas operasional sehari-hari.

> 💡 **Panduan Cepat Alur Rawat Jalan (Hulu ke Hilir):**
> Untuk alur lengkap pasien Rawat Jalan mulai dari **Pendaftaran Online (Web / Mobile JKN) & Offline (Kiosk / Anjungan Mandiri)** → **Loket Pendaftaran Rajal** → **Keperawatan Rajal** → **Pemeriksaan Dokter Rajal** → **Farmasi & Kasir** → **Rekam Medis Rawat Jalan** → **Pengiriman SATUSEHAT**, ikuti urutan **Bab 02 → Bab 03 → Bab 04 → Bab 05 → Bab 07/08 → Bab 09 → Bab 10**.

> 💡 **Tips Penggunaan di GitHub:**
> - Klik pada judul bab di daftar isi di bawah untuk langsung berpindah ke halaman modul yang diinginkan.
> - Jika diaktifkan melalui **GitHub Pages**, panduan ini dapat dibuka sebagai website dokumentasi interaktif lengkap dengan fitur pencarian (*search bar*).

---

## 🩺 Ringkasan Cepat: Alur Rawat Jalan (Pendaftaran Online/Offline → Rekam Medis)

1. **Pendaftaran Awal**: Pasien mendaftar **Online** (Web `/daftarantrian` atau Mobile JKN) atau **Offline** di **Anjungan Antrean / Kiosk** (`/anjunganantrian`: Mandiri, BPJS, atau Umum) untuk mendapatkan Kode Booking (**Task ID 1**).
2. **Loket Pendaftaran Rajal** (`/rajal/pendaftaran`): Petugas memanggil (**Task ID 2**), memverifikasi data pasien & SEP BPJS, mendaftarkan kunjungan, lalu klik **Selesai Pendaftaran** (**Task ID 3**).
3. **Keperawatan Rajal** (`/rajal/keperawatan`): Perawat melakukan Asesmen Awal (TTV, antropometri, skrining), CPPT, dan BMHP, lalu klik **Selesai Perawat**.
4. **Pemeriksaan Dokter Rajal** (`/rajal/pemeriksaan`): Dokter memanggil pasien (**Task ID 4**), mengisi SOAP, ICD-10/ICD-9-CM, penunjang, e-Resep, dan Resume Rajal, lalu klik **Lanjutkan Farmasi** / **Selesai Pelayanan** (**Task ID 5**).
5. **Farmasi & Kasir**: Farmasi memproses & menyerahkan obat (**Task ID 6 → Task ID 7**), dilanjutkan penyelesaian billing di Kasir.
6. **Rekam Medis Rawat Jalan** (`/rekam-medis/rajal`): Tim Rekam Medis memantau kelengkapan berkas (SEP, Resume, Asesmen, Lab/Radiologi), mencetak SEP/Resep, serta memonitor & menyinkronkan **Task ID BPJS**.

---

## 📑 Daftar Isi & Modul Panduan (Klik untuk Membuka)

| No | Modul / Bab Panduan | Target Pengguna | Tautan Halaman |
| :---: | :--- | :--- | :---: |
| **01** | **Pendahuluan & Akses Sistem** | Semua Pengguna | [Buka Panduan ➡️](01-pendahuluan-dan-akses.md) |
| **02** | **Alur Utama Pelayanan & Task ID BPJS** | Dokter, Perawat, Pendaftaran, Farmasi | [Buka Panduan ➡️](02-alur-pelayanan-dan-antrean.md) |
| **03** | **Modul Pendaftaran & Anjungan Antrean** | Front Office, Petugas Pendaftaran | [Buka Panduan ➡️](03-modul-pendaftaran-dan-kiosk.md) |
| **04** | **Modul Pelayanan Keperawatan** | Perawat Rajal, Perawat IGD, Perawat Ranap | [Buka Panduan ➡️](04-modul-keperawatan.md) |
| **05** | **Modul Pemeriksaan Dokter (RME & SOAP)** | Dokter Umum, Dokter Spesialis (DPJP) | [Buka Panduan ➡️](05-modul-pemeriksaan-dokter.md) |
| **06** | **Modul Pelayanan Penunjang Medis** | Petugas Laboratorium & Radiologi | [Buka Panduan ➡️](06-modul-penunjang-medis.md) |
| **07** | **Modul Farmasi & Apotek** | Apoteker, Tenaga Teknis Kefarmasian | [Buka Panduan ➡️](07-modul-farmasi-dan-apotek.md) |
| **08** | **Modul Kasir & Keuangan** | Kasir, Bagian Keuangan / Billing | [Buka Panduan ➡️](08-modul-kasir-dan-keuangan.md) |
| **09** | **Modul Rekam Medis & Casemix** | Perekam Medis, Coder, Tim Casemix | [Buka Panduan ➡️](09-modul-rekam-medis-dan-casemix.md) |
| **10** | **Modul Integrasi BPJS & SATUSEHAT** | Tim IT, Casemix, Front Office | [Buka Panduan ➡️](10-modul-integrasi-bpjs-dan-satusehat.md) |
| **11** | **Modul Kepegawaian & Presensi GPS** | Seluruh Pegawai, HRD / Kepegawaian | [Buka Panduan ➡️](11-modul-kepegawaian-dan-absensi.md) |
| **12** | **Administrasi Sistem & Audit Trail** | Administrator SIMRS, IT Rumah Sakit | [Buka Panduan ➡️](12-administrasi-dan-audit-log.md) |
| **13** | **Tanya Jawab (FAQ) & Troubleshooting** | Seluruh Pengguna & Tim Helpdesk | [Buka Panduan ➡️](13-troubleshooting-dan-faq.md) |

---

## 🚀 Cara Mengaktifkan Fitur GitHub Pages (Website Dokumentasi)

Untuk menampilkan panduan ini sebagai website interaktif di GitHub:
1. Buka repositori proyek ini di **GitHub**.
2. Masuk ke menu **Settings** > **Pages** (di sidebar kiri).
3. Pada bagian **Build and deployment** > **Source**, pilih **Deploy from a branch**.
4. Pada pilihan branch, pilih branch utama Anda (misal `main` atau `master`), lalu pilih folder **/docs**.
5. Klik **Save**.
6. Dalam 1-2 menit, GitHub akan memberikan alamat URL website (misal: `https://username.github.io/simrs/`) yang bisa dibuka langsung oleh seluruh staf rumah sakit dari laptop atau smartphone!

---

[Mulai Membaca: 01. Pendahuluan & Akses Sistem ➡️](01-pendahuluan-dan-akses.md)

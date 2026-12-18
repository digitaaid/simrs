# 09. Modul Rekam Medis & Casemix

[⬅️ Bab Sebelumnya](08-modul-kasir-dan-keuangan.md) | [🏠 Beranda](README.md) | [Bab Selanjutnya ➡️](10-modul-integrasi-bpjs-dan-satusehat.md)

---

## 9.1 Manajemen Rekam Medis Elektronik (RME)
Menu: `Rekam Medis & Casemix > Rekam Medis IGD / Rajal / Ranap`

Petugas rekam medis bertanggung jawab atas kelengkapan, validitas, sinkronisasi, dan kerahasiaan berkas medis pasien:

### A. Rekam Medis Rawat Jalan (`/rekam-medis/rajal`)
Halaman daftar Rekam Medis Rawat Jalan menjadi pusat kendali akhir pelayanan rawat jalan sebelum klaim maupun pengiriman data ke SATUSEHAT:
1. **Filter & Pencarian Cepat**:
   - Filter berdasarkan **Tanggal Periksa**, **Jadwal Dokter / Poliklinik**, **Jenis Pasien** (`JKN` / `NON-JKN`), **Status Sync BPJS** (`Sudah Sync` / `Belum Sync`), **Status Task ID**, serta pencarian No. RM, Nama, atau Kode Booking.
2. **Monitoring & Sinkronisasi Task ID BPJS**:
   - Klik tombol monitoring Task ID pada baris pasien untuk membuka modal **Monitoring TaskId BPJS & Proses Pengisian**.
   - Di dalam modal ini, petugas dapat melihat *timeline* pengisian oleh **Pendaftaran**, **Perawat**, **Dokter**, **e-Resep**, dan **Farmasi**, mengecek *List Task ID* langsung dari server BPJS, memperbaiki *timestamp* Task ID (`TaskId 1–7`) bila ada selisih, serta melakukan **Sync Ulang ke BPJS**.
3. **Preview & Cetak Resep (Tab Baru)**:
   - Petugas dapat membuka modal **Preview Resep** untuk melihat **Resep Dokter** maupun **Resep Farmasi** dan mencetaknya langsung di tab baru.
4. **Halaman Detail & Edit Rekam Medis Rajal (`/rekam-medis/rajal/edit/{kodebooking}`)**:
   - Klik tombol edit/detail pada baris pasien (dapat dibuka langsung atau di **tab baru**).
   - Tersedia navigasi lengkap seluruh dokumen pelayanan rawat jalan pasien:
     - **Identitas**, **Data Pasien**, & **Antrian**
     - **SEP** (termasuk fitur **Cetak SEP**), **Surat Kontrol**, **Rujukan FKTP**, & **Rujukan RS**
     - **CPPT**, **Layanan**, & **Nota Pembayaran**
     - **i-Care**, **Laboratorium**, **Radiologi**, & **Penunjang**
     - **Asesmen Rajal** (Keperawatan) & **Pemeriksaan Rekam Medis** (SOAP, ICD-10, ICD-9-CM)
     - **SPRI** (bila dirujuk rawat inap) & **Resume Rawat Jalan**
   - Pastikan seluruh isian SOAP, Diagnosis Utama/Sekunder (**ICD-10**), Prosedur (**ICD-9-CM**), serta berkas pendukung telah lengkap dan valid sebelum proses klaim Casemix maupun pengiriman ke **SATUSEHAT** (lihat [Bab 10](10-modul-integrasi-bpjs-dan-satusehat.md)).

### B. Kelengkapan RME IGD & Rawat Inap
- Untuk pasien IGD dan Rawat Inap (`Rekam Medis IGD` & `Rekam Medis Rawat Inap`), pastikan **Triase**, **CPPT**, **Laporan Tindakan/Operasi**, dan **Resume Medis Pasien Pulang (Discharge Summary)** telah terisi lengkap oleh DPJP.

---

## 9.2 Pengelompokan Klaim Casemix (INA-CBG)
Menu: `Rekam Medis & Casemix > Data Casemix`

Modul Casemix digunakan untuk menyiapkan berkas tagihan klaim BPJS Kesehatan menggunakan tarif paket INA-CBG:
1. Tim Casemix membuka daftar pasien BPJS yang telah selesai dilayani.
2. **Review Koding Diagnosa & Prosedur**:
   - Menelaah kesesuaian antara resume medis dokter dengan kaidah koding internasional ICD-10 dan ICD-9-CM.
   - Mengoreksi koding jika diperlukan agar terhindar dari *klaim pending* atau *klaim dispute* dari verifikator BPJS.
3. **Grouping INA-CBG**:
   - Sistem melakukan simulasi grouper INA-CBG untuk menghasilkan kode CBG (contoh: *Q-5-18-0*) dan besaran tarif paket klaim yang akan dibayarkan oleh BPJS.
4. **Penggabungan Berkas Klaim**:
   - Menggabungkan dokumen pendukung klaim dalam satu berkas digital: SEP, Resume Medis, Laporan Operasi/Tindakan, Hasil Lab & Rontgen, serta Bukti Resep Farmasi.

---

[⬅️ Bab Sebelumnya](08-modul-kasir-dan-keuangan.md) | [Lanjut ke 10. Modul Integrasi BPJS & SATUSEHAT ➡️](10-modul-integrasi-bpjs-dan-satusehat.md)

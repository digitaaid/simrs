# 11. Modul Kepegawaian & Presensi GPS

[⬅️ Bab Sebelumnya](10-modul-integrasi-bpjs-dan-satusehat.md) | [🏠 Beranda](README.md) | [Bab Selanjutnya ➡️](12-administrasi-dan-audit-log.md)

---

## 11.1 Master Data Kepegawaian & Tenaga Medis
Menu: `Kepegawaian > Data Pegawai / Dokter / Perawat / Apoteker`

Bagian SDM / Kepegawaian mengelola data seluruh tenaga kesehatan dan staf administrasi:
1. **Data Dokter & Tenaga Medis**:
   - Mencatat NIP, Nomor STR (Surat Tanda Registrasi), Nomor SIP (Surat Izin Praktik), serta masa berlaku perizinan.
   - Menghubungkan akun login dokter dengan jadwal praktiknya di poliklinik.
2. **Data Perawat & Apoteker**:
   - Menempatkan staf perawat pada unit bangsal kerja tertentu dan apoteker pada depo farmasi terkait.

---

## 11.2 Jadwal Shift & Presensi Berbasis Lokasi (GPS)
Menu: `Absensi > Proses Absensi / Shift Pegawai / Laporan Absensi`

Sistem menyediakan fitur pencatatan kehadiran mandiri berbasis geolokasi (koordinat GPS):
1. **Pengaturan Shift Kerja (`Shift Absensi`)**:
   - Menentukan jam masuk, toleransi keterlambatan, dan jam pulang untuk shift Pagi, Siang, Malam, atau Non-Shift.
2. **Pengaturan Radius Lokasi (`Lokasi Absensi`)**:
   - Menetapkan titik koordinat rumah sakit dan batas toleransi jarak (misal radius 100 meter).
3. **Tata Cara Presensi Masuk & Pulang**:
   - Pegawai membuka menu **Absensi > Proses Absensi** di laptop atau smartphone.
   - Aktifkan izin lokasi (GPS) pada peramban.
   - Klik tombol **Absensi Masuk** saat tiba di rumah sakit.
   - Klik tombol **Absensi Pulang** saat jam dinas berakhir.
   - Sistem akan menolak presensi jika pegawai berada di luar radius koordinat rumah sakit yang diizinkan.
4. **Laporan Absensi**:
   - HRD dapat mengunduh rekapitulasi kehadiran, keterlambatan, dan jam lembur per bulan dalam format Excel atau PDF.

---

[⬅️ Bab Sebelumnya](10-modul-integrasi-bpjs-dan-satusehat.md) | [Lanjut ke 12. Administrasi Sistem & Audit Trail ➡️](12-administrasi-dan-audit-log.md)

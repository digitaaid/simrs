# 12. Administrasi Sistem & Audit Trail

[⬅️ Bab Sebelumnya](11-modul-kepegawaian-dan-absensi.md) | [🏠 Beranda](README.md) | [Bab Selanjutnya ➡️](13-troubleshooting-dan-faq.md)

---

## 12.1 Manajemen Pengguna (User) & Role Permission
Menu: `Pengaturan > User` & `Pengaturan > Role & Permission`

Administrator IT rumah sakit bertanggung jawab atas tata kelola akun dan hak akses:
1. **Membuat Akun Pengguna Baru**:
   - Buka menu **User** > Klik **Tambah User Baru**.
   - Masukkan Nama Lengkap, Email / Username, dan Password awal.
   - Hubungkan akun dengan data Pegawai / Nakes terkait.
2. **Menentukan Role (Peran)**:
   - Pilih peran yang sesuai dengan tugasnya:
     - *Admin / Super Admin*: Seluruh akses pengaturan dan master data.
     - *Pendaftaran*: Modul antrean, pendaftaran Rajal, IGD, Ranap, dan VClaim.
     - *Perawat*: Modul keperawatan Rajal, IGD, Ranap, dan TTV.
     - *Dokter*: Modul pemeriksaan medis, SOAP, order penunjang, dan E-Resep.
     - *Farmasi*: Modul resep obat, stok obat, KFA, dan penjualan OTC.
     - *Kasir*: Modul billing dan penerimaan pembayaran.
     - *Rekam Medis & Casemix*: Modul audit RME dan grouping klaim INA-CBG.
     - *Laboratorium / Radiologi*: Modul pelayanan dan input hasil penunjang.
3. Hak akses diatur ketat oleh sistem (*Role-Based Access Control*) sehingga seorang pengguna hanya bisa melihat menu yang diperbolehkan.

---

## 12.2 Pengaturan Identitas Aplikasi
Menu: `Pengaturan > Pengaturan Aplikasi`

Digunakan untuk menetapkan identitas resmi faskes yang otomatis dicetak pada kop surat:
- Nama Rumah Sakit / Faskes
- Alamat Lengkap, Kota, dan Kode Pos
- Nomor Telepon, Email, dan Website
- Unggah Berkas Logo Rumah Sakit (format PNG / JPG)

---

## 12.3 Jejak Audit (Audit Trail / Log Aktivitas)
Menu: `User > Log Aktifitas`

Sesuai regulasi rekam medis elektronik dan standar keamanan siber:
- Setiap operasi **Create (Tambah)**, **Update (Ubah)**, dan **Delete (Hapus)** pada data klinis, pendaftaran, farmasi, dan keuangan dicatat secara otomatis ke dalam tabel audit log.
- Catatan audit merekam:
  - Siapa nama pengguna yang melakukan aksi (*User ID*).
  - Jenis operasi yang dilakukan (*Activity*).
  - Waktu pelaksanaan secara presisi hingga satuan detik (*Timestamp*).
  - Keterangan modul atau data yang dimodifikasi.
- Data riwayat audit ini tidak dapat dimanipulasi untuk menjamin akuntabilitas hukum rumah sakit.

---

[⬅️ Bab Sebelumnya](11-modul-kepegawaian-dan-absensi.md) | [Lanjut ke 13. Troubleshooting & FAQ ➡️](13-troubleshooting-dan-faq.md)

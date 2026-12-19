# 01. Pendahuluan & Akses Sistem

[🏠 Beranda](README.md) | [Bab Selanjutnya ➡️](02-alur-pelayanan-dan-antrean.md)

---

## 1.1 Mengenal SIMRS
SIMRS (Sistem Informasi Manajemen Rumah Sakit) adalah sistem aplikasi terpadu berbasis web yang menghubungkan seluruh proses kerja rumah sakit mulai dari kedatangan pasien di anjungan antrean mandiri, proses registrasi, pelayanan medis dan keperawatan, pemeriksaan penunjang (laboratorium & radiologi), peresepan obat, administrasi kasir/keuangan, hingga integrasi dengan **BPJS Kesehatan** dan **Kemenkes SATUSEHAT**.

---

## 1.2 Persyaratan Perangkat & Peramban (Browser)
- **Komputer / Laptop**: Prosesor minimal Dual Core, RAM minimal 4 GB.
- **Peramban Web Disarankan**:
  - Google Chrome (versi terbaru)
  - Mozilla Firefox (versi terbaru)
  - Microsoft Edge (versi terbaru)
- **Resolusi Layar**: Minimal 1280 x 720 piksel (sangat disarankan 1920 x 1080 piksel).
- **Perangkat Pendukung**:
  - Mesin antrean layar sentuh (*touchscreen*) untuk anjungan mandiri.
  - Printer thermal 58mm / 80mm untuk tiket antrean dan etiket obat.
  - Printer laserjet / inkjet A4/F4 untuk cetak SEP, Kwitansi, dan Berkas Rekam Medis.
  - Barcode / QR-Code scanner.

---

## 1.3 Langkah Masuk (Login) ke Sistem
1. Buka peramban (browser) Anda.
2. Masukkan alamat URL SIMRS rumah sakit (misal: `http://simrs.test` di jaringan lokal).
3. Pada halaman login:
   - Masukkan **Username / Email**.
   - Masukkan **Password** akun Anda.
4. Klik tombol **Login**.
5. Bila kredensial sesuai, sistem akan menampilkan Dashboard Utama.

> ⚠️ **Penting untuk Keamanan Data:**  
> Jangan pernah membagikan username dan password Anda kepada orang lain. Setiap transaksi data medis dan keuangan tercatat secara permanen atas nama akun yang sedang aktif.

---

## 1.4 Mengenal Navigasi Layar
- **Sidebar Menu (Kiri)**: Daftar menu navigasi yang dapat diakses sesuai peran (role) Anda.
- **Tombol Ciutkan Menu (Toggle Sidebar)**: Klik ikon garis tiga (hamburger) di pojok kiri atas untuk melegakan tampilan kerja.
- **Pencarian Menu Cepat**: Ketik nama modul pada kotak pencarian di bagian atas sidebar untuk langsung menemukan menu.
- **Mode Layar Penuh (Fullscreen)**: Klik ikon layar penuh di navbar atas untuk memaksimalkan pandangan form pemeriksaan atau kasir.
- **Notifikasi Aksi (Toast)**: Setiap kali Anda menekan tombol simpan, sistem akan menampilkan pesan notifikasi di pojok kanan atas (*hijau untuk sukses, merah untuk gagal*).

---

## 1.5 Keluar dari Sistem (Logout)
1. Klik pada nama akun atau foto profil Anda di pojok kanan atas navbar.
2. Pilih menu **Logout**.
3. Sistem akan mengakhiri sesi kerja Anda dan kembali ke halaman login.

---

[⬅️ Kembali ke Beranda](README.md) | [Lanjut ke 02. Alur Pelayanan & Task ID BPJS ➡️](02-alur-pelayanan-dan-antrean.md)

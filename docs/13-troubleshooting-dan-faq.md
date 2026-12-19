# 13. Troubleshooting & FAQ

[⬅️ Bab Sebelumnya](12-administrasi-dan-audit-log.md) | [🏠 Beranda](README.md)

---

## 13.1 Pertanyaan yang Sering Diajukan (FAQ)

### Q: Apakah data rekam medis pasien aman di SIMRS ini?
**A:** Sangat aman. Sistem dilengkapi enkripsi kata sandi, pembatasan hak akses berbasis peran (RBAC), serta pencatatan jejak audit (*audit trail*) otomatis pada setiap perubahan data.

### Q: Bagaimana jika koneksi internet ke BPJS atau SATUSEHAT terputus?
**A:** Pelayanan klinis di rumah sakit tetap dapat berjalan normal secara lokal (*offline first*). Transaksi pendaftaran, pemeriksaan dokter, dan obat tetap tersimpan di database lokal rumah sakit. Setelah koneksi internet pulih, petugas cukup mengklik tombol **Sinkronisasi Ulang** di menu BPJS atau SATUSEHAT.

### Q: Apakah dokter dapat melihat hasil lab dan rontgen langsung dari ruang praktik?
**A:** Ya. Begitu petugas laboratorium atau dokter radiolog memvalidasi hasil pemeriksaan, hasil tes tersebut langsung muncul di tab penunjang pada formulir pemeriksaan dokter poliklinik secara *real-time*.

---

## 13.2 Tabel Solusi Cepat Kendala Teknis (Troubleshooting)

| Kendala / Masalah | Kemungkinan Penyebab | Tindakan Penyelesaian |
| :--- | :--- | :--- |
| **Karcis antrean di anjungan mandiri tidak keluar** | Kertas printer habis, kabel USB longgar, atau mesin printer mati. | 1. Buka penutup printer thermal dan periksa gulungan kertas.<br>2. Pastikan lampu indikator printer menyala hijau.<br>3. Periksa colokan kabel USB ke komputer kiosk. |
| **Gagal membuat SEP BPJS (Rujukan Tidak Ditemukan)** | Masa berlaku rujukan Faskes 1 (Puskesmas/Klinik) telah melebihi 90 hari, atau nomor kartu salah ketik. | 1. Buka menu `VClaim > Peserta BPJS` untuk memeriksa keaktifan kepesertaan.<br>2. Periksa masa berlaku surat rujukan di aplikasi Mobile JKN pasien.<br>3. Jika rujukan kadaluwarsa, arahkan pasien untuk memperbarui rujukan ke faskes perujuk. |
| **Nama obat tidak muncul saat diketik dokter di E-Resep** | Stok obat di depo poliklinik bernilai 0 (habis) atau obat belum diinput di master obat. | 1. Hubungi instalasi farmasi untuk memastikan apakah stok fisik tersedia di gudang.<br>2. Lakukan mutasi stok dari gudang utama ke depo poliklinik terkait. |
| **Tombol simpan tidak merespon saat diklik** | Terdapat kolom isian wajib (*mandatory*) yang masih kosong. | 1. Gulir ke atas formulir dan periksa kolom yang bergaris merah atau bertanda bintang (*).<br>2. Lengkapi kolom yang belum terisi lalu klik simpan kembali. |
| **Data Encounter SATUSEHAT berstatus Gagal Kirim** | Token akses kedaluwarsa, atau NIK pasien / nakes belum sinkron di database Dukcapil. | 1. Buka menu `Satu Sehat > Token` dan klik segarkan token.<br>2. Pastikan NIK pasien 16 digit sesuai KTP/KK.<br>3. Klik tombol *Kirim Ulang* pada data yang tertunda. |
| **Lupa kata sandi akun SIMRS** | Pengguna lupa password login. | Hubungi Tim IT / Administrator Rumah Sakit untuk mereset kata sandi melalui menu `Pengaturan > User`. |

---

[⬅️ Kembali ke Beranda Panduan](README.md)

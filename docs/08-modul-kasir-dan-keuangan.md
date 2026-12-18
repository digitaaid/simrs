# 08. Modul Kasir & Keuangan

[⬅️ Bab Sebelumnya](07-modul-farmasi-dan-apotek.md) | [🏠 Beranda](README.md) | [Bab Selanjutnya ➡️](09-modul-rekam-medis-dan-casemix.md)

---

## 8.1 Alur Transaksi Kasir & Penagihan (Billing)
Menu: `Pelayanan Rawat Jalan / IGD / Ranap > Kasir` atau `Keuangan > Transaksi Penjualan & Kasir`

Sistem SIMRS secara otomatis mengakumulasikan seluruh transaksi biaya pelayanan pasien ke dalam satu lembar penagihan terpadu (*Billing Statement*):
1. Buka menu **Kasir** sesuai instalasi pasien (Rajal, IGD, atau Ranap).
2. Cari nama pasien atau nomor registrasi kunjungan.
3. Rincian biaya otomatis terkumpul dari berbagai unit:
   - Jasa konsultasi dan visite dokter.
   - Tindakan medis perawat dan dokter.
   - Biaya uji spesimen laboratorium dan pencitraan radiologi.
   - Total harga obat dan alat kesehatan yang dikeluarkan farmasi.
   - Biaya kamar per hari dan asuhan keperawatan (khusus Rawat Inap).

---

## 8.2 Memproses Pembayaran
1. Periksa rincian biaya bersama pasien atau keluarga penanggung jawab.
2. Tentukan kategori penjamin:
   - **Pasien BPJS Kesehatan**: Tagihan secara otomatis diakui sebagai piutang klaim BPJS (pasien tidak dikenakan biaya tambahan selama sesuai hak kelasnya).
   - **Pasien Asuransi Swasta / Perusahaan**: Tagihan dialihkan ke piutang asuransi terkait.
   - **Pasien Umum / Mandiri**:
     - Pilih metode pembayaran: **Tunai**, **Kartu Debit / Kredit**, **Transfer Bank**, atau **QRIS**.
     - Masukkan jumlah uang yang dibayarkan. Sistem akan menghitung uang kembalian secara otomatis.
3. Klik tombol **Proses Bayar & Tutup Transaksi**.

---

## 8.3 Cetak Dokumen Pembayaran
- **Kwitansi Resmi**: Bukti sah pelunasan biaya perawatan ber-stempel rumah sakit.
- **Rincian Biaya Perawatan**: Lembar rincian transparan yang memuat seluruh komponen tindakan, pemakaian obat, dan tarif kamar yang digunakan selama pasien dirawat.

---

## 8.4 Pengaturan Tarif & Laporan Keuangan
- **Data Tarif Tindakan (`Keuangan > Data Tarif Tindakan`)**:
  - Mengatur besaran tarif tindakan rumah sakit yang terdiri dari: Jasa Sarana Rumah Sakit, Jasa Pelayanan Dokter, Jasa Medis Perawat, dan Biaya BHP.
- **Laporan Keuangan (`Keuangan > Laporan Keuangan Lengkap`)**:
  - Rekapitulasi pendapatan harian, bulanan, dan tahunan per instalasi pelayanan (Rajal, IGD, Ranap, Farmasi, Lab, Radiologi).

---

[⬅️ Bab Sebelumnya](07-modul-farmasi-dan-apotek.md) | [Lanjut ke 09. Modul Rekam Medis & Casemix ➡️](09-modul-rekam-medis-dan-casemix.md)

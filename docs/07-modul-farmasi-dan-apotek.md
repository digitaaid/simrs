# 07. Modul Farmasi & Apotek

[⬅️ Bab Sebelumnya](06-modul-penunjang-medis.md) | [🏠 Beranda](README.md) | [Bab Selanjutnya ➡️](08-modul-kasir-dan-keuangan.md)

---

## 7.1 Pelayanan E-Resep Pasien
Menu: `Farmasi & Apotek > Resep Obat Rawat Jalan / Resep IGD / Resep Ranap`

1. Petugas apotek memantau daftar resep elektronik yang masuk dari ruang dokter secara *real-time*.
2. Klik tombol **Proses Resep** pada pasien terkait:
   - **Telaah Resep**: Petugas farmasi menelaah ketepatan indikasi, dosis obat, rute pemberian, duplikasi obat, dan ketersediaan stok fisik di rak.
   - Jika ada kejanggalan resep, apoteker dapat menghubungi dokter penulis resep sebelum meracik.
3. Klik tombol **Mulai Racik / Proses**:
   - Sistem mencatat waktu ini sebagai **Task 6 BPJS**.
   - Saldo stok obat di depo farmasi yang melayani otomatis terpotong sesuai kuantitas resep.
4. **Pencetakan Etiket Obat**:
   - Klik tombol **Cetak Etiket**: Sistem mencetak label etiket obat (memuat Nama Pasien, Nomor RM, Tanggal, Aturan Minum, Waktu Pemakaian, dan Peringatan Khusus).
   - Tempelkan etiket pada kemasan obat atau botol sirup.
5. **Penyerahan Obat ke Pasien**:
   - Panggil nomor antrean farmasi pasien.
   - Cocokkan identitas pasien (minimal nama lengkap dan tanggal lahir).
   - Berikan informasi KIE (Komunikasi, Informasi, dan Edukasi) mengenai kegunaan obat dan cara penyimpanannya.
   - Klik tombol **Selesai / Obat Diserahkan** — status tercatat sebagai **Task 7 BPJS** (Pelayanan Selesai).

---

## 7.2 Penjualan Obat Bebas (OTC / Tanpa Resep)
Menu: `Farmasi & Apotek > Penjualan Obat (OTC)`

Digunakan untuk melayani transaksi pembelian obat bebas atau alat kesehatan oleh masyarakat umum tanpa melalui jalur poliklinik:
1. Buka menu **Penjualan Obat**.
2. Masukkan nama pembeli (opsional).
3. Cari nama obat bebas/OTC, tentukan jumlah barang yang dibeli.
4. Masukkan nominal uang yang diterima.
5. Klik **Simpan & Cetak Struk Penjualan**.

---

## 7.3 Manajemen Inventori Farmasi
- **Master Data Obat & Kode KFA (`Farmasi & Apotek > Data Obat & KFA`)**:
  - Menambah katalog obat baru, satuan terkecil (tablet, ampul, botol), harga beli netto, dan harga jual.
  - Memetakan nama obat dengan kode **KFA (Kamus Farmasi dan Alat Kesehatan)** Kemenkes agar obat dapat dilaporkan ke SATUSEHAT.
- **Pemesanan Obat (PO) (`Farmasi & Apotek > Pemesanan Obat`)**:
  - Membuat Surat Pesanan (SP) resmi ke distributor Pedagang Besar Farmasi (PBF).
- **Stok Opname (`Farmasi & Apotek > Stok Opname`)**:
  - Mencocokkan jumlah fisik obat yang ada di rak/gudang dengan catatan saldo di sistem SIMRS setiap akhir bulan.
- **Mutasi Antar Depo (`Farmasi & Apotek > Mutasi Antar Depo`)**:
  - Mendistribusikan stok dari Gudang Induk Farmasi ke Depo Rawat Jalan, Depo IGD, atau Depo Rawat Inap.

---

[⬅️ Bab Sebelumnya](06-modul-penunjang-medis.md) | [Lanjut ke 08. Modul Kasir & Keuangan ➡️](08-modul-kasir-dan-keuangan.md)

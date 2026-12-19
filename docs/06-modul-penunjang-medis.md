# 06. Modul Pelayanan Penunjang Medis

[⬅️ Bab Sebelumnya](05-modul-pemeriksaan-dokter.md) | [🏠 Beranda](README.md) | [Bab Selanjutnya ➡️](07-modul-farmasi-dan-apotek.md)

---

## 6.1 Layanan Laboratorium
Menu: `Pelayanan Penunjang > Laboratorium`

Modul laboratorium digunakan untuk mengelola permintaan tes spesimen dari Rawat Jalan, IGD, dan Rawat Inap:
1. Buka menu **Laboratorium**. Seluruh order lab yang dikirimkan dokter akan muncul pada daftar antrean.
2. **Penerimaan & Pengambilan Sampel**:
   - Klik **Proses Sampel**: Catat waktu pengambilan spesimen darah/urin dan nama petugas pengambil sampel.
3. **Pengisian Hasil Tes**:
   - Buka lembar input parameter hasil lab (misal: Hemoglobin, Leukosit, Trombosit, SGOT, SGPT, Ureum, Kreatinin, dll.).
   - Masukkan nilai angka atau teks hasil pengujian.
   - Sistem secara otomatis mencocokkan nilai tersebut dengan batas nilai rujukan normal (berdasarkan jenis kelamin dan usia pasien). Nilai abnormal akan ditandai warna merah (*High / Low*).
4. **Validasi & Pengesahan**:
   - Dokter spesialis patologi klinik atau petugas analis memvalidasi hasil tes.
   - Klik **Validasi & Simpan Hasil**.
   - Dokter peminta di poliklinik atau bangsal rawat inap dapat langsung melihat hasil lab tersebut di layar komputernya.
5. **Cetak Hasil Lab**:
   - Klik tombol **Cetak Hasil Laboratorium** untuk mencetak lembar resmi yang dilengkapi kop rumah sakit dan barcode verifikasi.

---

## 6.2 Layanan Radiologi
Menu: `Pelayanan Penunjang > Radiologi`

Modul radiologi digunakan untuk mengelola tindakan pencitraan medis (X-Ray / Rontgen, USG, CT-Scan, MRI):
1. Buka menu **Radiologi**.
2. Pilih pasien dari daftar permintaan radiologi dokter.
3. **Tindakan Pemotretan**:
   - Petugas radiografer melakukan pemotretan sesuai proyeksi foto yang diminta (misal: *Thorax PA, Abdomen 3 Posisi*).
4. **Pengisian Ekspertise Dokter Radiolog**:
   - Dokter spesialis radiologi mengisi lembar pembacaan hasil:
     - Deskripsi Cor / Pulmo / Tulang / Jaringan Lunak.
     - **Kesan / Kesimpulan Klinis** radiologi.
   - Unggah berkas gambar hasil citra foto rontgen (bila terhubung dengan PACS / penyimpanan digital).
5. Klik **Simpan Ekspertise**.
   - Hasil pembacaan radiologi otomatis tersinkronisasi ke rekam medis elektronik pasien.

---

[⬅️ Bab Sebelumnya](05-modul-pemeriksaan-dokter.md) | [Lanjut ke 07. Modul Farmasi & Apotek ➡️](07-modul-farmasi-dan-apotek.md)

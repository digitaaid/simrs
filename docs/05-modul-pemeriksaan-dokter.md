# 05. Modul Pemeriksaan Dokter (RME & SOAP)

[⬅️ Bab Sebelumnya](04-modul-keperawatan.md) | [🏠 Beranda](README.md) | [Bab Selanjutnya ➡️](06-modul-penunjang-medis.md)

---

## 5.1 Pemeriksaan Dokter Rawat Jalan
Menu: `Pelayanan Rawat Jalan > Pemeriksaan Rajal` (`/rajal/pemeriksaan`)

Dokter membuka daftar antrean poliklinik untuk memulai pelayanan medis:
1. Klik tombol **Proses** pada baris pasien untuk membuka halaman pemeriksaan (`/rajal/pemeriksaan/proses/{kodebooking}`).
2. **Panggil Pasien (Task ID 4)**:
   - Klik tombol **Panggil** (dengan suara pemanggil di Display Antrean) atau **Panggil Tanpa Suara**.
   - Status antrean otomatis tercatat dan disinkronkan ke **Task ID 4 BPJS** (Mulai Layanan Poliklinik).
3. **Meninjau Riwayat & Berkas Pasien**:
   - **Tab Identitas & Riwayat Kunjungan**: Melihat data demografi, kunjungan sebelumnya, diagnosa terdahulu, serta hasil asesmen awal perawat.
   - **Tab Berkas BPJS**: Melihat SEP, Rujukan, dan Surat Kontrol pasien.
   - **Tab i-Care**: Mengakses riwayat pelayanan pasien lintas faskes melalui integrasi i-Care BPJS (untuk peserta JKN).
   - **Tab CPPT**: Melihat catatan perkembangan terintegrasi dari perawat maupun dokter.
4. **Pengisian Pemeriksaan Dokter (Tab Pemeriksaan Dokter)**:
   - **S (Subjective)**: Keluhan pasien, anamnesis riwayat penyakit sekarang, riwayat penyakit terdahulu, dan riwayat pengobatan.
   - **O (Objective)**: Hasil pemeriksaan fisik lengkap dan tanda vital dari asesmen perawat.
   - **A (Assessment)**:
     - Ketik nama penyakit atau kode **ICD-10** untuk menentukan **Diagnosis Utama** (contoh: *J00 - Acute nasopharyngitis [common cold]*).
     - Tambahkan **Diagnosis Sekunder / Komorbiditas** jika ada.
   - **P (Plan)**: Rencana terapi, edukasi, dan tindakan medis (masukkan kode **ICD-9-CM** jika dilakukan tindakan klinis).

---

## 5.2 Order Pemeriksaan Penunjang
Bila dokter membutuhkan data laboratorium atau radiologi:
1. Buka tab **Pemeriksaan Penunjang**.
2. Pilih permintaan **Laboratorium** (darah rutin, gula darah, fungsi hati/ginjal, dsb.) atau **Radiologi** (foto thorax, USG, dsb.).
3. Isi catatan klinis pengantar untuk unit penunjang.
4. Klik **Kirim Permintaan Penunjang**. Pasien dapat diarahkan menuju unit laboratorium/radiologi dan hasilnya akan tampil kembali di tab penunjang/rekam medis.

---

## 5.3 Pembuatan E-Resep (Resep Elektronik)
Di dalam tab **Pemeriksaan Dokter** (bagian E-Resep):
1. Ketik nama obat pada kolom pencarian (otomatis menampilkan sediaan dan stok depo farmasi).
2. Masukkan:
   - Jumlah obat (Qty)
   - Aturan pakai / Dosis (misal: *3 x 1 tablet*)
   - Waktu konsumsi (*Sesudah makan / Sebelum makan / Saat makan*)
   - Catatan khusus (misal: *Bila demam / Habiskan*)
3. Untuk obat racikan: Klik **Tambah Racikan**, tentukan nama racikan (misal: *Pulveres Batuk*), lalu masukkan komposisi masing-masing obat.

---

## 5.4 Tindak Lanjut, Resume Rajal & Selesai Pelayanan (Task ID 5)
1. **Tab Resume Rajal & SPRI**:
   - Dokter dapat melengkapi **Resume Rawat Jalan** atau menerbitkan **Surat Perintah Rawat Inap (SPRI)** bila pasien diindikasikan masuk rawat inap, maupun **Surat Kontrol** untuk jadwal kontrol berikutnya.
2. **Menyelesaikan Pelayanan Dokter**:
   - Klik **Lanjutkan Farmasi** apabila pasien mendapatkan **e-Resep** (resep otomatis terkirim ke antrean **Farmasi Rajal**, tercatat sebagai **Task ID 5 BPJS**).
   - Klik **Selesai Pelayanan** apabila pasien **tidak mendapatkan resep obat** (pemeriksaan selesai, tercatat sebagai **Task ID 5 BPJS**).
   - Data kunjungan juga disinkronkan ke **SATUSEHAT Kemenkes RI** (*Encounter & Condition*).

---

[⬅️ Bab Sebelumnya](04-modul-keperawatan.md) | [Lanjut ke 06. Modul Pelayanan Penunjang Medis ➡️](06-modul-penunjang-medis.md)

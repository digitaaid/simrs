# BUKU PANDUAN PENGGUNAAN (USER MANUAL)
# SISTEM INFORMASI MANAJEMEN RUMAH SAKIT (SIMRS)

> **Versi Dokumen:** 1.0  
> **Target Pengguna:** Administrator, Petugas Pendaftaran, Perawat, Dokter (DPJP), Petugas Laboratorium & Radiologi, Apoteker & Asisten Farmasi, Kasir Keuangan, Perekam Medis & Tim Casemix, serta Bagian Kepegawaian.

---

## DAFTAR ISI

1. [PENDAHULUAN & AKSES SISTEM](#1-pendahuluan--akses-sistem)
   - 1.1 Persyaratan Sistem & Browser
   - 1.2 Cara Masuk (Login) & Keluar (Logout)
   - 1.3 Tampilan Utama & Navigasi Menu
   - 1.4 Profil Pengguna & Ganti Password
2. [ALUR UTAMA PELAYANAN PASIEN](#2-alur-utama-pelayanan-pasien)
   - 2.1 Diagram Alur Pelayanan Terintegrasi
   - 2.2 Integrasi Task ID Antrean BPJS
3. [MODUL PENDAFTARAN & ANJUNGAN ANTREAN](#3-modul-pendaftaran--anjungan-antrean)
   - 3.1 Anjungan Antrean Mandiri (Kiosk)
   - 3.2 Display Antrean Poliklinik & Farmasi
   - 3.3 Pendaftaran Pasien Rawat Jalan (Rajal)
   - 3.4 Pendaftaran Pasien Gawat Darurat (IGD)
   - 3.5 Pendaftaran Pasien Rawat Inap (Ranap)
   - 3.6 Cetak Dokumen Pendaftaran (Label, Gelang, SPRI)
4. [MODUL PELAYANAN KEPERAWATAN](#4-modul-pelayanan-keperawatan)
   - 4.1 Asesmen Keperawatan Rawat Jalan
   - 4.2 Triase & Asesmen Gawat Darurat (IGD)
   - 4.3 Keperawatan Rawat Inap (CPPT, Grafik TTV, SBAR Handover, Implementasi)
5. [MODUL PEMERIKSAAN DOKTER (RME & SOAP)](#5-modul-pemeriksaan-dokter-rme--soap)
   - 5.1 Pemeriksaan Dokter Rawat Jalan
   - 5.2 Pemeriksaan Dokter IGD & Keputusan Klinis
   - 5.3 Visite & Pemeriksaan Rawat Inap
   - 5.4 Penulisan E-Resep & Permintaan Penunjang
   - 5.5 Pembuatan Resume Medis & Rencana Pemulangan
6. [MODUL PELAYANAN PENUNJANG (LAB & RADIOLOGI)](#6-modul-pelayanan-penunjang-lab--radiologi)
   - 6.1 Layanan Laboratorium
   - 6.2 Layanan Radiologi
7. [MODUL FARMASI & APOTEK](#7-modul-farmasi--apotek)
   - 7.1 Penerimaan & Validasi E-Resep (Rajal, IGD, Ranap)
   - 7.2 Pencetakan Etiket Obat & Penyerahan Obat
   - 7.3 Penjualan Obat Bebas (OTC / Tanpa Resep)
   - 7.4 Pengelolaan Master Obat, Stok Opname, & Mutasi Depo
8. [MODUL KASIR & KEUANGAN](#8-modul-kasir--keuangan)
   - 8.1 Transaksi Kasir & Pembayaran
   - 8.2 Cetak Kwitansi & Rincian Biaya Pasien
   - 8.3 Manajemen Tarif Tindakan & Dashboard Keuangan
9. [MODUL REKAM MEDIS & CASEMIX](#9-modul-rekam-medis--casemix)
   - 9.1 Manajemen Rekam Medis Elektronik (RME)
   - 9.2 Pengkodean ICD-10 & ICD-9-CM
   - 9.3 Pengelompokan Klaim Casemix (INA-CBG)
10. [MODUL INTEGRASI EKSTERNAL (BRIDGING)](#10-modul-integrasi-eksternal-bridging)
    - 10.1 Bridging BPJS Kesehatan (Antrean Online, VClaim, Aplicares)
    - 10.2 Bridging SATUSEHAT Kemenkes RI
11. [MODUL KEPEGAWAIAN & PRESENSI](#11-modul-kepegawaian--presensi)
    - 11.1 Master Data Pegawai, Dokter, & Nakes
    - 11.2 Jadwal Shift & Presensi Berbasis Lokasi (GPS)
12. [ADMINISTRASI SISTEM & HAK AKSES](#12-administrasi-sistem--hak-akses)
    - 12.1 Manajemen Pengguna & Role Permission
    - 12.2 Pengaturan Aplikasi & Log Aktivitas (Audit Trail)
13. [TANYA JAWAB (FAQ) & TROUBLESHOOTING](#13-tanya-jawab-faq--troubleshooting)

---

## 1. PENDAHULUAN & AKSES SISTEM

SIMRS ini adalah platform sistem informasi manajemen rumah sakit terpadu berbasis web yang menghubungkan seluruh instalasi: front office (pendaftaran & antrean), pelayanan klinis rawat jalan, rawat inap, gawat darurat (IGD), penunjang medis (lab & radiologi), farmasi, kasir, rekam medis, hingga integrasi BPJS dan SATUSEHAT Kemenkes RI.

### 1.1 Persyaratan Sistem & Browser
- **Perangkat**: PC / Laptop / Tablet dengan resolusi layar minimal 1280x720 (disarankan 1920x1080).
- **Browser**: Google Chrome, Mozilla Firefox, atau Microsoft Edge versi terbaru dengan JavaScript aktif.
- **Perangkat Pendukung**: Printer thermal untuk karcis antrean/etiket obat, printer laser/inkjet untuk cetak dokumen rekam medis & SEP, serta barcode/QR scanner jika tersedia.

### 1.2 Cara Masuk (Login) & Keluar (Logout)
1. Buka browser dan ketik alamat web SIMRS rumah sakit (misal: `http://simrs.test` atau alamat IP/domain server lokal).
2. Masukkan **Username / Email** dan **Password** yang telah didaftarkan administrator.
3. Klik tombol **Login**.
4. Bila berhasil, Anda akan diarahkan ke halaman **Dashboard Utama** sesuai hak akses (role) masing-masing.
5. Untuk keluar, klik nama akun/foto profil di pojok kanan atas, lalu klik **Logout**.

### 1.3 Tampilan Utama & Navigasi Menu
Antarmuka menggunakan tata letak modern AdminLTE:
- **Sidebar Kiri**: Berisi menu dan sub-menu modul yang aktif sesuai izin akun Anda. Gunakan ikon *hamburger* (garis tiga) di pojok kiri atas untuk menyembunyikan/membuka sidebar.
- **Kolom Pencarian Menu**: Di bagian atas sidebar terdapat input cari menu untuk menemukan modul dengan cepat.
- **Navbar Atas**: Berisi tombol layar penuh (*fullscreen*), notifikasi, dan profil pengguna.
- **Area Konten**: Tempat Anda mengisi data, memproses antrean, atau melihat tabel data.
- **Umpan Balik / Notifikasi Aksi**: Setiap kali menyimpan data, sistem akan menampilkan notifikasi *Toast* sukses di kanan atas layar dan indikator *loading* pada tombol.

---

## 2. ALUR UTAMA PELAYANAN PASIEN

### 2.1 Diagram Alur Pelayanan Terintegrasi

```mermaid
flowchart TD
    A["Pasien Datang"] --> B["Ambil Tiket Antrean (Kiosk Mandiri / Mesin Antrean)"]
    B --> C["Loket Pendaftaran (Rajal / IGD / Ranap)"]
    C -->|Cek Status & Penjamin| D{"Jenis Penjamin?"}
    D -->|BPJS| E["Terbitkan SEP & Validasi Rujukan"]
    D -->|Umum / Mandiri| F["Daftar Kunjungan Pasien Umum"]
    E --> G["Poli / Pelayanan Tujuan"]
    F --> G
    
    G --> H["Pemeriksaan Awal Perawat (Anamnesis, TTV, Triase di IGD)"]
    H --> I["Pemeriksaan Dokter (SOAP, Diagnosis, Tindakan)"]
    
    I --> J{"Butuh Pemeriksaan Penunjang?"}
    J -->|Ya| K["Order Lab / Radiologi"]
    K --> L["Pengambilan Sampel / Pemeriksaan & Pengisian Hasil"]
    L --> I
    J -->|Tidak| M{"Pemberian Resep Obat?"}
    
    M -->|Ya| N["Dokter Input E-Resep"]
    N --> O["Farmasi: Telaah Resep, Cetak Etiket, Penyerahan Obat"]
    M -->|Tidak| P["Kasir / Billing"]
    O --> P
    
    P --> Q{"Status Pasien Selanjutnya?"}
    Q -->|Pulang Rawat Jalan| R["Pasien Pulang / Jadwal Kontrol Ulang"]
    Q -->|Perlu Rawat Inap| S["Penerbitan SPRI & Alokasi Kamar Ranap"]
    S --> T["Pelayanan Ruang Rawat Inap (CPPT, Visite, Monitoring)"]
    T --> U["Pasien Sembuh / Resume Pulang"]
    U --> P
```

### 2.2 Integrasi Task ID Antrean BPJS
Untuk pasien BPJS Rawat Jalan, SIMRS secara otomatis mencatat dan mengirimkan **Task ID** ke BPJS Kesehatan:
- **Task 1**: Pasien mengambil antrean / check-in.
- **Task 2**: Pasien dipanggil dan dilayani di loket pendaftaran.
- **Task 3**: Pendaftaran selesai, diarahkan menuju poli.
- **Task 4**: Pasien dipanggil oleh perawat/dokter di poliklinik.
- **Task 5**: Pemeriksaan dokter selesai.
- **Task 6**: Resep diterima dan mulai diracik oleh bagian farmasi.
- **Task 7**: Obat diserahkan ke pasien (pelayanan selesai).

---

## 3. MODUL PENDAFTARAN & ANJUNGAN ANTREAN

### 3.1 Anjungan Antrean Mandiri (Kiosk)
Menu: `Antrian > Anjungan Antrian`
1. Pasien memilih tombol jenis antrean di layar sentuh (Touchscreen):
   - **Pasien Mandiri / Umum**: Cetak tiket poli umum.
   - **Pasien BPJS**: Masukkan Nomor Kartu BPJS / NIK atau scan QR Surat Kontrol/Rujukan.
   - **Check-in Antrean Online (Mobile JKN)**: Masukkan kode booking yang didapat dari aplikasi Mobile JKN.
2. Mesin akan mencetak tiket karcis antrean berisi nomor antrean, poli tujuan, dan perkiraan waktu pelayanan.

### 3.2 Display Antrean
- **Display Antrean Poliklinik** (`Antrian > Display Antrian`): Menampilkan panggilan nomor antrean per poli dan dokter yang bertugas disertai suara panggilan otomatis.
- **Display Antrean Farmasi** (`Antrian > Display Antrian Farmasi`): Menampilkan status resep yang sedang diproses dan resep yang siap diambil.

### 3.3 Pendaftaran Rawat Jalan (Rajal)
Menu: `Pelayanan Rawat Jalan > Pendaftaran Rajal`
1. Buka menu **Pendaftaran Rajal**.
2. **Cari Pasien**:
   - Ketik No. RM, NIK, atau Nama Pasien pada kolom pencarian.
   - Jika pasien baru, klik tombol **Tambah Pasien Baru**, isi identitas lengkap (NIK, nama, tanggal lahir, alamat, no. HP), lalu klik **Simpan Pasien**.
3. **Pilih Penjamin & Kunjungan**:
   - Pilih penjamin (Umum / BPJS / Asuransi Lain).
   - Bila BPJS, klik tombol **Buat / Cek SEP** untuk menarik data rujukan Faskes 1 atau Surat Kontrol.
4. **Pilih Poli & Dokter**:
   - Pilih unit/poli tujuan dan dokter spesialis yang sedang berjadwal praktik.
5. Klik **Daftarkan Pasien**. Pasien akan otomatis masuk ke antrean perawat di poli terkait.

### 3.4 Pendaftaran Gawat Darurat (IGD)
Menu: `Pelayanan Gawat Darurat > Pendaftaran IGD`
1. Buka menu **Pendaftaran IGD**.
2. Pada pasien kondisi darurat, pendaftaran dapat dilakukan cepat (*quick registration*) menggunakan nama atau identitas sementara (Mr./Mrs. X jika belum diketahui).
3. Tentukan pengantar / penanggung jawab dan asal kedatangan (datang sendiri / rujukan puskesmas / ambulans).
4. Klik **Simpan Pendaftaran IGD**. Pasien langsung tampil di antrean triase dan keperawatan IGD.

### 3.5 Pendaftaran Rawat Inap (Ranap)
Menu: `Pelayanan Rawat Inap > Pendaftaran Ranap`
1. Pasien rawat inap berasal dari rekomendasi DPJP (Dokter Penanggung Jawab Pelayanan) melalui **Surat Perintah Rawat Inap (SPRI)** dari Rawat Jalan atau IGD.
2. Buka menu **Pendaftaran Ranap**.
3. Pilih kunjungan pasien rujukan rawat jalan/IGD yang bersangkutan.
4. Tentukan ruangan/bangsal, kelas kamar, dan nomor bed yang masih kosong. Anda dapat memantau keterisian bed melalui **Display Ranap**.
5. Klik **Proses Masuk Rawat Inap**.

### 3.6 Cetak Dokumen Pendaftaran
Setelah mendaftar, petugas pendaftaran dapat mencetak:
- **Label Pasien & Barcode**: Untuk ditempel pada berkas fisik, tabung lab, dan map rekam medis.
- **Gelang Pasien**: Dikenakan pada pasien rawat inap / IGD (merah muda untuk wanita, biru untuk pria, serta klip penanda risiko jatuh/alergi).
- **Lembar SEP (Surat Eligibilitas Peserta)** untuk pasien BPJS.

---

## 4. MODUL PELAYANAN KEPERAWATAN

### 4.1 Asesmen Keperawatan Rawat Jalan
Menu: `Pelayanan Rawat Jalan > Keperawatan Rajal`
1. Pilih pasien pada daftar antrean poli yang berstatus menunggu asesmen keperawatan.
2. Klik tombol **Proses / Asesmen**.
3. Isi data pemeriksaan fisik & tanda vital:
   - Tekanan Darah (Sistolik / Diastolik)
   - Nadi, Pernapasan, Suhu Tubuh
   - Berat Badan (BB) & Tinggi Badan (TB) — sistem menghitung IMT secara otomatis
   - Keluhan Utama & Riwayat Alergi (Obat/Makanan)
   - Skrining Risiko Jatuh & Skrining Nyeri
4. Klik **Simpan Asesmen Keperawatan**. Data akan langsung diteruskan ke meja periksa dokter.

### 4.2 Triase & Asesmen Gawat Darurat (IGD)
Menu: `Pelayanan Gawat Darurat > Keperawatan IGD`
1. **Triase Pasien**:
   - Buka menu **Keperawatan IGD** dan pilih pasien masuk.
   - Tentukan kategori triase berdasarkan tingkat kegawatdaruratan (ATS 1: Resusitasi, ATS 2: Emergency, ATS 3: Urgent, ATS 4: Semi-Urgent, ATS 5: Non-Urgent).
   - Catat jalan napas (*airway*), pernapasan (*breathing*), sirkulasi (*circulation*), dan kesadaran (*GCS*).
2. **Asesmen Keperawatan IGD**:
   - Catat riwayat trauma / non-trauma, riwayat penyakit sekarang, dan alergi.
   - Catat tindakan stabilisasi mandiri perawat (pemasangan infus, oksigenasi, EKG awal).
3. Klik **Simpan Triase & Asesmen**.

### 4.3 Keperawatan Rawat Inap
Menu: `Pelayanan Rawat Inap > Keperawatan Ranap`
Modul rawat inap memiliki beberapa sub-fitur penting:
1. **CPPT (Catatan Perkembangan Pasien Terintegrasi)**:
   - Pencatatan format SOAP/SBAR keperawatan harian.
2. **Grafik Tanda Vital**:
   - Masukkan grafik suhu, nadi, tekanan darah, dan pernapasan setiap shift (pagi, siang, malam).
3. **SBAR Handover**:
   - Format timbang terima antar shift jaga (*Situation, Background, Assessment, Recommendation*).
4. **Konfirmasi Perintah Lisan / Telepon (TBaK)**:
   - Mencatat instruksi verbal dokter: Tulis, Baca, dan Konfirmasi (TBaK) serta ditandatangani dokter saat visite.
5. **Implementasi & Evaluasi Keperawatan**:
   - Monitoring pemberian obat injeksi/oral sesuai instruksi dokter.

---

## 5. MODUL PEMERIKSAAN DOKTER (RME & SOAP)

### 5.1 Pemeriksaan Dokter Rawat Jalan
Menu: `Pelayanan Rawat Jalan > Pemeriksaan Rajal`
1. Dokter memilih antrean pasien di polikliniknya yang telah selesai diasesmen oleh perawat.
2. Klik tombol **Pemeriksaan**.
3. **Melihat Riwayat Medis (RME)**: Dokter dapat membaca riwayat kunjungan terdahulu, alergi, dan riwayat diagnosa.
4. **Pengisian SOAP**:
   - **S (Subjective)**: Anamnesis keluhan pasien, riwayat penyakit sekarang & keluarga.
   - **O (Objective)**: Pemeriksaan fisik lengkap per regio tubuh (kepala, leher, thoraks, abdomen, ekstremitas).
   - **A (Assessment)**: Masukkan Diagnosis Utama dan Diagnosis Sekunder dengan mengetik nama atau kode **ICD-10** (contoh: *I10 - Essential (primary) hypertension*).
   - **P (Plan)**: Rencana terapi dan tindakan medis (masukkan kode **ICD-9-CM** jika ada tindakan klinis).
5. **Permintaan Penunjang (Bila Diperlukan)**:
   - Klik tab **Order Penunjang** > pilih jenis tes Laboratorium atau Radiologi > beri catatan klinis > klik kirim.
6. **Input E-Resep**:
   - Klik tab **Resep Obat**. Pilih nama obat, bentuk sediaan, jumlah, frekuensi (contoh: 3x1 sehari), dan aturan konsumsi (sesudah makan).
7. **Simpan Pemeriksaan**:
   - Klik **Simpan Pemeriksaan Dokter**. Data secara otomatis memicu pengiriman data Encounter & Condition ke SATUSEHAT serta mengarahkan status resep ke Instalasi Farmasi.

### 5.2 Pemeriksaan Dokter IGD
Menu: `Pelayanan Gawat Darurat > Pemeriksaan IGD`
- Alur serupa dengan Rawat Jalan, namun dilengkapi penanganan kegawatdaruratan, observasi jam ke jam, dan form penentuan tindak lanjut pasien:
  - **Boleh Pulang (Rawat Jalan)**
  - **Rawat Inap (SPRI)**
  - **Rujuk ke Faskes Lain**
  - **Meninggal Dunia**

### 5.3 Visite & Pemeriksaan Rawat Inap
Menu: `Pelayanan Rawat Inap > Pemeriksaan Ranap`
- Dokter DPJP membuka daftar pasien yang dirawat di bawah tanggung jawabnya.
- Mengisi catatan visite harian pada tab **CPPT Dokter**.
- Memberikan instruksi tambahan terapi atau perubahan dosis obat pada lembar terapi.
- Saat pasien dinyatakan layak pulang, dokter mengisi **Resume Medis Pasien Pulang (Discharge Summary)** yang mencakup diagnosis akhir, riwayat tindakan, hasil lab penunjang terpenting, kondisi saat pulang, dan obat yang dibawa pulang.

---

## 6. MODUL PELAYANAN PENUNJANG (LAB & RADIOLOGI)

### 6.1 Layanan Laboratorium
Menu: `Pelayanan Penunjang > Laboratorium`
1. Buka menu **Laboratorium**. Pasien yang diorder lab oleh dokter (Rajal/IGD/Ranap) akan muncul pada tab **Daftar Permintaan Baru**.
2. Klik **Proses Sampel**: Catat waktu pengambilan sampel (darah, urine, dahak, dll.).
3. **Input Hasil Lab**:
   - Masukkan nilai hasil pemeriksaan pada masing-masing parameter (misal: Hemoglobin, Leukosit, Trombosit, Gula Darah).
   - Sistem akan menandai nilai kritis (*High / Low*) berdasarkan nilai rujukan normal.
4. Klik **Validasi & Simpan Hasil**.
5. Dokter pemeriksa di poli/ruangan dapat langsung melihat hasil lab terverifikasi di layar RME mereka tanpa harus menunggu lembar kertas diantarkan.
6. Petugas dapat mencetak **Lembar Hasil Laboratorium** resmi dengan tanda tangan penanggung jawab lab.

### 6.2 Layanan Radiologi
Menu: `Pelayanan Penunjang > Radiologi`
1. Buka menu **Radiologi**. Pasien order radiologi akan muncul di antrean.
2. Petugas radiologi melakukan tindakan foto (Rontgen Thorax, USG, CT Scan, dll.).
3. Dokter Radiolog membuka order pasien, memasukkan deskripsi bacaan ekspertise (*Kesan / Expertise Radiologi*), dan mengunggah dokumen/hasil citra jika tersedia.
4. Klik **Simpan & Selesai**. Hasil otomatis terhubung ke rekam medis elektronik pasien.

---

## 7. MODUL FARMASI & APOTEK

### 7.1 Penerimaan & Validasi E-Resep
Menu: `Farmasi & Apotek > Resep Obat Rawat Jalan / Resep IGD / Resep Ranap`
1. Petugas apotek memantau antrean resep masuk secara *real-time*.
2. Klik pada resep pasien:
   - Lakukan **Telaah Resep**: Kejelasan dosis, interaksi obat, duplikasi terapi, dan ketersediaan stok fisik obat di depo.
3. Klik tombol **Proses Resep / Racik**:
   - Sistem otomatis memotong saldo stok obat pada depo farmasi terkait.
   - Status antrean BPJS beralih ke **Task 6**.
4. **Cetak Etiket Obat**:
   - Klik tombol **Cetak Etiket**. Tempelkan etiket pada botol/plastik klip obat (mencantumkan nama pasien, nomor resep, aturan minum, tanggal kedaluwarsa).
5. **Penyerahan Obat**:
   - Panggil nomor antrean farmasi pasien.
   - Berikan Komunikasi, Informasi, dan Edukasi (KIE) kepada pasien mengenai tata cara minum obat.
   - Klik tombol **Selesai / Obat Diserahkan** (memicu pencatatan **Task 7 BPJS**).

### 7.2 Penjualan Obat Bebas (OTC / Apotek Luar)
Menu: `Farmasi & Apotek > Penjualan Obat (OTC)`
1. Buka menu **Penjualan Obat**.
2. Masukkan nama pembeli umum (opsional).
3. Pilih obat bebas yang dibeli, tentukan jumlah/kuantitas.
4. Masukkan nominal uang yang diterima, klik **Simpan & Cetak Struk Penjualan**.

### 7.3 Pengelolaan Master Obat, Stok Opname, & Mutasi Depo
- **Data Obat & KFA** (`Farmasi & Apotek > Data Obat & KFA`): Menambah obat baru, harga beli, harga jual, aturan dosis, serta pemetaan ke kode **KFA (Kamus Farmasi & Alat Kesehatan)** Kemenkes untuk bridging SATUSEHAT.
- **Pemesanan Obat (PO)**: Membuat surat pemesanan obat ke supplier distributor farmasi resmi.
- **Stok Opname**: Pengecekan fisik rutin untuk mencocokkan stok fisik di gudang dengan catatan sistem.
- **Mutasi Antar Depo**: Pemindahan stok obat dari Gudang Utama ke Depo Rawat Jalan, Depo IGD, atau Depo Rawat Inap.

---

## 8. MODUL KASIR & KEUANGAN

### 8.1 Transaksi Kasir & Pembayaran
Menu: `Pelayanan Rawat Jalan / IGD / Ranap > Kasir` atau `Keuangan > Transaksi Penjualan & Kasir`
1. Buka menu Kasir sesuai unit layanan.
2. Cari nama pasien atau no. registrasi kunjungan.
3. Sistem secara otomatis mengakumulasikan seluruh komponen billing:
   - Jasa konsultasi & visite dokter
   - Tindakan medis & keperawatan
   - Biaya pemeriksaan laboratorium & radiologi
   - Total harga resep obat farmasi
   - Biaya kamar & perawatan rawat inap (bila ranap)
4. Tentukan metode pembayaran:
   - **Pasien BPJS / Asuransi**: Tagihan akan dialokasikan ke klaim piutang penjamin.
   - **Pasien Umum**: Pilih pembayaran Tunai, Kartu Debit, QRIS, atau Transfer Bank.
5. Masukkan nominal pembayaran dan klik **Proses Bayar**.

### 8.2 Cetak Kwitansi & Rincian Biaya
- Klik **Cetak Kwitansi** untuk tanda bukti sah pembayaran.
- Klik **Cetak Rincian Biaya** untuk lembar transparan rincian penggunaan layanan dan obat kepada pasien/keluarga.

---

## 9. MODUL REKAM MEDIS & CASEMIX

### 9.1 Manajemen Rekam Medis Elektronik (RME)
Menu: `Rekam Medis & Casemix > Rekam Medis IGD / Rajal / Ranap`
1. Petugas rekam medis melakukan telaah berkas rekam medis setelah pasien selesai dilayani.
2. Memastikan kelengkapan berkas klinis (resume medis terisi, diagnosis bertaraf ICD-10, tindakan memiliki ICD-9-CM, serta tanda tangan digital/verifikasi dokter).
3. Melakukan audit kelengkapan berkas RME untuk akreditasi rumah sakit.

### 9.2 Pengkodean ICD-10 & Casemix (INA-CBG)
Menu: `Rekam Medis & Casemix > Data Casemix`
1. Tim Casemix membuka daftar pasien yang siap diklaimkan ke BPJS.
2. Melakukan verifikasi kode ICD-10 dan ICD-9-CM yang dimasukkan dokter pemeriksa:
   - Dapat disesuaikan bila kaidah koding memerlukan diagnosis utama yang lebih spesifik agar klaim tidak *pending* (*dispute klaim*).
3. Melakukan *Grouping INA-CBG* untuk mengetahui kode CBG dan tarif klaim paket rumah sakit.
4. Mengunggah atau mencetak berkas pendukung klaim (SEP, Resume Medis, Laporan Operasi/Tindakan, Hasil Lab/Rad, Bukti Penyerahan Obat).

---

## 10. MODUL INTEGRASI EKSTERNAL (BRIDGING)

### 10.1 Bridging BPJS Kesehatan
1. **Antrean Online (Mobile JKN)**:
   - Kelola jadwal dokter di `Antrian BPJS > Jadwal Dokter`.
   - Update waktu tunggu otomatis lewat alur Task ID (Task 1 s.d. 7).
   - Pantau performa antrean di `Dashboard Tanggal` dan `Dashboard Bulan`.
2. **VClaim BPJS**:
   - Pembuatan SEP Rawat Jalan & Rawat Inap secara instan dari SIMRS.
   - Pembuatan Surat Kontrol & SPRI langsung terhubung ke database BPJS.
   - Lembar Pengajuan Klaim (LPK) untuk proses finalisasi berkas tagihan rumah sakit.
3. **Aplicares**:
   - Menghubungkan informasi ketersediaan tempat tidur RS secara real-time ke portal BPJS Kesehatan nasional.

### 10.2 Bridging SATUSEHAT Kemenkes RI
Menu: `Satu Sehat`
1. Pastikan kredensial SATUSEHAT (Organization ID, Client ID, Client Secret) telah aktif di **Pengaturan Satu Sehat**.
2. Modul ini melakukan sinkronisasi otomatis standar HL7 FHIR:
   - **Patient**: Verifikasi NIK pasien ke master database Kemenkes.
   - **Practitioner**: Menghubungkan ID dokter/perawat (IHS Number).
   - **Location**: Pemetaan unit/ruangan rumah sakit.
   - **Encounter**: Kunjungan pasien datang, sedang diperiksa, dan pulang.
   - **Condition**: Diagnosa ICD-10 yang diinput dokter.
3. Jika terdapat data gagal kirim, buka menu **Encounter** atau **Condition**, pilih data bersangkutan, lalu klik tombol **Kirim Ulang / Sinkronisasi**.

---

## 11. MODUL KEPEGAWAIAN & PRESENSI

### 11.1 Master Data Pegawai & Tenaga Kesehatan
Menu: `Kepegawaian > Data Pegawai / Dokter / Perawat / Apoteker`
- Mengelola data identitas kepegawaian (NIP, STR, SIP dokter/perawat, jabatan, status kepegawaian).
- Menentukan jadwal praktik dokter per poliklinik untuk referensi pendaftaran dan antrean.

### 11.2 Jadwal Shift & Presensi Berbasis Lokasi (GPS)
Menu: `Absensi > Proses Absensi / Jadwal Absensi`
1. Atur pola shift (Pagi, Siang, Malam, Non-Shift) pada **Shift Absensi**.
2. Tentukan radius toleransi lokasi kantor/rumah sakit pada **Lokasi Absensi**.
3. Pegawai melakukan absensi masuk & pulang lewat aplikasi di perangkat kerja atau smartphone dengan mengizinkan akses lokasi (GPS):
   - Klik **Absensi Masuk** / **Absensi Pulang**.
   - Sistem memverifikasi kecocokan lokasi dan waktu shift.
4. HRD/Kepegawaian dapat mengunduh **Laporan Absensi** bulanan untuk perhitungan kehadiran dan payroll.

---

## 12. ADMINISTRASI SISTEM & HAK AKSES

### 12.1 Manajemen Pengguna & Role Permission
Menu: `Pengaturan > User` & `Pengaturan > Role & Permission`
1. **User Baru**:
   - Masukkan nama lengkap, email/username, dan password.
   - Tentukan Role akun (misal: *Pendaftaran*, *Perawat*, *Dokter*, *Farmasi*, *Kasir*, dll.).
2. **Role & Permission**:
   - Hak akses telah dikonfigurasi secara ketat menggunakan Spatie Permission.
   - Contoh: User ber-role *Dokter* hanya dapat mengakses modul pemeriksaan medis, tidak dapat membuka modul kasir atau pengaturan sistem.

### 12.2 Pengaturan Aplikasi & Log Aktivitas (Audit Trail)
- **Pengaturan Aplikasi** (`Pengaturan > Pengaturan Aplikasi`): Mengatur identitas rumah sakit (Nama RS, Alamat, No. Telp, Logo RS) yang akan muncul pada kop cetakan surat, resep, kwitansi, dan resume medis.
- **Log Aktivitas** (`User > Log Aktifitas`): Merekam jejak audit setiap penambahan (*create*), pengubahan (*update*), dan penghapusan (*delete*) data medis dan transaksi guna menjaga keamanan dan akuntabilitas data SIMRS sesuai regulasi perundangan.

---

## 13. TANYA JAWAB (FAQ) & TROUBLESHOOTING

| Masalah / Pertanyaan | Kemungkinan Penyebab | Solusi Penanganan |
| :--- | :--- | :--- |
| **Tiket antrean di anjungan tidak keluar saat dicetak** | Printer thermal kehabisan kertas, kabel USB longgar, atau driver error. | Periksa lampu indikator printer. Isi ulang kertas thermal, periksa koneksi kabel USB printer ke mesin kiosk, lalu coba cetak ulang. |
| **Data pasien BPJS tidak muncul saat ditarik SEP-nya** | Masa berlaku rujukan Faskes 1 habis (lebih dari 90 hari) atau kartu BPJS non-aktif karena tunggakan. | Cek status kepesertaan di menu `VClaim > Peserta BPJS`. Jika rujukan habis, arahkan pasien mengurus perpanjangan rujukan di FKTP/Puskesmas. |
| **Dokter tidak dapat menemukan nama obat di E-Resep** | Stok obat di depo poliklinik berstatus 0 (habis) atau obat belum terdaftar di Master Obat. | Hubungi bagian Farmasi untuk memastikan stok obat telah di-mutasi ke depo poli tersebut atau periksa penulisan nama generik/paten. |
| **Tombol Simpan tidak merespon atau muncul tanda merah** | Terdapat field wajib (*mandatory*) yang belum terisi. | Periksa input formulir yang memiliki tanda bintang (*) atau border merah, lengkapi data yang kurang, lalu klik simpan kembali. |
| **Data Encounter SATUSEHAT berstatus Gagal / Error** | NIK pasien belum valid di Dukcapil, ID Practitioner belum terisi, atau token Kemenkes kedaluwarsa. | Buka menu `Satu Sehat > Token` untuk memperbarui token. Pastikan NIK pasien dan NIK tenaga medis telah terverifikasi di profil. |
| **Lupa Password Akun SIMRS** | Pengguna lupa kredensial login. | Hubungi Administrator SIMRS (IT Rumah Sakit) untuk melakukan reset password melalui menu `Pengaturan > User`. |

---
*Buku Panduan ini dapat diperbarui sewaktu-waktu sesuai penambahan fitur dan pembaruan regulasi Kemenkes RI / BPJS Kesehatan.*

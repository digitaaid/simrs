# 10. Modul Integrasi BPJS & SATUSEHAT

[⬅️ Bab Sebelumnya](09-modul-rekam-medis-dan-casemix.md) | [🏠 Beranda](README.md) | [Bab Selanjutnya ➡️](11-modul-kepegawaian-dan-absensi.md)

---

## 10.1 Integrasi Eksternal BPJS Kesehatan
SIMRS telah terhubung secara resmi dengan berbagai layanan Web Service (API) BPJS Kesehatan:

### 1. Antrean Online & Mobile JKN (`Antrian BPJS`)
- **Referensi Poli & Dokter**: Sinkronisasi master data poli dan dokter ke server BPJS.
- **Jadwal Dokter**: Memperbarui kuota dan jam pelayanan dokter praktik agar pasien dapat mengambil nomor antrean dari aplikasi Mobile JKN.
- **Task ID Service**: Mengirim waktu tunggu dari Task 1 hingga Task 7 secara otomatis.
- **Dashboard Waktu Tunggu**: Memonitor rata-rata waktu tunggu pasien di admisi, poli, dan farmasi.

### 2. VClaim BPJS (`VClaim BPJS`)
- **Penerbitan SEP (Surat Eligibilitas Peserta)**: Terbit otomatis saat pasien mendaftar di loket.
- **Surat Kontrol & Rujukan**: Pembuatan surat kontrol pasien rawat jalan langsung dari SIMRS tanpa harus membuka portal VClaim terpisah.
- **Monitoring Klaim**: Memantau status klaim yang telah diajukan ke BPJS.

### 3. Aplicares BPJS (`Aplicares BPJS`)
- Menghubungkan informasi ketersediaan kamar rawat inap dan tempat tidur kosong secara langsung ke portal informasi publik BPJS Kesehatan.

---

## 10.2 Integrasi & Pengiriman SATUSEHAT Kemenkes RI
Menu: `Satu Sehat`

Berdasarkan Permenkes No. 24 Tahun 2022 tentang Rekam Medis, SIMRS terhubung dengan platform **SATUSEHAT Kemenkes RI** menggunakan standar **HL7 FHIR**. Berikut langkah-langkah persiapan hingga pengiriman data kunjungan Rawat Jalan ke SATUSEHAT:

### A. Prasyarat & Sinkronisasi Master Resource FHIR
Sebelum mengirim data kunjungan/rekam medis, pastikan identitas master telah terhubung (*mapped*) dengan IHS ID SATUSEHAT:
1. **Pengaturan Satu Sehat** (`Satu Sehat > Pengaturan Satu Sehat` / `/satusehat/pengaturan`) & **Token** (`/satusehat/token`):
   - Pastikan *Organization ID*, *Client ID*, dan *Client Secret* sesuai lingkungan (Staging / Production) dan token OAuth2 aktif.
2. **Data Master FHIR** (`Satu Sehat > Data Master FHIR` / `/satusehat/master-resource`), **Organization** (`/satusehat/organization`), & **Location** (`/satusehat/location`):
   - Pastikan **Organization ID** rumah sakit dan **Location ID** setiap unit/poliklinik tujuan sudah terisi.
3. **Patient** (`Satu Sehat > Patient` / `/satusehat/patient`):
   - Sinkronkan **Patient ID (IHS Number)** pasien menggunakan **NIK** agar data pasien teridentifikasi di SATUSEHAT.
4. **Practitioner** (`Satu Sehat > Practitioner` / `/satusehat/practitioner`):
   - Sinkronkan **Practitioner ID (IHS Number)** dokter DPJP dan perawat menggunakan **NIK**.

### B. Pengiriman Encounter & Bundle ERM Rawat Jalan
Menu: `Satu Sehat > Encounter` (`/satusehat/encounter`)

1. **Buka Daftar Encounter**:
   - Filter berdasarkan **Tanggal Periksa**, **Jenis Pelayanan** (`Rawat Jalan (AMB)`, `IGD (EMER)`, atau `Rawat Inap (IMP)`), **Status Sync**, atau pencarian nama/No. RM pasien.
   - Untuk kirim cepat Encounter baru, gunakan tombol **Kirim Encounter** pada daftar kunjungan.
2. **Buka Detail Encounter (`/satusehat/encounter/{idencounter}`)**:
   - Pada panel navigasi kiri, periksa indikator kesiapan:
     - **Identitas & Master ID**: Memastikan `Organization ID`, `Patient ID (IHS)`, `Practitioner ID Dokter`, dan `Location ID Unit` berstatus **Siap**.
     - **Checklist FHIR**: Menampilkan ringkasan kelengkapan resource yang siap dikirim.
3. **Lengkapi & Kirim ERM SatuSehat Rajal (`#erm-satusehat-rajal`)**:
   - Pada kunjungan Rawat Jalan (`AMB`), sistem menyediakan form **ERM SatuSehat Rajal** yang menarik data dari Asesmen Perawat dan Pemeriksaan Dokter:
     - **Anamnesis & SNOMED-CT**: Keluhan utama, keluhan penyerta, riwayat penyakit, riwayat alergi, riwayat pengobatan, dan status psikologi.
     - **Tanda Vital, Kesadaran & Antropometri (Observation LOINC)**: Tingkat kesadaran, tekanan darah (sistole/diastole), nadi, pernapasan, suhu, SpO2, berat badan, tinggi badan, dan BMI.
     - **Diagnosis, Rasional Klinis & Prognosis**: Kode **ICD-10** utama/sekunder, diagnosa dokter, rasional klinis, dan prognosis (SNOMED-CT).
     - **Tindakan, Rencana, Diet, Edukasi & Tindak Lanjut**: Kode tindakan **ICD-9-CM**, rencana medis, instruksi diet, edukasi, serta jadwal kontrol.
     - **Pemulangan & Kondisi Keluar**: Waktu pulang, cara pulang, dan kondisi saat keluar.
   - Klik **Simpan ERM** bila ada penyesuaian data, lalu klik **Kirim Bundle Rajal**.
   - Sistem membentuk dan mengirimkan satu **FHIR Bundle** terintegrasi yang mencakup resource:
     - `Encounter` (kunjungan Rawat Jalan / `AMB`)
     - `Condition` (diagnosis ICD-10)
     - `Observation` (TTV & antropometri LOINC)
     - `AllergyIntolerance` (riwayat alergi)
     - `ClinicalImpression` (rasional klinis & prognosis)
     - `Procedure` (tindakan ICD-9-CM)
     - `CarePlan` (rencana terapi, diet, edukasi, kontrol)
4. **Penunjang, Farmasi (KFA) & Condition Terpisah**:
   - Cek bagian **Diagnosis (Condition)** (atau menu `Satu Sehat > Condition` di `/satusehat/condition`) dan tombol **Kirim Condition** bila perlu sinkronisasi terpisah.
   - Cek bagian **Penunjang (Lab/Rad)** dan **Farmasi & Obat (KFA)** untuk memastikan order penunjang dan item obat telah terpetakan ke kode **KFA** (*Kamus Farmasi dan Alat Kesehatan*).
5. **Pantau Riwayat Log (`#log-satusehat`)**:
   - Setiap percobaan pengiriman (berhasil maupun gagal) tercatat pada bagian **Riwayat Log**. Jika terjadi kegagalan pengiriman akibat kendala jaringan atau data master belum lengkap, perbaiki data yang kurang lalu lakukan **Kirim Ulang**.

---

[⬅️ Bab Sebelumnya](09-modul-rekam-medis-dan-casemix.md) | [Lanjut ke 11. Modul Kepegawaian & Presensi GPS ➡️](11-modul-kepegawaian-dan-absensi.md)

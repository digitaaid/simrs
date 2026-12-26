# Dokumentasi API Bridging VClaim 2.0 BPJS Kesehatan

Dokumen ini merangkum seluruh katalog Web Service **VClaim 2.0** (Trust Mark BPJS Kesehatan) beserta aturan autentikasi, dekripsi response, dan alur validasi dari *Pedoman Pengembangan Bridging System VClaim Versi 2.0*.

> Versi JSON terstruktur tersedia di: `docs/bpjs-vclaim-api-spec.json`

---

## 1. Autentikasi & Signature (`Create Signature`)

Setiap request ke Web Service VClaim wajib menyertakan 4 HTTP Header berikut:
```http
X-cons-id: {consumerID}
X-timestamp: {unix_timestamp_utc_seconds}
X-signature: {Base64(HMAC-SHA256(consId + "&" + timestamp, consumerSecret))}
user_key: {user_key}
```
- **Content-Type**:
  - `GET`: `application/json; charset=utf-8`
  - `POST` / `PUT` / `DELETE`: `Application/x-www-form-urlencoded`
- **Rumus Timestamp (PHP)**:
  ```php
  date_default_timezone_set('UTC');
  $tStamp = strval(time() - strtotime('1970-01-01 00:00:00'));
  $signature = base64_encode(hash_hmac('sha256', $consId . "&" . $tStamp, $consumerSecret, true));
  ```

---

## 2. Dekripsi & Dekompresi Response (`How to Decrypt`)

Field `response` pada VClaim 2.0 dikembalikan dalam kondisi terenkripsi (**AES-256-CBC**) dan terkompresi (**LZ-String**).
- **Key Dekripsi**: `$key = $consId . $consumerSecret . $tStamp;` (harus menggunakan `timestamp` yang sama dengan header request).
- **Urutan Proses (PHP)**:
  1. **Decrypt AES-256-CBC**:
     ```php
     $key_hash = hex2bin(hash('sha256', $key));
     $iv = substr(hex2bin(hash('sha256', $key)), 0, 16);
     $decrypted = openssl_decrypt(base64_decode($encryptedResponse), 'AES-256-CBC', $key_hash, OPENSSL_RAW_DATA, $iv);
     ```
  2. **Decompress LZ-String**:
     ```php
     $jsonString = \LZCompressor\LZString::decompressFromEncodedURIComponent($decrypted);
     ```

---

## 3. Daftar Endpoint per Modul

### 3.1 Peserta
- `GET /Peserta/nokartu/{noKartu}/tglSEP/{yyyy-MM-dd}` — Cari peserta berdasarkan No. Kartu BPJS.
- `GET /Peserta/nik/{nik}/tglSEP/{yyyy-MM-dd}` — Cari peserta berdasarkan NIK.

### 3.2 Referensi
- `GET /referensi/diagnosa/{parameter}` — Diagnosa ICD-10.
- `GET /referensi/poli/{parameter}` — Poli.
- `GET /referensi/faskes/{namaAtauKode}/{1|2}` — Faskes (`1`: Faskes 1, `2`: Faskes 2/RS).
- `GET /referensi/dokter/pelayanan/{1|2}/tglPelayanan/{yyyy-MM-dd}/Spesialis/{kode}` — Dokter DPJP (`1`: Ranap, `2`: Rajal).
- `GET /referensi/propinsi` — Propinsi.
- `GET /referensi/kabupaten/propinsi/{kdPropinsi}` — Kabupaten.
- `GET /referensi/kecamatan/kabupaten/{kdKabupaten}` — Kecamatan.
- `GET /referensi/diagnosaprb` — Diagnosa Program PRB (`01` s/d `09`).
- `GET /referensi/obatprb/{namaObat}` — Obat Generik Program PRB.
- **Khusus LPK**: `/referensi/procedure/{param}`, `/referensi/kelasrawat`, `/referensi/dokter/{nama}`, `/referensi/spesialistik`, `/referensi/ruangrawat`, `/referensi/carakeluar`, `/referensi/pascapulang`.

### 3.3 SEP (Surat Eligibilitas Peserta)
- `POST /SEP/2.0/insert` — Insert SEP v2.0 (juga tersedia versi lama `/SEP/1.1/insert`).
- `PUT /SEP/2.0/update` — Update SEP v2.0 (versi lama `/SEP/1.1/Update`).
- `DELETE /SEP/2.0/delete` — Delete SEP v2.0 (versi lama `/SEP/Delete`).
- `GET /SEP/{noSep}` — Cari detail SEP.
- `GET /Rujukan/lastsep/norujukan/{noRujukan}` — Cari SEP terakhir berdasarkan No. Rujukan.
- `GET /sep/JasaRaharja/Suplesi/{noKartu}/tglPelayanan/{yyyy-MM-dd}` — Potensi Suplesi Jasa Raharja.
- `GET /sep/KllInduk/List/{noKartu}` — Data Induk Kecelakaan Lalu Lintas.
- `POST /Sep/pengajuanSEP` — Pengajuan SEP (`jnsPengajuan`: `1` Backdate, `2` Finger Print).
- `POST /Sep/aprovalSEP` — Approval Pengajuan SEP (RS hanya boleh approve `jnsPengajuan = 2` Finger Print; backdate di-approve KC BPJS).
- `GET /Sep/persetujuanSEP/list/bulan/{bulan}/tahun/{tahun}` — List Data Persetujuan SEP.
- `PUT /SEP/2.0/updtglplg` — Update Tanggal Pulang v2.0 (`statusPulang`: `1` Dokter, `3` APS, `4` Meninggal, `5` Lain-lain).
- `GET /Sep/updtglplg/list/bulan/{bulan}/tahun/{tahun}/{filter}` — List Data Update Tanggal Pulang.
- `GET /sep/cbg/{noSep}` — Integrasi SEP dengan INACBG 4.1.
- `GET /SEP/Internal/{noSep}` & `DELETE /SEP/Internal/delete` — Data & Hapus SEP Internal.
- `GET /SEP/FingerPrint/Peserta/{noKartu}/TglPelayanan/{tgl}` — Cek status Finger Print peserta.
- `GET /SEP/FingerPrint/List/Peserta/TglPelayanan/{tgl}` — List peserta Finger Print per tanggal.
- `GET /SEP/FingerPrint/randomquestion/faskesterdaftar/nokapst/{noKartu}/tglsep/{tgl}` — Random Question.
- `POST /SEP/FingerPrint/randomanswer` — Post Random Answer.

### 3.4 Rujukan
- `GET /Rujukan/{noRujukan}` (PCare) & `GET /Rujukan/RS/{noRujukan}` (RS) — Cari by No. Rujukan.
- `GET /Rujukan/Peserta/{noKartu}` (PCare) & `GET /Rujukan/RS/Peserta/{noKartu}` (RS) — Cari by No. Kartu (1 record).
- `GET /Rujukan/List/Peserta/{noKartu}` (PCare) & `GET /Rujukan/RS/List/Peserta/{noKartu}` (RS) — Cari by No. Kartu (Multi record).
- `POST /Rujukan/2.0/insert` & `PUT /Rujukan/2.0/Update` — Insert & Update Rujukan 2.0 (`tipeRujukan`: `0` Penuh, `1` Partial, `2` Balik PRB).
- `DELETE /Rujukan/delete` — Hapus Rujukan.
- `POST /Rujukan/Khusus/insert`, `POST /Rujukan/Khusus/delete`, `GET /Rujukan/Khusus/List/Bulan/{bulan}/Tahun/{tahun}` — Rujukan Khusus (HD/Thalasemia).
- `GET /Rujukan/ListSpesialistik/PPKRujukan/{ppk}/TglRujukan/{tgl}` — List Spesialistik Rujukan.
- `GET /Rujukan/ListSarana/PPKRujukan/{ppk}` — List Sarana Rujukan.
- `GET /Rujukan/Keluar/List/tglMulai/{tglMulai}/tglAkhir/{tglAkhir}` & `GET /Rujukan/Keluar/{noRujukan}` — Rujukan Keluar RS.
- `GET /Rujukan/JumlahSEP/{1|2}/{noRujukan}` — Jumlah SEP terbentuk (`1`: FKTP, `2`: FKRTL).

### 3.5 Rencana Kontrol & SPRI
- `POST /RencanaKontrol/insert` & `PUT /RencanaKontrol/Update` — Insert/Update Surat Kontrol.
- `POST /RencanaKontrol/v2/Insert` & `PUT /RencanaKontrol/v2/Update` — Versi 2 dengan objek `formPRB` (`kdStatusPRB` `01`–`09`).
- `DELETE /RencanaKontrol/Delete` — Hapus Surat Kontrol / SPRI.
- `POST /RencanaKontrol/InsertSPRI` & `PUT /RencanaKontrol/UpdateSPRI` — Insert/Update SPRI (Rawat Inap, memakai `noKartu`).
- `GET /RencanaKontrol/nosep/{noSep}` — Cari SEP untuk Rencana Kontrol.
- `GET /RencanaKontrol/noSuratKontrol/{noSuratKontrol}` — Cari detail Surat Kontrol / SPRI.
- `GET /RencanaKontrol/ListRencanaKontrol/Bulan/{mm}/Tahun/{yyyy}/Nokartu/{noka}/filter/{1|2}` — List by No. Kartu.
- `GET /RencanaKontrol/ListRencanaKontrol/tglAwal/{tgl1}/tglAkhir/{tgl2}/filter/{1|2}` — List by Tanggal (`1`: tgl entri, `2`: tgl rencana kontrol).
- `GET /RencanaKontrol/ListSpesialistik/JnsKontrol/{1|2}/nomor/{noka_or_nosep}/TglRencanaKontrol/{tgl}` — List Poli/Spesialistik.
- `GET /RencanaKontrol/JadwalPraktekDokter/JnsKontrol/{1|2}/KdPoli/{kdPoli}/TglRencanaKontrol/{tgl}` — Jadwal Praktek Dokter.

### 3.6 PRB (Program Rujuk Balik)
- `POST /PRB/insert`, `PUT /PRB/Update`, `DELETE /PRB/Delete` — Kelola Surat Rujuk Balik (SRB).
- `GET /prb/{noSRB}/nosep/{noSep}` — Cari PRB by No. SRB.
- `GET /prb/tglMulai/{tglMulai}/tglAkhir/{tglAkhir}` — Cari PRB by Tanggal SRB.
- `GET /prbpotensi/tahun/{tahun}/bulan/{bulan}` — Rekap Data Peserta Potensi PRB *(New)*.

### 3.7 LPK (Lembar Pengajuan Klaim)
- `POST /LPK/insert`, `PUT /LPK/update`, `DELETE /LPK/delete` — Kelola LPK.
- `GET /LPK/TglMasuk/{tglMasuk}/JnsPelayanan/{1|2}` — Cari Data LPK (`1`: Inap, `2`: Jalan).

### 3.8 Monitoring
- `GET /Monitoring/Kunjungan/Tanggal/{tglSEP}/JnsPelayanan/{1|2}` — Data Kunjungan.
- `GET /Monitoring/Klaim/Tanggal/{tglPulang}/JnsPelayanan/{1|2}/Status/{1|2|3}` — Data Klaim (`1`: Proses Verifikasi, `2`: Pending, `3`: Klaim).
- `GET /monitoring/HistoriPelayanan/NoKartu/{noKartu}/tglMulai/{tgl1}/tglAkhir/{tgl2}` — Histori Pelayanan Peserta.
- `GET /monitoring/JasaRaharja/JnsPelayanan/{1|2}/tglMulai/{tgl1}/tglAkhir/{tgl2}` — Monitoring Klaim Jasa Raharja.

---

## 4. Ringkasan Aturan Validasi Penting (Checklist UAT VClaim 2.0)
- **Finger Print Wajib**: Poli Mata, Jantung, IRM, Hemodialisa.
- **Backdate SEP**: Rawat Jalan (> 1 hari) / Rawat Inap (> 3 hari) harus melalui `Sep/pengajuanSEP` (`jnsPengajuan=1`) dan disetujui oleh KC BPJS.
- **Naik Kelas Rawat**: Maksimal 1 tingkat di atas hak kelas peserta; `pembiayaan` & `penanggungJawab` wajib diisi.
- **Kunci Edit/Hapus**:
  - SEP tidak bisa diedit jika sudah masuk FPK / Verif Layak / Disetujui / Sudah Dirujuk; tidak bisa dihapus jika sudah dibuatkan Surat Kontrol, Rujukan Keluar, atau memiliki SEP Internal.
  - Surat Kontrol / SPRI & Rujukan Keluar RS tidak bisa diedit/dihapus jika sudah dipakai menerbitkan SEP.

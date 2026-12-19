# Web Service E-Klaim (Build 5.10.x)

> Dokumentasi resmi integrasi Web Service E-Klaim untuk Build `5.10.x` (©2025 Kementerian Kesehatan Republik Indonesia).

## Daftar Isi

- [I. Setup](#i-setup)
- [II. Web Service](#ii-web-service)
- [III. Enkripsi / Dekripsi](#iii-enkripsi--dekripsi)
- [IV. Katalog Method Web Service](#iv-katalog-method-web-service)
  - [1. Membuat klaim baru (`new_claim`)](#1-membuat-klaim-baru-new_claim)
  - [2. Update data pasien (`update_patient`)](#2-update-data-pasien-update_patient)
  - [3. Hapus data pasien (`delete_patient`)](#3-hapus-data-pasien-delete_patient)
  - [4. Mengisi/update data klaim (`set_claim_data`)](#4-mengisiupdate-data-klaim-set_claim_data)
  - [5. Set Diagnosa iDRG (`idrg_diagnosa_set`)](#5-set-diagnosa-idrg-idrg_diagnosa_set)
  - [6. Get Diagnosa iDRG (`idrg_diagnosa_get`)](#6-get-diagnosa-idrg-idrg_diagnosa_get)
  - [7. Set Prosedur iDRG (`idrg_procedure_set`)](#7-set-prosedur-idrg-idrg_procedure_set)
  - [8. Get Prosedur iDRG (`inacbg_procedure_get` / `idrg_procedure_get`)](#8-get-prosedur-idrg-inacbg_procedure_get--idrg_procedure_get)
  - [9. Grouping iDRG Stage 1 (`grouper`)](#9-grouping-idrg-stage-1-grouper)
  - [10. Finalisasi iDRG (`idrg_grouper_final`)](#10-finalisasi-idrg-idrg_grouper_final)
  - [11. Re-edit coding iDRG (`idrg_grouper_reedit`)](#11-re-edit-coding-idrg-idrg_grouper_reedit)
  - [12. Import Coding iDRG ke INACBG (`idrg_to_inacbg_import`)](#12-import-coding-idrg-ke-inacbg-idrg_to_inacbg_import)
  - [13. Set Diagnosa INACBG (`inacbg_diagnosa_set`)](#13-set-diagnosa-inacbg-inacbg_diagnosa_set)
  - [14. Set Prosedur INACBG (`inacbg_procedure_set`)](#14-set-prosedur-inacbg-inacbg_procedure_set)
  - [15. Grouping INACBG Stage 1 (`grouper`)](#15-grouping-inacbg-stage-1-grouper)
  - [16. Grouping INACBG Stage 2 (`grouper`)](#16-grouping-inacbg-stage-2-grouper)
  - [17. Finalisasi INACBG (`inacbg_grouper_final`)](#17-finalisasi-inacbg-inacbg_grouper_final)
  - [18. Re-edit coding INACBG (`inacbg_grouper_reedit`)](#18-re-edit-coding-inacbg-inacbg_grouper_reedit)
  - [19. Finalisasi Klaim (`claim_final`)](#19-finalisasi-klaim-claim_final)
  - [20. Re-edit Klaim (`reedit_claim`)](#20-re-edit-klaim-reedit_claim)
  - [21. Kirim online klaim kolektif (`send_claim`)](#21-kirim-online-klaim-kolektif-send_claim)
  - [22. Kirim online klaim individual (`send_claim_individual`)](#22-kirim-online-klaim-individual-send_claim_individual)
  - [23. Get data detail per klaim (`get_claim_data`)](#23-get-data-detail-per-klaim-get_claim_data)
  - [24. Mengambil status per klaim (`get_claim_status`)](#24-mengambil-status-per-klaim-get_claim_status)
  - [25. Hapus klaim (`delete_claim`)](#25-hapus-klaim-delete_claim)
  - [26. Cetak klaim (`claim_print`)](#26-cetak-klaim-claim_print)
  - [27. Pencarian diagnosa iDRG (`search_diagnosis_inagrouper`)](#27-pencarian-diagnosa-idrg-search_diagnosis_inagrouper)
  - [28. Pencarian prosedur iDRG (`search_procedures_inagrouper`)](#28-pencarian-prosedur-idrg-search_procedures_inagrouper)
  - [29. Pencarian diagnosa INACBG (`search_diagnosis`)](#29-pencarian-diagnosa-inacbg-search_diagnosis)
  - [30. Pencarian prosedur INACBG (`search_procedures`)](#30-pencarian-prosedur-inacbg-search_procedures)
  - [31. Generate nomor pengajuan klaim (`generate_claim_number`)](#31-generate-nomor-pengajuan-klaim-generate_claim_number)
  - [32. Validasi Nomor Register SITB (`sitb_validate`)](#32-validasi-nomor-register-sitb-sitb_validate)
  - [33. Membatalkan validasi Nomor Register SITB (`sitb_invalidate`)](#33-membatalkan-validasi-nomor-register-sitb-sitb_invalidate)
- [V. Daftar Kode Error](#v-daftar-kode-error)
- [VI. Daftar Kode Ungroupable and Unrelated](#vi-daftar-kode-ungroupable-and-unrelated)
- [VII. Alur Dasar Integrasi (Basic Integration Flow)](#vii-alur-dasar-integrasi-basic-integration-flow)
- [IX. Alur Integrasi dengan SITB](#ix-alur-integrasi-dengan-sitb)
- [X. Changelog](#x-changelog)
- [XI. Katalog Fungsi Enkripsi / Dekripsi](#xi-katalog-fungsi-enkripsi--dekripsi)
- [Daftar Pustaka](#daftar-pustaka)

---

## I. Setup

Integrasi dengan SIMRS dipersyaratkan menggunakan data yang terenkripsi dengan *symmetric encryption algorithm*. Untuk itu **Encryption Key** harus di-*generate* terlebih dahulu melalui menu **Setup → Integrasi → SIMRS**:

1. Klik tombol **Generate Key** untuk membuat Encryption Key.
2. Klik tombol **Ya (Generate)** pada dialog konfirmasi (bertujuan menjaga agar Encryption Key tidak sembarangan diubah tanpa sengaja).
3. Pada dialog re-konfirmasi, masukkan kode **Captcha** yang tertera pada gambar dan masukkan **Password** Anda, lalu klik **Ya (Generate)**.
4. Encryption Key akan di-*generate* oleh Aplikasi E-Klaim dan tersimpan di dalam database untuk digunakan dalam proses enkripsi/dekripsi pada setiap pemanggilan dan response dari Web Service.

> **Keamanan:** Jaga kerahasiaan Encryption Key. Untuk operasional selanjutnya, disarankan me-generate ulang Encryption Key secara periodik sebulan sekali dan menyesuaikannya kembali di dalam SIMRS.

### Skema Alur Pertukaran Data

```mermaid
flowchart LR
    subgraph SIMRS
        S1["Generate Request"] --> S2["JSON Encode"]
        S2 --> S3["Encrypt with Encryption Key"]
        S3 --> S4["Send to E-Klaim"]
        S5["Decrypt with Encryption Key"] --> S6["JSON Decode"]
        S6 --> S7["Process Response"]
    end
    subgraph E_Klaim["E-Klaim"]
        E1["Decrypt with Encryption Key"] --> E2["JSON Decode"]
        E2 --> E3["Process Request"]
        E3 --> E4["JSON Encode"]
        E4 --> E5["Encrypt with Encryption Key"]
        E5 --> E6["Send to SIMRS"]
    end
    S4 --> E1
    E6 --> S5
```

---

## II. Web Service

Web Service Aplikasi E-Klaim dapat diakses pada endpoint:

```text
http://alamat_server_aplikasi/E-Klaim/ws.php
```

Sesuaikan `alamat_server_aplikasi` dengan IP address server E-Klaim.

### Mode Debug (Pengembangan)

Untuk keperluan pengembangan integrasi, endpoint dapat ditambahkan parameter `mode=debug`:

```text
http://alamat_server_aplikasi/E-Klaim/ws.php?mode=debug
```

Aktifkan mode debug di file `C:\E-Klaim\server.ini` pada segmen `[web_service]`:

```ini
[web_service]
enable_debug = 1
```

> **Peringatan:** Dengan mode debug, pemanggilan dan response tidak perlu dienkripsi. Penggunaan mode debug **tidak diperbolehkan** untuk operasional karena berpotensi menjadi lubang keamanan.

---

## III. Enkripsi / Dekripsi

Untuk setiap response web service yang bukan mode debug, response akan selalu terenkripsi. Contoh format terenkripsi:

```text
----BEGIN ENCRYPTED DATA----
/KsK5I2TcjfU6gu2pBwjANNvPRUrrpmqVgLkIZdUyUts1hz9xSk9ECgjgMu5UBqSOeymPAA+DGF+
M32WFSIr0dj/ctsKXTJEYupxVBQ5Fxe8pwEbheIEPMXlr2Z/ZsCqZvHQpPknNySiwnKrX/9sZSMj
9pCWY9Al1Gz9mSenkAsaGab9FkjZwOP7K4ERA/dxIrcNMFJUj36X/yvspM+VQOit4GNvqOduoSv7
Ckn5g3U+fdA80C5RpvKHTogd2AWwtc+1lWCL1bCc1Qj3BeCop1h8o/okYJdboZE63stYek1IyVeV
----END ENCRYPTED DATA----
```

Untuk melakukan dekripsi, hilangkan baris pertama `----BEGIN ENCRYPTED DATA----` dan baris terakhir `----END ENCRYPTED DATA----` terlebih dahulu.

### Contoh Implementasi PHP (OpenSSL + cURL)

```php
<?php
// Encryption Function
function inacbg_encrypt($data, $key)
{
    /// make binary representation of $key
    $key = hex2bin($key);
    /// check key length, must be 256 bit or 32 bytes
    if (mb_strlen($key, "8bit") !== 32) {
        throw new Exception("Needs a 256-bit key!");
    }
    /// create initialization vector
    $iv_size = openssl_cipher_iv_length("aes-256-cbc");
    $iv = openssl_random_pseudo_bytes($iv_size); // disarankan diganti random_bytes() pada PHP <= 5.6.10
    /// encrypt
    $encrypted = openssl_encrypt(
        $data,
        "aes-256-cbc",
        $key,
        OPENSSL_RAW_DATA,
        $iv
    );
    /// create signature, against padding oracle attacks
    $signature = mb_substr(hash_hmac(
        "sha256",
        $encrypted,
        $key,
        true
    ), 0, 10, "8bit");
    /// combine all, encode, and format
    $encoded = chunk_split(base64_encode($signature . $iv . $encrypted));
    return $encoded;
}

// Decryption Function
function inacbg_decrypt($str, $strkey)
{
    /// make binary representation of $key
    $key = hex2bin($strkey);
    /// check key length, must be 256 bit or 32 bytes
    if (mb_strlen($key, "8bit") !== 32) {
        throw new Exception("Needs a 256-bit key!");
    }
    /// calculate iv size
    $iv_size = openssl_cipher_iv_length("aes-256-cbc");
    /// breakdown parts
    $decoded = base64_decode($str);
    $signature = mb_substr($decoded, 0, 10, "8bit");
    $iv = mb_substr($decoded, 10, $iv_size, "8bit");
    $encrypted = mb_substr($decoded, $iv_size + 10, NULL, "8bit");
    /// check signature, against padding oracle attack
    $calc_signature = mb_substr(hash_hmac(
        "sha256",
        $encrypted,
        $key,
        true
    ), 0, 10, "8bit");
    if (!inacbg_compare($signature, $calc_signature)) {
        return "SIGNATURE_NOT_MATCH"; /// signature doesn't match
    }
    $decrypted = openssl_decrypt(
        $encrypted,
        "aes-256-cbc",
        $key,
        OPENSSL_RAW_DATA,
        $iv
    );
    return $decrypted;
}

/// Compare Function
function inacbg_compare($a, $b)
{
    /// compare individually to prevent timing attacks
    if (strlen($a) !== strlen($b)) {
        return false;
    }
    $result = 0;
    for ($i = 0; $i < strlen($a); $i++) {
        $result |= ord($a[$i]) ^ ord($b[$i]);
    }
    return $result == 0;
}
```

#### Contoh Pemanggilan dengan PHP cURL

```php
<?php
$key = "5cb7e8e7d0f6d15a9c986f4accc5022893938092039..."; // 64 char hex (256-bit)

$ws_query["metadata"]["method"] = "claim_print";
$ws_query["data"]["nomor_sep"] = "16120507422";
$json_request = json_encode($ws_query);

$payload = inacbg_encrypt($json_request, $key);
$header = array("Content-Type: application/x-www-form-urlencoded");
$url = "http://192.168.56.101/E-Klaim/ws.php";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_HEADER, 0);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

$response = curl_exec($ch);

// Hilangkan header/footer encrypted data
$first = strpos($response, "\n") + 1;
$last = strrpos($response, "\n") - 1;
$response = substr($response, $first, strlen($response) - $first - $last);

$response = inacbg_decrypt($response, $key);
$msg = json_decode($response, true);

// Contoh untuk claim_print (base64 PDF)
$pdf = base64_decode($msg["data"]);
header("Content-type:application/pdf");
header("Content-Disposition:attachment;filename='klaim.pdf'");
echo $pdf;
```

> **Catatan:** Untuk fungsi `openssl_random_pseudo_bytes`, disarankan diganti dengan `random_bytes()` dari package `paragonie/random_compat` terutama untuk PHP versi 5.6.10 ke bawah (terkait PHP bug #70014).

---

## IV. Katalog Method Web Service

Khusus untuk semua field dalam `metadata` adalah **mandatory**.
Disarankan untuk mencoba web service dengan **Postman** untuk melacak jika terjadi kendala atau error.

Kecuali dinyatakan lain pada penjelasan method di bawah, response standar untuk setiap method adalah:

```json
{
  "metadata": {
    "code": 200,
    "message": "OK"
  }
}
```

Contoh response kesalahan:

```json
{
  "metadata": {
    "code": 400,
    "message": "Nomor SEP terduplikasi",
    "error_no": "E2003"
  },
  "duplicate": [
    {
      "nama_pasien": "TEST PASIEN",
      "nomor_rm": "3849988",
      "tgl_masuk": "2016-12-19 21:10:07"
    },
    {
      "nama_pasien": "TEST TEST",
      "nomor_rm": "3887726",
      "tgl_masuk": "2016-12-23 04:48:53"
    }
  ]
}
```

---

### 1. Membuat klaim baru (`new_claim`)

Membuat klaim baru dan registrasi pasien jika belum ada.

- **Mandatory:** `nomor_kartu`, `nomor_sep`, `nomor_rm`, `nama_pasien`, `tgl_lahir`, `gender`

**Request Body:**

```json
{
  "metadata": {
    "method": "new_claim"
  },
  "data": {
    "nomor_kartu": "0000668870001",
    "nomor_sep": "0001R0016120507422",
    "nomor_rm": "123-45-67",
    "nama_pasien": "NAMA TEST PASIEN",
    "tgl_lahir": "1940-01-01 02:00:00",
    "gender": 2
  }
}
```

**Response:**

```json
{
  "metadata": {
    "code": 200,
    "message": "Ok"
  },
  "response": {
    "patient_id": 453,
    "admission_id": 1,
    "hospital_admission_id": 678
  }
}
```

**Response jika ada duplikasi nomor SEP:**

```json
{
  "metadata": {
    "code": 400,
    "message": "Duplikasi nomor SEP",
    "error_no": "E2007"
  },
  "duplicate": [
    {
      "nama_pasien": "TEST PASIEN",
      "nomor_rm": "3849988",
      "tgl_masuk": "2016-12-19 21:10:07"
    },
    {
      "nama_pasien": "TEST TEST",
      "nomor_rm": "3887726",
      "tgl_masuk": "2016-12-23 04:48:53"
    }
  ]
}
```

**Keterangan Parameter:**
- `nomor_kartu`: Nomor Kartu peserta JKN.
- `nomor_sep`: Nomor SEP. Khusus pasien jenis berikut, Nomor SEP diperoleh dari method `generate_claim_number`:
  - `JAMINAN COVID-19`
  - `JAMINAN KIPI`
  - `JAMINAN BAYI BARU LAHIR`
  - `JAMINAN CO-INSIDENSE`
- `nomor_rm`: Nomor rekam medis pasien.
- `nama_pasien`: Nama lengkap pasien.
- `tgl_lahir`: Tanggal lahir pasien format `"YYYY-MM-DD hh:mm:ss"`.
- `gender`: Jenis kelamin (`1` = Laki-laki, `2` = Perempuan).

---

### 2. Update data pasien (`update_patient`)

**Request Body:**

```json
{
  "metadata": {
    "method": "update_patient",
    "nomor_rm": "123-45-67"
  },
  "data": {
    "nomor_kartu": "0000668800001",
    "nomor_rm": "123-45-76",
    "nama_pasien": "NAMA TEST PASIEN",
    "tgl_lahir": "1940-01-01 02:00:00",
    "gender": 2
  }
}
```

---

### 3. Hapus data pasien (`delete_patient`)

- **Mandatory:** `nomor_rm`, `coder_nik`

**Request Body:**

```json
{
  "metadata": {
    "method": "delete_patient"
  },
  "data": {
    "nomor_rm": "123-45-67",
    "coder_nik": "123123123123"
  }
}
```

**Keterangan Parameter:**
- `coder_nik`: NIK yang tersimpan pada data **Personnel Registration** di aplikasi E-Klaim. Coder harus sudah terdaftar pada aplikasi E-Klaim.

---

### 4. Mengisi/update data klaim (`set_claim_data`)

- **Mandatory:** `coder_nik`, `payor_id` (mandatory sejak v5.4.11)

**Request Body:**

```json
{
  "metadata": {
    "method": "set_claim_data",
    "nomor_sep": "0001R0016120507422"
  },
  "data": {
    "nomor_sep": "0001R0016120507422",
    "nomor_kartu": "233333",
    "tgl_masuk": "2023-01-25 12:55:00",
    "tgl_pulang": "2023-01-31 09:55:00",
    "cara_masuk": "gp",
    "jenis_rawat": "1",
    "kelas_rawat": "1",
    "adl_sub_acute": "15",
    "adl_chronic": "12",
    "icu_indikator": "1",
    "icu_los": "2",
    "ventilator_hour": "5",
    "ventilator": {
      "use_ind": "1",
      "start_dttm": "2023-01-26 12:55:00",
      "stop_dttm": "2023-02-26 17:50:00"
    },
    "upgrade_class_ind": "1",
    "upgrade_class_class": "vip",
    "upgrade_class_los": "5",
    "upgrade_class_payor": "peserta",
    "add_payment_pct": "35",
    "birth_weight": "0",
    "sistole": 120,
    "diastole": 70,
    "discharge_status": "1",
    "tarif_rs": {
      "prosedur_non_bedah": "300000",
      "prosedur_bedah": "20000000",
      "konsultasi": "300000",
      "tenaga_ahli": "200000",
      "keperawatan": "80000",
      "penunjang": "1000000",
      "radiologi": "500000",
      "laboratorium": "600000",
      "pelayanan_darah": "150000",
      "rehabilitasi": "100000",
      "kamar": "6000000",
      "rawat_intensif": "2500000",
      "obat": "100000",
      "obat_kronis": "1000000",
      "obat_kemoterapi": "5000000",
      "alkes": "500000",
      "bmhp": "400000",
      "sewa_alat": "210000"
    },
    "nomor_kartu_t": "nik",
    "bayi_lahir_status_cd": 1,
    "dializer_single_use": 0,
    "kantong_darah": 1,
    "alteplase_ind": 0,
    "apgar": {
      "menit_1": {
        "appearance": 1,
        "pulse": 2,
        "grimace": 1,
        "activity": 1,
        "respiration": 1
      },
      "menit_5": {
        "appearance": 2,
        "pulse": 2,
        "grimace": 2,
        "activity": 2,
        "respiration": 2
      }
    },
    "persalinan": {
      "usia_kehamilan": "22",
      "gravida": "2",
      "partus": "4",
      "abortus": "2",
      "onset_kontraksi": "induksi",
      "delivery": [
        {
          "delivery_sequence": "1",
          "delivery_method": "vaginal",
          "delivery_dttm": "2023-01-21 17:01:33",
          "letak_janin": "kepala",
          "kondisi": "livebirth",
          "use_manual": "1",
          "use_forcep": "0",
          "use_vacuum": "1",
          "shk_spesimen_ambil": "ya",
          "shk_lokasi": "tumit",
          "shk_spesimen_dttm": "2023-11-21 18:11:33"
        },
        {
          "delivery_sequence": "2",
          "delivery_method": "vaginal",
          "delivery_dttm": "2023-01-21 17:03:49",
          "letak_janin": "lintang",
          "kondisi": "livebirth",
          "use_manual": "1",
          "use_forcep": "0",
          "use_vacuum": "0",
          "shk_spesimen_ambil": "tidak",
          "shk_alasan": "akses-sulit"
        }
      ]
    },
    "tarif_poli_eks": "100000",
    "nama_dokter": "RUDY, DR",
    "kode_tarif": "AP",
    "payor_id": "3",
    "payor_cd": "JKN",
    "cob_cd": "0001",
    "coder_nik": "123123123123"
  }
}
```

**Keterangan Parameter:**
- Parameter selain metadata dan mandatory (`coder_nik`) bersifat **opsional**: jika disertakan akan mengubah (*update/replace*), jika tidak disertakan maka tidak ada perubahan (memungkinkan pengiriman bertahap dari SIMRS).
- `tgl_masuk`: Tanggal masuk pasien untuk episode perawatan yang diklaim.
- `tgl_pulang`: Tanggal pulang.
- `cara_masuk`:
  - `gp` = Rujukan FKTP
  - `hosp-trans` = Rujukan FKRTL
  - `mp` = Rujukan Spesialis
  - `outp` = Dari Rawat Jalan
  - `inp` = Dari Rawat Inap
  - `emd` = Dari Rawat Darurat
  - `born` = Lahir di RS
  - `nursing` = Rujukan Panti Jompo
  - `psych` = Rujukan dari RS Jiwa
  - `rehab` = Rujukan Fasilitas Rehab
  - `other` = Lain-lain
- `jenis_rawat`: `1` = rawat inap, `2` = rawat jalan.
- `kelas_rawat`:
  - Rawat Inap: `3` = Kelas 3, `2` = Kelas 2, `1` = Kelas 1.
  - Rawat Jalan: `3` = regular, `1` = eksekutif.
- `adl_sub_acute`: Activities of Daily Living Score untuk pasien sub acute (`12` s/d `60`).
- `adl_chronic`: Activities of Daily Living Score untuk pasien chronic (`12` s/d `60`).
- `icu_indikator`: `"1"` jika pasien masuk ICU, `"0"` jika tidak ada perawatan ICU.
- `icu_los`: Jumlah hari rawat di ICU.
- `ventilator_hour`: Jumlah jam pemakaian ventilator jika di ICU (dipertahankan untuk *backward compatibility*).
- `ventilator`:
  - `use_ind`: `1` = ada pemakaian, `0` = tidak ada pemakaian.
  - `start_dttm`: waktu mulai (`yyyy-mm-dd hh:mm:ss`).
  - `stop_dttm`: waktu selesai (`yyyy-mm-dd hh:mm:ss`).
- **Naik Kelas** (ke-5 parameter harus disertakan bersamaan):
  - `upgrade_class_ind`: `"1"` jika ada naik kelas, `"0"` jika tidak.
  - `upgrade_class_class`: `kelas_1`, `kelas_2`, `vip` (`vvip` tidak berlaku semenjak 24 Januari 2024 merujuk KMK 3 2023).
  - `upgrade_class_los`: Integer lama hari rawat yang naik kelas.
  - `add_payment_pct`: Koefisien tambahan biaya khusus jika naik ke kelas VIP (di atas Kelas 1).
  - `upgrade_class_payor`: `"peserta"`, `"pemberi_kerja"`, atau `"asuransi_tambahan"`.
- `discharge_status`:
  - `1` = Atas persetujuan dokter
  - `2` = Dirujuk
  - `3` = Atas permintaan sendiri
  - `4` = Meninggal
  - `5` = Lain-lain
- `sistole` & `diastole`: Tekanan darah dalam mmHg.
- `dializer_single_use`: Khusus untuk hemodialisa (CBG: `N-3-15-0`): `"1"` = single use, `"0"` = multiple use.
- `apgar`: Terdiri dari `menit_1` dan `menit_5`, masing-masing memiliki `appearance`, `pulse`, `grimace`, `activity`, `respiration` (nilai `0`, `1`, atau `2`). Selalu disimpan, namun hanya diperhitungkan jika pasien berumur ≤ 1 hari.
- `persalinan`: Selalu disimpan, namun hanya diperhitungkan untuk pasien rawat inap dengan diagnosa persalinan:
  - `usia_kehamilan`: angka dalam minggu.
  - `gravida`, `partus`, `abortus`: angka.
  - `onset_kontraksi`: `spontan`, `induksi`, `non_spontan_non_induksi`.
  - `delivery`: array of objects:
    - `delivery_sequence`: urutan kelahiran dimulai dari `1`.
    - `delivery_method`: `vaginal` atau `sc`.
    - `delivery_dttm`: format `yyyy-mm-dd hh:mm:ss`.
    - `letak_janin`: `kepala`, `sungsang`, `lintang`.
    - `kondisi`: `livebirth`, `stillbirth`.
    - `use_manual`, `use_forcep`, `use_vacuum`: `0` = tidak, `1` = ya.
    - `shk_spesimen_ambil`: `"ya"`, `"tidak"`.
    - `shk_lokasi`: `"tumit"`, `"vena"`.
    - `shk_alasan`: `"tidak-dapat"`, `"akses-sulit"`.
    - `shk_spesimen_dttm`: format `yyyy-mm-dd hh:mm:ss`.
- `kantong_darah`: Jumlah kantong darah (berdampingan dengan `pelayanan_darah` pada `tarif_rs`). Dimunculkan ketika: (1) CBG `N-3-15-0`, (2) diagnosa Beta thalassaemia (`D56.1`), atau (3) diagnosa Leukimia (`C91*` - `C95*`) sesuai Permenkes RI No. 3 Tahun 2023 Pasal 45 ayat 1.
- `alteplase_ind`: `1` jika ada pemberian alteplase, `0` jika tidak. Hanya dimunculkan ketika kode CBG adalah `G-4-14-*` (Kecederaan Pembuluh Darah Otak dengan Infark, semua level).
- `tarif_rs`: Breakdown nilai integer dari `prosedur_non_bedah`, `prosedur_bedah`, `konsultasi`, `tenaga_ahli`, `keperawatan`, `penunjang`, `radiologi`, `laboratorium`, `pelayanan_darah`, `rehabilitasi`, `kamar`, `rawat_intensif`, `obat`, `obat_kronis`, `obat_kemoterapi`, `alkes`, `bmhp`, `sewa_alat`.
- `nomor_kartu_t`: Khusus pasien Jaminan COVID-19, membedakan nilai pada `nomor_kartu`: `nik`, `kitas`, `paspor`, `kartu_jkn`, `kk`, `unhcr`, `kelurahan`, `dinsos`, `dinkes`, `sjp`, `klaim_ibu` (mandatori untuk jaminan bayi baru lahir), `lainnya`.
- `bayi_lahir_status_cd`: Diisi hanya jika `payor_id = 73` (Jaminan Bayi Baru Lahir): `1` = Tanpa Kelainan, `2` = Dengan Kelainan.
- `kode_tarif`:
  - `AP` = TARIF RS KELAS A PEMERINTAH
  - `AS` = TARIF RS KELAS A SWASTA
  - `BP` = TARIF RS KELAS B PEMERINTAH
  - `BS` = TARIF RS KELAS B SWASTA
  - `CP` = TARIF RS KELAS C PEMERINTAH
  - `CS` = TARIF RS KELAS C SWASTA
  - `DP` = TARIF RS KELAS D PEMERINTAH
  - `DS` = TARIF RS KELAS D SWASTA
  - `RSCM` = TARIF RSUPN CIPTO MANGUNKUSUMO
  - `RSJP` = TARIF RSJPD HARAPAN KITA
  - `RSD` = TARIF RS KANKER DHARMAIS
  - `RSAB` = TARIF RSAB HARAPAN KITA
- `payor_id` & `payor_cd`: Diperoleh dari Aplikasi E-Klaim menu **Pengaturan dan Pemeliharaan → Setup → Jaminan** (`Payplan ID` dan `Code`, misal `3` dan `JKN`).
- `cob_cd`: Kode Coordination of Benefit (lihat menu COB). Untuk menghapus `cob_cd` dari klaim, isi dengan `"#"`.
- `coder_nik`: NIK coder yang terdaftar di Personnel Registration.

---

### 5. Set Diagnosa iDRG (`idrg_diagnosa_set`)

Kode diagnosa dicek terhadap versi **ICD-10-IM** (Indonesian Modification). Kode yang tidak terdaftar/berlaku tidak akan tersimpan.

**Request Body:**

```json
{
  "metadata": {
    "method": "idrg_diagnosa_set",
    "nomor_sep": "000R000TEST"
  },
  "data": {
    "diagnosa": "S71.0#S87.9#E11.9"
  }
}
```

**Response:**

```json
{
  "metadata": {
    "code": 200,
    "message": "Ok",
    "method": "idrg_diagnosa_set"
  },
  "data": {
    "string": "S71.0#S87.9#E11.9",
    "expanded": [
      {
        "code": "S71.0",
        "display": "Open wound of hip",
        "no": "1",
        "validcode": "1",
        "metadata": {
          "code": "200",
          "message": "Ok"
        }
      },
      {
        "code": "S87.9",
        "display": "Crushing injury of unspecified parts of knee and leg (IM)",
        "no": "2",
        "validcode": "1",
        "metadata": {
          "code": "200",
          "message": "Ok"
        }
      },
      {
        "code": "E11.9",
        "display": "Non-insulin-dependent diabetes mellitus without complications",
        "no": "3",
        "validcode": "1",
        "metadata": {
          "code": "200",
          "message": "Ok"
        }
      }
    ]
  }
}
```

---

### 6. Get Diagnosa iDRG (`idrg_diagnosa_get`)

**Request Body:**

```json
{
  "metadata": {
    "method": "idrg_diagnosa_get"
  },
  "data": {
    "nomor_sep": "000R000TEST"
  }
}
```

**Response:** Sama seperti struktur response `idrg_diagnosa_set` dengan `"method": "idrg_diagnosa_get"`.

---

### 7. Set Prosedur iDRG (`idrg_procedure_set`)

Kode prosedur dicek terhadap versi **ICD-9-IM** (Indonesian Modification).

**Request Body:**

```json
{
  "metadata": {
    "method": "idrg_procedure_set",
    "nomor_sep": "000R000TEST"
  },
  "data": {
    "procedure": "81.51#86.28+2#91.799"
  }
}
```

**Response:**

```json
{
  "metadata": {
    "code": 200,
    "message": "Ok",
    "method": "idrg_procedure_set"
  },
  "data": {
    "string": "81.51#86.28+2#91.799",
    "expanded": [
      {
        "code": "81.51",
        "display": "Total hip replacement",
        "multiplicity": 1,
        "no": "1",
        "validcode": "1",
        "metadata": {
          "code": "200",
          "message": "Ok"
        }
      },
      {
        "code": "86.28",
        "display": "Nonexcisional debridement of wound, infection or burn",
        "multiplicity": 2,
        "no": "2",
        "validcode": "1",
        "metadata": {
          "code": "200",
          "message": "Ok"
        }
      },
      {
        "code": "91.799",
        "display": "Other Microscopic examination of specimen from operative wound (IM)",
        "multiplicity": 1,
        "no": "3",
        "validcode": "1",
        "metadata": {
          "code": "200",
          "message": "Ok"
        }
      }
    ]
  }
}
```

**Aturan Multiplicity, Setting & Penghapusan:**
- **Setting** (tindakan pada operasi berbeda dalam satu episode): cantumkan kode beberapa kali, misal `"86.22#86.22"`.
- **Multiplicity** (tindakan beberapa kali dalam satu kali operasi): notasi `+` diikuti jumlahnya, misal `"86.22+2"`.
- **Kombinasi**: misal `"86.22+3#86.22+2"` (operasi 1: 3 kali, operasi 2: 2 kali).
- **Menghapus semua diagnosa/prosedur**: kirim `"#"` (`"procedure": "#"`). Mengirim string kosong `""` berarti **tidak ada perubahan**.

---

### 8. Get Prosedur iDRG (`inacbg_procedure_get` / `idrg_procedure_get`)

> **Catatan PDF:** Pada dokumen PDF halaman 27-28, contoh request/response untuk section "8. Get Prosedur iDRG" menggunakan `"method": "inacbg_procedure_get"`, sementara di Changelog (20251023) tercantum `idrg_procedure_get` dan `inacbg_procedure_get`.

**Request Body:**

```json
{
  "metadata": {
    "method": "inacbg_procedure_get"
  },
  "data": {
    "nomor_sep": "000R000TEST"
  }
}
```

**Response:**

```json
{
  "metadata": {
    "code": 200,
    "message": "Ok",
    "method": "inacbg_procedure_get"
  },
  "data": {
    "string": "81.51#86.28#91.79",
    "expanded": [
      {
        "code": "81.51",
        "display": "Total hip replacement",
        "no": "1",
        "validcode": "1",
        "metadata": {
          "code": "200",
          "message": "Ok"
        }
      }
    ]
  }
}
```

---

### 9. Grouping iDRG Stage 1 (`grouper`)

- `stage`: `1`
- `grouper`: `"idrg"`

**Request Body:**

```json
{
  "metadata": {
    "method": "grouper",
    "stage": 1,
    "grouper": "idrg"
  },
  "data": {
    "nomor_sep": "0001R0016120666662"
  }
}
```

**Response Sukses:**

```json
{
  "metadata": {
    "code": 200,
    "message": "Ok"
  },
  "response_idrg": {
    "mdc_number": "33",
    "mdc_description": "Injuries, Poisonings and Toxic Effects of Drugs",
    "drg_code": "3303110",
    "drg_description": "Other OR Procedures for Injuries w/ No CC",
    "script_version": "1.0.29",
    "logic_version": "0.2.1741.202510071029",
    "cost_weight": "1.34",
    "sub_acute_weight": "0.00",
    "chronic_weight": "0.00",
    "total_cost_weight": "1.34",
    "nbr": "8037060",
    "status_cd": "normal"
  }
}
```

**Response Error Grouping:**

```json
{
  "metadata": {
    "code": 200,
    "message": "Ok"
  },
  "response_idrg": {
    "mdc_number": "36",
    "mdc_description": "Ungroupable or Unrelated",
    "drg_code": "3600019",
    "drg_description": "Unrelated OR Procedures",
    "script_version": "1.0.29",
    "logic_version": "0.2.1747.202510161025",
    "cost_weight": "0.00",
    "sub_acute_weight": "0.00",
    "chronic_weight": "0.00",
    "total_cost_weight": "0",
    "nbr": "8037060",
    "status_cd": "normal"
  }
}
```

> Semua hasil grouping yang error pada iDRG diawali dengan kode `36`. Jika error, tombol final tidak boleh muncul sehingga tidak bisa lanjut ke koding INACBG.

---

### 10. Finalisasi iDRG (`idrg_grouper_final`)

Hanya dapat dilakukan ketika berhasil melakukan grouping iDRG.

**Request Body:**

```json
{
  "metadata": {
    "method": "idrg_grouper_final"
  },
  "data": {
    "nomor_sep": "000R000TEST"
  }
}
```

---

### 11. Re-edit coding iDRG (`idrg_grouper_reedit`)

**Request Body:**

```json
{
  "metadata": {
    "method": "idrg_grouper_reedit"
  },
  "data": {
    "nomor_sep": "000R000TEST"
  }
}
```

---

### 12. Import Coding iDRG ke INACBG (`idrg_to_inacbg_import`)

**Request Body:**

```json
{
  "metadata": {
    "method": "idrg_to_inacbg_import"
  },
  "data": {
    "nomor_sep": "000R000TEST"
  }
}
```

**Response:**

```json
{
  "metadata": {
    "code": 200,
    "message": "Ok",
    "method": "idrg_to_inacbg_import"
  },
  "data": {
    "diagnosa": {
      "string": "S71.0#S87.9#E11.9",
      "expanded": [
        {
          "code": "S71.0",
          "display": "Open wound of hip",
          "no": "1",
          "validcode": "1",
          "metadata": { "code": "200", "message": "Ok" }
        },
        {
          "code": "S87.9",
          "display": "Crushing injury of unspecified parts of knee and leg (IM)",
          "no": "2",
          "validcode": "0",
          "metadata": {
            "code": "400",
            "error_no": "E2101",
            "message": "IM tidak berlaku"
          }
        },
        {
          "code": "E11.9",
          "display": "Non-insulin-dependent diabetes mellitus without complications",
          "no": "3",
          "validcode": "1",
          "metadata": { "code": "200", "message": "Ok" }
        }
      ]
    },
    "procedure": {
      "string": "81.51#86.28#91.799",
      "expanded": [
        {
          "code": "81.51",
          "display": "Total hip replacement",
          "no": "1",
          "validcode": "1",
          "metadata": { "code": "200", "message": "Ok" }
        },
        {
          "code": "86.28",
          "display": "Nonexcisional debridement of wound, infection, or burn",
          "no": "2",
          "validcode": "1",
          "metadata": { "code": "200", "message": "Ok" }
        },
        {
          "code": "91.799",
          "display": "Other Microscopic examination of specimen from operative wound (IM)",
          "no": "3",
          "validcode": "0",
          "metadata": {
            "code": "400",
            "error_no": "E2101",
            "message": "IM tidak berlaku"
          }
        }
      ]
    }
  }
}
```

---

### 13. Set Diagnosa INACBG (`inacbg_diagnosa_set`)

Kode diagnosa dicek terhadap versi **ICD-10** yang berlaku.

**Request Body:**

```json
{
  "metadata": {
    "method": "inacbg_diagnosa_set",
    "nomor_sep": "000R000TEST"
  },
  "data": {
    "diagnosa": "S71.0#S87.0#E11.9"
  }
}
```

---

### 14. Set Prosedur INACBG (`inacbg_procedure_set`)

Kode prosedur dicek terhadap versi **ICD-9-CM** yang berlaku.

**Request Body:**

```json
{
  "metadata": {
    "method": "inacbg_procedure_set",
    "nomor_sep": "000R000TEST"
  },
  "data": {
    "procedure": "81.51#86.28#91.79"
  }
}
```

---

### 15. Grouping INACBG Stage 1 (`grouper`)

- `stage`: `1`
- `grouper`: `"inacbg"`

**Request Body:**

```json
{
  "metadata": {
    "method": "grouper",
    "stage": 1,
    "grouper": "inacbg"
  },
  "data": {
    "nomor_sep": "000R000TEST"
  }
}
```

**Response Sukses:**

```json
{
  "metadata": {
    "code": 200,
    "message": "Ok"
  },
  "response_inacbg": {
    "cbg": {
      "code": "M-1-04-I",
      "description": "PROSEDUR PADA SENDI TUNGKAI BAWAH (RINGAN)"
    },
    "base_tariff": "31713400",
    "tariff": "31713400",
    "kelas": "kelas_3",
    "inacbg_version": "5.10.5.202509291030",
    "status_cd": "normal"
  },
  "special_cmg_option": [
    {
      "code": "RR04Hip",
      "description": "Hip Implant",
      "type": "Special Prosthesis"
    },
    {
      "code": "RR04Knee",
      "description": "Knee Implant",
      "type": "Special Prosthesis"
    },
    {
      "code": "YY01",
      "description": "Hip Replacement / Knee Replacement",
      "type": "Special Procedure"
    }
  ]
}
```

> Semua hasil grouping yang error pada INACBG diawali dengan kode `X` (misal `X-0-13-X`). Jika error, tombol grouping untuk stage 2 tidak boleh muncul.

---

### 16. Grouping INACBG Stage 2 (`grouper`)

Dilakukan jika pada hasil Grouping Stage 1 muncul `special_cmg_option`. Jika lebih dari satu pilihan dari `type` berbeda, gabungkan dengan `#`.

- `stage`: `"2"`
- `grouper`: `"inacbg"`
- `special_cmg`: kode dari `special_cmg_option` (dipisah `#` jika lebih dari satu)

**Request Body:**

```json
{
  "metadata": {
    "method": "grouper",
    "stage": "2",
    "grouper": "inacbg"
  },
  "data": {
    "nomor_sep": "0001R0016120666662",
    "special_cmg": "RR04#YY01"
  }
}
```

---

### 17. Finalisasi INACBG (`inacbg_grouper_final`)

Hanya dapat dilakukan ketika berhasil melakukan grouping INACBG.

**Request Body:**

```json
{
  "metadata": {
    "method": "inacbg_grouper_final"
  },
  "data": {
    "nomor_sep": "000R000TEST"
  }
}
```

---

### 18. Re-edit coding INACBG (`inacbg_grouper_reedit`)

**Request Body:**

```json
{
  "metadata": {
    "method": "inacbg_grouper_reedit"
  },
  "data": {
    "nomor_sep": "000R000TEST"
  }
}
```

---

### 19. Finalisasi Klaim (`claim_final`)

- **Mandatory:** `coder_nik`

**Request Body:**

```json
{
  "metadata": {
    "method": "claim_final"
  },
  "data": {
    "nomor_sep": "000R000TEST",
    "coder_nik": "123123123123"
  }
}
```

---

### 20. Re-edit Klaim (`reedit_claim`)

**Request Body:**

```json
{
  "metadata": {
    "method": "reedit_claim"
  },
  "data": {
    "nomor_sep": "000R000TEST"
  }
}
```

---

### 21. Kirim online klaim kolektif (`send_claim`)

Mengirim online klaim kolektif (per hari) ke data center.

- **Mandatory:** `start_dt`, `stop_dt`
- `start_dt` / `stop_dt`: format `YYYY-MM-DD`
- `jenis_rawat`: `1` = ranap, `2` = rajal, `3` = ranap & rajal (default `3`)
- `date_type`: `1` = tanggal pulang, `2` = tanggal grouping (default `1`)

**Request Body:**

```json
{
  "metadata": {
    "method": "send_claim"
  },
  "data": {
    "start_dt": "2016-01-07",
    "stop_dt": "2016-01-07",
    "jenis_rawat": "1",
    "date_type": "2"
  }
}
```

**Response:**

```json
{
  "metadata": {
    "code": 200,
    "message": "Ok"
  },
  "response": {
    "data": [
      {
        "SEP": "0001R0016120666662",
        "tgl_pulang": "2016-01-07 15:00:00",
        "kemkes_dc_Status": "sent",
        "bpjs_dc_Status": "unsent"
      }
    ]
  }
}
```

---

### 22. Kirim online klaim individual (`send_claim_individual`)

**Request Body:**

```json
{
  "metadata": {
    "method": "send_claim_individual"
  },
  "data": {
    "nomor_sep": "0001R0016120666662"
  }
}
```

**Response:**

```json
{
  "metadata": {
    "code": 200,
    "message": "Ok"
  },
  "response": {
    "data": [
      {
        "nomor_sep": "0001R0016120666662",
        "tgl_pulang": "2016-01-07 15:00:00",
        "kemkes_dc_status": "sent",
        "bpjs_dc_status": "unsent",
        "cob_dc_status": "sent"
      }
    ]
  }
}
```

**Response Error Koneksi:**

```json
{
  "metadata": {
    "code": 400,
    "message": "Error: Koneksi Gagal",
    "error_no": "E2029",
    "curl_error_no": 28,
    "curl_error_message": "Timeout was reached",
    "curl_error_constant": "CURLE_OPERATION_TIMEDOUT"
  }
}
```

---

### 23. Get data detail per klaim (`get_claim_data`)

**Request Body:**

```json
{
  "metadata": {
    "method": "get_claim_data"
  },
  "data": {
    "nomor_sep": "0001R0016120666662"
  }
}
```

> Catatan: `diagnosa` dan `procedure` adalah parameter untuk coding INACBG, sedangkan `diagnosa_inagrouper` dan `procedure_inagrouper` adalah parameter untuk coding iDRG.

---

### 24. Mengambil status per klaim (`get_claim_status`)

Membutuhkan `consumer_id` dan `secret` dari BPJS pada konfigurasi VClaim di Aplikasi E-Klaim.

**Request Body:**

```json
{
  "metadata": {
    "method": "get_claim_status"
  },
  "data": {
    "nomor_sep": "0001R0016120666662"
  }
}
```

**Response:**

```json
{
  "metadata": {
    "code": 200,
    "message": "Ok"
  },
  "response": {
    "kdStatusSep": "40",
    "nmStatusSep": "40_Proses_Cabang"
  }
}
```

---

### 25. Hapus klaim (`delete_claim`)

**Request Body:**

```json
{
  "metadata": {
    "method": "delete_claim"
  },
  "data": {
    "nomor_sep": "0001R0016120666662",
    "coder_nik": "37234567890121"
  }
}
```

---

### 26. Cetak klaim (`claim_print`)

**Request Body:**

```json
{
  "metadata": {
    "method": "claim_print"
  },
  "data": {
    "nomor_sep": "0001R0016120666662"
  }
}
```

**Response:** Field `"data"` berisi file PDF dalam format `base64`. Decode terlebih dahulu untuk mendapatkan file PDF binary.

---

### 27. Pencarian diagnosa iDRG (`search_diagnosis_inagrouper`)

**Request Body:**

```json
{
  "metadata": {
    "method": "search_diagnosis_inagrouper"
  },
  "data": {
    "keyword": "D63"
  }
}
```

---

### 28. Pencarian prosedur iDRG (`search_procedures_inagrouper`)

**Request Body:**

```json
{
  "metadata": {
    "method": "search_procedures_inagrouper"
  },
  "data": {
    "keyword": "990"
  }
}
```

---

### 29. Pencarian diagnosa INACBG (`search_diagnosis`)

**Request Body:**

```json
{
  "metadata": {
    "method": "search_diagnosis"
  },
  "data": {
    "keyword": "D63"
  }
}
```

---

### 30. Pencarian prosedur INACBG (`search_procedures`)

**Request Body:**

```json
{
  "metadata": {
    "method": "search_procedures"
  },
  "data": {
    "keyword": "990"
  }
}
```

---

### 31. Generate nomor pengajuan klaim (`generate_claim_number`)

Digunakan sebelum `new_claim` untuk mendapatkan `claim_number` (dipakai sebagai `nomor_sep`). Parameter `payor_id` tidak lagi diperlukan di sini karena sudah mandatory di `set_claim_data`.

**Request Body:**

```json
{
  "metadata": {
    "method": "generate_claim_number"
  }
}
```

**Response:**

```json
{
  "metadata": {
    "code": 200,
    "message": "Ok"
  },
  "response": {
    "claim_number": "0000000ICC25100002"
  }
}
```

---

### 32. Validasi Nomor Register SITB (`sitb_validate`)

Wajib dilakukan ketika terdapat diagnosa TB pada INACBG dengan kode `A15.*`, `A16.*`, `A17.*`, `A18.*`, atau `A19.*`.

**Request Body:**

```json
{
  "metadata": {
    "method": "sitb_validate"
  },
  "data": {
    "nomor_sep": "0001R0016120666662",
    "nomor_register_sitb": "00000001"
  }
}
```

**Response Valid:**

```json
{
  "metadata": {
    "code": 200,
    "message": "Ok"
  },
  "response": {
    "status": "VALID",
    "detail": "Nomor register valid (dan masuk dalam data klaim)"
  },
  "validation": {
    "data": [
      {
        "id": "00000001",
        "nama": "NAMA PASIEN TB",
        "nik": "3579999999990005",
        "jenis_kelamin_id": "2"
      }
    ],
    "success": true
  }
}
```

**Response Invalid:**

```json
{
  "metadata": {
    "code": 200,
    "message": "Ok"
  },
  "response": {
    "status": "INVALID",
    "detail": "Nomor register tidak ditemukan"
  }
}
```

---

### 33. Membatalkan validasi Nomor Register SITB (`sitb_invalidate`)

**Request Body:**

```json
{
  "metadata": {
    "method": "sitb_invalidate"
  },
  "data": {
    "nomor_sep": "0001R0016120666662"
  }
}
```

---

## V. Daftar Kode Error

| No | Kode | Deskripsi |
|---:|---|---|
| 1 | `E2001` | Method tidak ada |
| 2 | `E2002` | Klaim belum final |
| 3 | `E2003` | Nomor SEP terduplikasi |
| 4 | `E2004` | Nomor SEP tidak ditemukan |
| 5 | `E2005` | NIK Coder masih kosong |
| 6 | `E2006` | NIK Coder tidak ditemukan |
| 7 | `E2007` | Duplikasi nomor SEP |
| 8 | `E2008` | Nomor RM tidak ditemukan |
| 9 | `E2009` | Klaim sudah final |
| 10 | `E2010` | Nomor SEP baru sudah terpakai |
| 11 | `E2011` | Klaim tidak bisa diubah/edit |
| 12 | `E2012` | Tanggal Pulang mendahului Tanggal Masuk |
| 13 | `E2013` | Lama rawat intensif melebihi total lama rawat |
| 14 | `E2014` | Kode tarif invalid |
| 15 | `E2015` | Kode RS belum disetup |
| 16 | `E2016` | CBG Code invalid, tidak bisa final |
| 17 | `E2017` | Klaim belum di-grouping |
| 18 | `E2018` | Klaim masih belum final |
| 19 | `E2019` | Error: Tanggal invalid. |
| 20 | `E2020` | Response web service SEP kosong |
| 21 | `E2021` | Error : Gagal men-decode JSON - Maximum stack depth exceeded |
| 22 | `E2022` | Error : Gagal men-decode JSON - Underflow or the modes mismatch |
| 23 | `E2023` | Error : Gagal men-decode JSON - Unexpected control character found |
| 24 | `E2024` | Error : Gagal men-decode JSON - Syntax error, malformed JSON |
| 25 | `E2025` | Error : Gagal men-decode JSON - Malformed UTF-8 characters |
| 26 | `E2026` | Error : Gagal men-decode JSON - Unknown error |
| 27 | `E2027` | Rumah sakit belum terdaftar |
| 28 | `E2028` | Error : Jenis rawat invalid |
| 29 | `E2029` | Error : Koneksi gagal |
| 30 | `E2030` | Error : Parameter tidak lengkap |
| 31 | `E2031` | Error : Key Mismatch |
| 32 | `E2032` | Error : Parameter kenaikan kelas tersebut tidak diperbolehkan |
| 33 | `E2033` | Error : Parameter payor_id tidak boleh kosong |
| 34 | `E2034` | Error : Nomor klaim tidak ditemukan |
| 35 | `E2035` | Error : Lama hari episode ruang rawat tidak sama dengan total lama rawat |
| 36 | `E2036` | Error : Tipe file tidak diterima |
| 37 | `E2037` | Error : Gagal upload |
| 38 | `E2038` | Error : Gagal hapus, klaim sudah diproses |
| 39 | `E2039` | Error : Gagal edit ulang, klaim sudah dikirim |
| 40 | `E2040` | Error : Gagal final. Belum ada berkas yang diunggah. |
| 41 | `E2041` | Error : Gagal final. Ada berkas yang masih gagal diunggah. |
| 42 | `E2042` | Error : Menyatakan covid19_cc_ind = 1 tanpa diagnosa sekunder. |
| 43 | `E2043` | Error : Nomor Klaim sudah terpakai. |
| 44 | `E2044` | Error : Gagal upload. Error ketika memindahkan berkas. |
| 45 | `E2045` | Error : Gagal upload. Ukuran file melebihi batas maksimal. |
| 46 | `E2046` | Error : Nilai parameter covid19_status_cd tidak berlaku. |
| 47 | `E2047` | Error: Gagal mendapatkan status klaim. |
| 48 | `E2048` | Error: Tanggal masuk tidak berlaku untuk Jaminan KIPI. |
| 49 | `E2049` | Error: Usia 7 hari ke atas tidak berlaku untuk Jaminan Bayi Baru Lahir. |
| 50 | `E2050` | Error: Tanggal masuk tidak berlaku untuk Jaminan Perpanjangan Masa Rawat. |
| 51 | `E2050` | Error: Tanggal masuk tidak berlaku untuk Jaminan Co-Insidense. |
| 52 | `E2051` | Error: Parameter payor_id kosong atau invalid. |
| 53 | `E2052` | Error: Parameter nomor_kartu_t invalid. |
| 54 | `E2053` | Error: Nomor klaim ibu invalid. |
| 55 | `E2054` | Error: Parameter bayi_lahir_status_cd invalid. |
| 56 | `E2055` | Error: Kode jenis ruangan pada parameter episodes invalid. |
| 57 | `E2056` | Error: Parameter akses_naat invalid. |
| 58 | `E2057` | Error: Nilai terapi_konvalesen pada non ranap atau non terkonfirmasi COVID-19. |
| 59 | `E2058` | Error: Parameter file_class invalid. |
| 60 | `E2059` | Error: Parameter covid19_no_sep invalid. |
| 61 | `E2060` | Error: Diagnosa Primer untuk COVID-19 tidak sesuai ketentuan. |
| 62 | `E2061` | Error: Isolasi mandiri di RS pada rawat IGD. |
| 63 | `E2062` | Error: Lama rawat kelas upgrade lebih lama dari total lama rawat. |
| 64 | `E2063` | Error: Gagal final. Hasil INA Grouper tidak valid. |
| 65 | `E2064` | Error: upgrade_class_payor masih kosong atau tidak sesuai ketentuan. |
| 66 | `E2065` | Error: Kelas 3 tidak diperkenankan naik kelas. |
| 67 | `E2066` | Error: Gagal final. Pasien dengan TB belum ada validasi SITB. |
| 68 | `E2099` | Error tidak diketahui |

---

## VI. Daftar Kode Ungroupable and Unrelated

Muncul ketika sistem grouper tidak dapat menemukan kecocokan antara kode diagnosis dan tindakan dalam sistem.

**Penyebab umum:**
- Jenis kelamin tidak sesuai
- Usia tidak sesuai (mis. kasus perinatologi ≤ 28 hari)
- Tidak sesuai kaidah pengodean (mis. tidak input jumlah pembuluh darah untuk kasus pemasangan stent)
- Tidak sesuai pedoman iDRG (mis. tindakan rehabilitasi medis tanpa kode `Z50.-`)

| No | Kode | Deskripsi & Solusi |
|---:|---|---|
| 1 | `3611199` | Primary Diagnosis code is not valid for Female or Male — Ketidaksesuaian jenis kelamin dengan diagnosis. |
| 2 | `3611299` | Diagnosis code is not valid for patient's age — Ketidaksesuaian usia pasien dengan diagnosis. |
| 3 | `36000x9` | Unrelated OR Procedure — Ketidaksesuaian antara diagnosis dan tindakan. |
| 4 | `3635929` | Ungroupable: Missing Rehab. Consultation Proc — Tambahkan kode konsultasi rehabilitasi medis: `89.01–89.09`. |
| 5 | `3612011` / `3612031` | Missing code also for lens insertion proc — Tambahkan kode: `13.70–13.72` (Insertion of pseudophakos). |
| 6 | `3614129` | Respiratory Drug Resistance TB w/o Drug Type — Tambahkan kode resistensi obat: `U82.20–U85.0`. |
| 7 | `3614229` | Respiratory Drug Resistance TB w/o Episode Type — Tambahkan kode episode TB: `U84.31–U84.35`. |
| 8 | `3615029` | Missing Code Also: Angiocardiography Proc — Tambahkan kode angiokardiografi: `88.51–88.58`. |
| 9 | `3615129` | Missing Code Also: Catheterization Proc — Tambahkan kode kateterisasi: `37.21–37.23`. |
| 10 | `3615229` | Stent Insertion w/o Number of Stent or Vessels — Tambahkan kode jumlah stent: `00.45–00.48`. |
| 11 | `3615329` | Number of Stent w/o Insertion Proc — Tambahkan kode: `00.55`, `39.90` (Stent insertion). |
| 12 | `3615429` | Angioplasty w/o Number of Vessels — Tambahkan kode: `00.40–00.43`. |
| 13 | `3615529` | Missing code also (`00.56` or `00.57`) — Tambahkan kode: `00.56–00.57` (Defibrillator implantation). |
| 14 | `36001x9` | Ungroupable: Radiotherapy Session w/o Radiotherapy Proc — Tambahkan kode radioterapi: `92.20–92.27`. |
| 15 | `36002x9` | Ungroupable: Radiotherapy w/o Z51.0 — Tambahkan diagnosis `Z51.0` (Radiotherapy session). |
| 16 | `36003x9` | Ungroupable: Chemotherapy Proc w/o Z51.1 — Tambahkan diagnosis `Z51.1` (Chemotherapy session). |
| 17 | `3635129` | Ungroupable: Rehabilitation without Procedures — Tambahkan kode tindakan rehabilitasi medis yang spesifik. |

---

## VII. Alur Dasar Integrasi (Basic Integration Flow)

```mermaid
flowchart TD
    Start((Start)) --> NewClaim["new_claim"]
    NewClaim --> PasienBaru{"Pasien baru?"}
    PasienBaru -- Ya --> UpdatePatient["update_patient"]
    PasienBaru -- Tidak --> SetClaimData["set_claim_data"]
    UpdatePatient --> SetClaimData

    subgraph IDRG["Grouping iDRG"]
        IdrgDiag["idrg_diagnosa_set"] --> IdrgProc["idrg_procedure_set"]
        IdrgProc --> IdrgGrouper["grouper (iDRG)"]
        IdrgGrouper --> IdrgFinal["idrg_grouper_final"]
    end

    subgraph INACBG["Grouping INACBG"]
        InacbgDiag["inacbg_diagnosa_set"] --> InacbgProc["inacbg_procedure_set"]
        InacbgProc --> InacbgStage1["grouper (INACBG stage 1)"]
        InacbgStage1 --> SpecialCMG{"Ada special CMG?"}
        SpecialCMG -- Ya --> InacbgStage2["grouper (INACBG stage 2)"]
        SpecialCMG -- Tidak --> InacbgFinal["inacbg_grouper_final"]
        InacbgStage2 --> InacbgFinal
    end

    SetClaimData --> IdrgDiag
    IdrgFinal --> InacbgDiag
    InacbgFinal --> ClaimFinal["claim_final"]
    ClaimFinal --> SendClaim["send_claim_individual"]
    SendClaim --> Stop((Stop))
```

---

## IX. Alur Integrasi dengan SITB

Untuk klaim pembiayaan pasien JKN dengan TB (*Tuberculosis*), panggil `sitb_validate` setelah `inacbg_diagnosa_set`:

```mermaid
flowchart LR
    InacbgDiag["inacbg_diagnosa_set"] --> SitbValidate["sitb_validate"]
    InacbgDiag --> InacbgProc["inacbg_procedure_set"]
```

---

## X. Changelog

- **20260112**: Penambahan parameter `alteplase`, `kantong_darah`, `apgar`, dan `persalinan` pada response method `get_claim_data`.
- **20251117**: Penambahan Kode Error ungroupable iDRG.
- **20251023**:
  - Perubahan Alur Integrasi & Penambahan Daftar Kode Ungroupable And Unrelated
  - Perubahan parameter method `set_claim_data` dan `grouper`
  - Penambahan method `idrg_procedure_set`, `idrg_procedure_get`, `idrg_diagnose_set`, `idrg_diagnose_get`, `idrg_grouper_final`, `idrg_grouper_reedit`, `idrg_to_inacbg_import`
  - Penambahan method `inacbg_procedure_set`, `inacbg_procedure_get`, `inacbg_diagnose_set`, `inacbg_diagnose_get`, `inacbg_grouper_final`, `inacbg_grouper_reedit`
  - Drop method `pull_claim` (*deprecated*)
- **20240701**: Penambahan element `shk` dan `alteplase_ind`.
- **20230106**: Koreksi method `sitb_validate` & `sitb_invalidate`; bagan alur integrasi SITB.
- **20221221**: Penambahan method `sitb_validate` dan `sitb_invalidate`.
- **20220108**: Penambahan error code `E2063`.
- **20220104**: Penambahan method `search_diagnosis_inagrouper`, `search_procedures_inagrouper`; parameter `diagnosa_inagrouper` & `procedure_inagrouper` pada `set_claim_data`.
- **20210607**: Penambahan `payor_id` 72 s/d 75; `payor_id` menjadi mandatory untuk `set_claim_data`.
- **20200727**: Penambahan `no_kartu_t`, `covid19_rs_darurat_ind`, `covid19_co_insidense_ind`, `covid19_penunjang_pengurang`.
- **20200326**: Penambahan Jaminan COVID-19 dan method `generate_claim_number`.
- **20190116**: Fix `set_claim_data` untuk poli eksekutif; tambah `tarif_poli_eks` di `get_claim_data`.
- **20190114**: Penambahan error code `E2032`; aturan naik kelas dibatasi 1 tingkat di atas; tambah `obat_kronis` & `obat_kemoterapi`.
- **20171128 - 20171130**: Breakdown `tarif_rs`; `send_claim` tambah `jenis_rawat = 3` dan `date_type`.
- **20170511 - 20170712**: Error codes `E2029`, `E2030`, `E2031`, `E2099`; `search_diagnosis` & `search_procedures`; katalog enkripsi multi-bahasa.
- **20160421 - 20170405**: `claim_print`, `send_claim_individual`, `get_claim_status`, `delete_claim`, `delete_patient`, `update_patient`, `get_claim_data`, `cob_cd`, `add_payment_pct`, `upgrade_class_*`.

---

## XI. Katalog Fungsi Enkripsi / Dekripsi

> Implementasi lengkap untuk **PHP** tersedia pada [Bagian III](#iii-enkripsi--dekripsi). Berikut referensi ringkas untuk bahasa lain dari manual resmi:

### JavaScript (Node.js `crypto`)

```javascript
const crypto = require('crypto');
const key = ''; // 64 hex chars (256-bit)

const inacbg_compare = (signature, encrypt) => {
  let keys = Buffer.from(key, 'hex');
  let calc_signature = crypto.createHmac('sha256', keys).update(encrypt).digest().slice(0, 10);
  return signature.compare(calc_signature) === 0;
};

const inacbg_encrypt = (data) => {
  if (typeof data === 'object') data = JSON.stringify(data);
  let keys = Buffer.from(key, 'hex');
  let data_encoded = Buffer.from(data);
  let iv = crypto.randomBytes(16);
  let enc = crypto.createCipheriv('aes-256-cbc', keys, iv);
  let encrypt = Buffer.concat([enc.update(data_encoded), enc.final()]);
  let signature = crypto.createHmac('sha256', keys).update(encrypt).digest().slice(0, 10);
  return Buffer.concat([signature, iv, encrypt]).toString('base64');
};

const inacbg_decrypt = (data) => {
  if (typeof data !== 'string') return 'Should be String input';
  data = data.replace(/----BEGIN ENCRYPTED DATA----|----END ENCRYPTED DATA----/g, '');
  let keys = Buffer.from(key, 'hex');
  let data_decoded = Buffer.from(data, 'base64');
  let iv = Buffer.from(data_decoded.slice(10, 26));
  let dec = crypto.createDecipheriv('aes-256-cbc', keys, iv);
  let encoded = Buffer.from(data_decoded.slice(26));
  let signature = data_decoded.slice(0, 10);
  if (!inacbg_compare(signature, encoded)) return 'SIGNATURE_NOT_MATCH';
  let decrypted = Buffer.concat([dec.update(encoded), dec.final()]);
  return decrypted.toString('utf8');
};
```

### Python (`pycryptodome` / `Crypto`)

```python
import base64, hmac, hashlib
from Crypto import Random
from Crypto.Cipher import AES

BS = 16
pad = lambda s: s + (BS - len(s) % BS) * chr(BS - len(s) % BS)
unpad = lambda s: s[0:-ord(s[-1])]

def inacbg_signature(data, key):
    return hmac.new(key, data, hashlib.sha256).digest()[:10]

def inacbg_encrypt(data, key):
    key = bytes.fromhex(key)
    data = pad(data).encode('utf-8')
    iv = Random.new().read(AES.block_size)
    cipher = AES.new(key, AES.MODE_CBC, iv)
    encrypted = cipher.encrypt(data)
    signature = inacbg_signature(encrypted, key)
    return base64.b64encode(signature + iv + encrypted)

def inacbg_decrypt(enc, key):
    key = bytes.fromhex(key)
    enc = base64.b64decode(enc)
    signature, iv = enc[:10], enc[10:26]
    cipher = AES.new(key, AES.MODE_CBC, iv)
    own_signature = inacbg_signature(enc[26:], key)
    if list(signature) == list(own_signature):
        return unpad(cipher.decrypt(enc[26:]).decode('utf-8'))
    return "SIGNATURE_NOT_MATCH"
```

---

## Daftar Pustaka

1. Kementerian Kesehatan Republik Indonesia. (2023). *Peraturan Menteri Kesehatan Republik Indonesia Nomor 3 Tahun 2023 tentang Standar Tarif Pelayanan Kesehatan dalam Penyelenggaraan Program Jaminan Kesehatan*. Jakarta: Kementerian Kesehatan RI.

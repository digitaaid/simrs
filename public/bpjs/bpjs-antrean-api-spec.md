# Dokumentasi API Web Service Antrean RS BPJS Kesehatan

Dokumen ini merupakan ringkasan terstruktur dari katalog **BPJS Kesehatan Trust Mark** untuk integrasi **Antrean RS**. Terdapat dua arah integrasi:
1. **WS BPJS** (`Diakses oleh sistem RS`): Endpoint milik BPJS yang dipanggil oleh SIMRS.
2. **WS RS** (`Diakses oleh Mobile JKN`): Endpoint yang harus disediakan oleh SIMRS untuk dipanggil oleh sistem BPJS / Mobile JKN.

> Versi JSON terstruktur tersedia di: `docs/bpjs-antrean-api-spec.json`

---

## Konvensi & Aturan Umum

### 1. Kode Hari
- `1`: Senin, `2`: Selasa, `3`: Rabu, `4`: Kamis, `5`: Jumat, `6`: Sabtu, `7`: Minggu, `8`: Hari Libur Nasional.

### 2. Jenis Kunjungan (`jeniskunjungan`)
- `1`: Rujukan FKTP
- `2`: Rujukan Internal
- `3`: Kontrol
- `4`: Rujukan Antar RS

### 3. Task ID & Alur Update Waktu Antrean (`taskid`)
| Task ID | Keterangan |
| :--- | :--- |
| `1` | Mulai waktu tunggu admisi |
| `2` | Akhir waktu tunggu admisi / mulai waktu layan admisi |
| `3` | Akhir waktu layan admisi / mulai waktu tunggu poli |
| `4` | Akhir waktu tunggu poli / mulai waktu layan poli |
| `5` | Akhir waktu layan poli / mulai waktu tunggu farmasi |
| `6` | Akhir waktu tunggu farmasi / mulai waktu layan farmasi membuat obat |
| `7` | Akhir waktu obat selesai dibuat |
| `99` | Tidak hadir / batal |

**Aturan Alur Task ID:**
- **Pasien Baru**: `1 -> 2 -> 3 -> 4 -> 5` (jika ada obat lanjut `-> 6 -> 7`). Check-in mulai pada Task `1`.
- **Pasien Lama**: `3 -> 4 -> 5` (jika ada obat lanjut `-> 6 -> 7`). Check-in mulai pada Task `3`.
- Sisa antrean berkurang pada **Task 5**.
- Pemanggilan antrean poli pasien muncul pada **Task 4**.
- Sistem RS wajib memvalidasi agar pengiriman Task ID **berurutan** dari awal dan timestamp Task ID kecil selalu lebih dulu dari Task ID besar.

### 4. Format Waktu & Kode Poli
- Timestamp (`estimasidilayani`, `waktu`, `createdtime`, `insertdate`, `lastupdate`): **Unix timestamp dalam milisecond (ms)**.
- Durasi pada **Dashboard** (`waktu_task1..6`, `avg_waktu_task1..6`) dan **Sisa Antrean** (`waktutunggu`): **dalam detik**.
- `kodepoli`: Pada mayoritas endpoint antrean & jadwal operasi menggunakan **kode subspesialis BPJS** (kecuali endpoint *Referensi Jadwal Dokter* yang memakai kode poli BPJS).

---

## Bagian 1: WS BPJS (Diakses oleh Sistem RS)

**Header Standar WS BPJS:**
```http
x-cons-id: {cons id akses}
x-timestamp: {timestamp akses}
x-signature: {signature akses}
user_key: {userkey akses}
```

### 1.1 Referensi Poli
- **Endpoint**: `GET {BASE URL}/{Service Name}/ref/poli`
- **Fungsi**: Melihat referensi poli yang ada pada Aplikasi HFIS.
- **Dekripsi**: Response **perlu didekripsi** di sisi client.
- **Response**:
```json
{
  "metadata": { "code": 1, "message": "OK" },
  "response": {
    "list": [
      {
        "nmpoli": "AKUPUNTUR MEDIK",
        "nmsubspesialis": "AKUPUNTUR MEDIK",
        "kdsubspesialis": "AKP",
        "kdpoli": "AKP"
      }
    ]
  }
}
```

### 1.2 Referensi Dokter
- **Endpoint**: `GET {BASE URL}/{Service Name}/ref/dokter`
- **Fungsi**: Melihat referensi dokter yang ada pada Aplikasi HFIS.
- **Dekripsi**: Response **perlu didekripsi** di sisi client.
- **Response**:
```json
{
  "metadata": { "code": 1, "message": "OK" },
  "response": {
    "list": [
      { "namadokter": "drg. Kusumawati Sukadi, Sp.BM", "kodedokter": 700 }
    ]
  }
}
```

### 1.3 Referensi Jadwal Dokter
- **Endpoint**: `GET {BASE URL}/{Service Name}/jadwaldokter/kodepoli/{kodepoli}/tanggal/{tanggal}`
- **Fungsi**: Melihat referensi jadwal dokter di Aplikasi HFIS.
- **Parameter**: `kodepoli` (contoh: `ANA`), `tanggal` (contoh: `2021-08-07`).
- **Dekripsi**: Response **perlu didekripsi** di sisi client.
- **Response**:
```json
{
  "response": {
    "list": [
      {
        "kodesubspesialis": "ANA",
        "hari": 4,
        "kapasitaspasien": 54,
        "libur": 0,
        "namahari": "KAMIS",
        "jadwal": "08:00 - 12:00",
        "namasubspesialis": "ANAK",
        "namadokter": "DR. OKTORA WAHYU WIJAYANTO, SP.A",
        "kodepoli": "ANA",
        "namapoli": "Anak",
        "kodedokter": 33690
      }
    ]
  },
  "metadata": { "message": "Ok", "code": 200 }
}
```

### 1.4 Referensi Poli Finger Print *(New)*
- **Endpoint**: `GET {BASE URL}/{Service Name}/ref/poli/fp`
- **Fungsi**: Melihat referensi poli finger print.
- **Dekripsi**: Response **perlu didekripsi** di sisi client.
- **Response**: `response.list` berisi `kodesubspesialis`, `namasubspesialis`, `kodepoli`, `namapoli`.

### 1.5 Referensi Pasien Finger Print *(New)*
- **Endpoint**: `GET {BASE URL}/{Service Name}/ref/pasien/fp/identitas/{nik/noka}/noidentitas/{noidentitas}`
- **Fungsi**: Melihat referensi pasien finger print.
- **Parameter**: `{nik/noka}` diisi `nik` atau `noka`; `{noidentitas}` diisi nomornya.
- **Dekripsi**: Response **perlu didekripsi** di sisi client.
- **Response**:
```json
{
  "response": {
    "nomorkartu": "0000000000031",
    "nik": "6748373747440003",
    "tgllahir": "2000-04-02",
    "daftarfp": 1
  },
  "metadata": { "message": "Ok", "code": 1 }
}
```

### 1.6 Update Jadwal Dokter
- **Endpoint**: `POST {BASE URL}/{Service Name}/jadwaldokter/updatejadwaldokter`
- **Fungsi**: Update jadwal dokter di Aplikasi HFIS.
- **Request**:
```json
{
  "kodepoli": "ANA",
  "kodesubspesialis": "ANA",
  "kodedokter": 12346,
  "jadwal": [
    { "hari": "1", "buka": "08:00", "tutup": "10:00" },
    { "hari": "2", "buka": "15:00", "tutup": "17:00" }
  ]
}
```
- **Response**: `{"metadata": {"message": "Ok", "code": 200}}`
- **Catatan**: Pengajuan jam 00.00–20.00 akan di-approve manual oleh BPJS/cabang jam 20.01–00.00. Jika lewat 00.00 belum di-approve, sistem akan auto-approve dan berlaku H+1.

### 1.7 Tambah Antrean
- **Endpoint**: `POST {BASE URL}/{Service Name}/antrean/add`
- **Fungsi**: Menambah Antrean RS ke server BPJS.
- **Request**:
```json
{
  "kodebooking": "16032021A001",
  "jenispasien": "JKN",
  "nomorkartu": "00012345678",
  "nik": "3212345678987654",
  "nohp": "085635228888",
  "kodepoli": "ANA",
  "namapoli": "Anak",
  "pasienbaru": 0,
  "norm": "123345",
  "tanggalperiksa": "2021-01-28",
  "kodedokter": 12345,
  "namadokter": "Dr. Hendra",
  "jampraktek": "08:00-16:00",
  "jeniskunjungan": 1,
  "nomorreferensi": "0001R0040116A000001",
  "nomorantrean": "A-12",
  "angkaantrean": 12,
  "estimasidilayani": 1615869169000,
  "sisakuotajkn": 5,
  "kuotajkn": 30,
  "sisakuotanonjkn": 5,
  "kuotanonjkn": 30,
  "keterangan": "Peserta harap 30 menit lebih awal guna pencatatan administrasi."
}
```
- **Catatan**: `nomorkartu` dan `nomorreferensi` diisi kosong (`""`) jika `jenispasien` = `NON JKN`. `kodepoli` memakai kode subspesialis BPJS.
- **Response**: `{"metadata": {"message": "Ok", "code": 200}}`

### 1.8 Tambah Antrean Farmasi *(New)*
- **Endpoint**: `POST {BASE URL}/{Service Name}/antrean/farmasi/add`
- **Fungsi**: Menambah Antrean Farmasi RS.
- **Request**:
```json
{
  "kodebooking": "16032021A001",
  "jenisresep": "racikan",
  "nomorantrean": 1,
  "keterangan": ""
}
```
- **Catatan**: `jenisresep` bernilai `"racikan"` atau `"non racikan"`.
- **Response**: `{"metadata": {"message": "Ok", "code": 200}}`

### 1.9 Update Waktu Antrean *(Update)*
- **Endpoint**: `POST {BASE URL}/{Service Name}/antrean/updatewaktu`
- **Fungsi**: Mengirimkan waktu tunggu / waktu layan (Task ID).
- **Request**:
```json
{
  "kodebooking": "16032021A001",
  "taskid": 1,
  "waktu": 1616559330000,
  "jenisresep": "Tidak ada"
}
```
- **Catatan**: `jenisresep` (`"Tidak ada"` / `"Racikan"` / `"Non racikan"`) khusus RS yang sudah implementasi antrean farmasi; jika belum, field ini dapat dihilangkan.
- **Response**: `{"metadata": {"message": "Ok", "code": 200}}`

### 1.10 Batal Antrean
- **Endpoint**: `POST {BASE URL}/{Service Name}/antrean/batal`
- **Fungsi**: Membatalkan antrean pasien.
- **Request**: `{"kodebooking": "16032021A001", "keterangan": "Alasan pembatalan"}`
- **Response**: `{"metadata": {"message": "Ok", "code": 200}}`

### 1.11 List Waktu Task Id
- **Endpoint**: `POST {BASE URL}/{Service Name}/antrean/getlisttask`
- **Fungsi**: Melihat riwayat waktu task id yang telah dikirim ke BPJS.
- **Dekripsi**: Response **perlu didekripsi** di sisi client.
- **Request**: `{"kodebooking": "Y03-20#1617068533"}`
- **Response**: `response.list` berisi `wakturs`, `waktu`, `taskname`, `taskid`, `kodebooking`.

### 1.12 Dashboard Per Tanggal & Per Bulan
- **Per Tanggal**: `GET {Base URL}/{Service Name}/dashboard/waktutunggu/tanggal/{YYYY-MM-DD}/waktu/{rs|server}`
- **Per Bulan**: `GET {Base URL}/{Service Name}/dashboard/waktutunggu/bulan/{MM}/tahun/{YYYY}/waktu/{rs|server}`
- **Fungsi**: Mengambil data monitoring waktu tunggu & waktu layan (dalam detik).
- **Catatan**: `waktu=server` (dicatat server BPJS saat menerima data) vs `waktu=rs` (waktu yang dikirim RS).

### 1.13 Monitoring Pendaftaran Antrean *(New)*
Keempat endpoint berikut mengembalikan struktur `response.list` yang sama dan **perlu didekripsi** di sisi client:
1. **Antrean Per Tanggal**: `GET {BASE URL}/{Service Name}/antrean/pendaftaran/tanggal/{tanggal}`
2. **Antrean Per Kode Booking**: `GET {BASE URL}/{Service Name}/antrean/pendaftaran/kodebooking/{kodebooking}`
3. **Antrean Belum Dilayani**: `GET {BASE URL}/{Service Name}/antrean/pendaftaran/aktif`
4. **Antrean Belum Dilayani (Filter)**: `GET {BASE URL}/{Service Name}/antrean/pendaftaran/kodepoli/{kodepoli}/kodedokter/{kodedokter}/hari/{hari}/jampraktek/{jampraktek}`

**Field Item `response.list`**: `kodebooking`, `tanggal`, `kodepoli`, `kodedokter`, `jampraktek`, `nik`, `nokapst`, `nohp`, `norekammedis`, `jeniskunjungan`, `nomorreferensi`, `sumberdata`, `ispeserta`, `noantrean`, `estimasidilayani`, `createdtime`, `status`.

---

## Bagian 2: WS RS (Diakses oleh Mobile JKN / BPJS)

Endpoint di bawah ini **dibuat oleh RS** dan URL-nya didaftarkan ke BPJS.
- **Metadata Code Standar**: `200` (Sukses), `201` (Gagal — isi `message` sesuai kondisi di lapangan), `202` (Pasien Baru — khusus *Ambil Antrean*).

### 2.1 Token
- **Method**: `GET`
- **Header**: `x-username: {user akses}`, `x-password: {password akses}`
- **Fungsi**: Menghasilkan token untuk autentikasi request BPJS berikutnya.
- **Response**:
```json
{
  "response": { "token": "1231242353534645645" },
  "metadata": { "message": "Ok", "code": 200 }
}
```

**Header untuk semua endpoint WS RS di bawah ini (2.2 – 2.11):**
```http
x-token: {token}
x-username: {user akses}
```

### 2.2 Status Antrean
- **Method**: `POST`
- **Request**: `{"kodepoli": "ANA", "kodedokter": 12346, "tanggalperiksa": "2020-01-28", "jampraktek": "08:00-16:00"}`
- **Response**: `response` berisi `namapoli`, `namadokter`, `totalantrean`, `sisaantrean`, `antreanpanggil`, `sisakuotajkn`, `kuotajkn`, `sisakuotanonjkn`, `kuotanonjkn`, `keterangan`.

### 2.3 Ambil Antrean
- **Method**: `POST`
- **Request**: `nomorkartu`, `nik`, `nohp`, `kodepoli`, `norm`, `tanggalperiksa`, `kodedokter`, `jampraktek`, `jeniskunjungan`, `nomorreferensi`.
- **Response**: `response` berisi `nomorantrean`, `angkaantrean`, `kodebooking`, `norm`, `namapoli`, `namadokter`, `estimasidilayani` (ms), `sisakuotajkn`, `kuotajkn`, `sisakuotanonjkn`, `kuotanonjkn`, `keterangan`.
- **Catatan**: Jika pasien belum punya `norm`, balas `metadata.code = 202` agar Mobile JKN memanggil **Info Pasien Baru**.

### 2.4 Sisa Antrean
- **Method**: `POST`
- **Request**: `{"kodebooking": "16032021A001"}`
- **Response**: `response` berisi `nomorantrean`, `namapoli`, `namadokter`, `sisaantrean`, `antreanpanggil`, `waktutunggu` (detik, formula: `SPM * (sisa antrean - 1)`), `keterangan`.

### 2.5 Batal Antrean
- **Method**: `POST` (Path contoh di katalog: `{BASE URL}/antrean/batal`)
- **Request**: `{"kodebooking": "16032021A001", "keterangan": "Ada kebutuhan mendadak"}`
- **Response**: `{"metadata": {"message": "Ok", "code": 200}}`

### 2.6 Check In
- **Method**: `POST`
- **Request**: `{"kodebooking": "16032021A001", "waktu": 1616559330000}` (`waktu` dalam ms)
- **Response**: `{"metadata": {"code": 200, "message": "OK"}}`

### 2.7 Info Pasien Baru
- **Method**: `POST`
- **Fungsi**: Menerima data pasien baru dari Mobile JKN jika saat *Ambil Antrean* RS membalas `code: 202`.
- **Request**: `nomorkartu`, `nik`, `nomorkk`, `nama`, `jeniskelamin`, `tanggallahir`, `nohp`, `alamat`, `kodeprop`, `namaprop`, `kodedati2`, `namadati2`, `kodekec`, `namakec`, `kodekel`, `namakel`, `rw`, `rt`.
- **Response**: `{"response": {"norm": "123456"}, "metadata": {"message": "Harap datang ke admisi untuk melengkapi data rekam medis", "code": 200}}`

### 2.8 Jadwal Operasi RS
- **Method**: `POST`
- **Request**: `{"tanggalawal": "2019-12-11", "tanggalakhir": "2019-12-13"}`
- **Response**: `response.list` berisi `kodebooking`, `tanggaloperasi`, `jenistindakan`, `kodepoli` (subspesialis BPJS), `namapoli`, `terlaksana` (0/1), `nopeserta`, `lastupdate` (ms).

### 2.9 Jadwal Operasi Pasien
- **Method**: `POST`
- **Request**: `{"nopeserta": "0000000000123"}`
- **Response**: `response.list` berisi `kodebooking`, `tanggaloperasi`, `jenistindakan`, `kodepoli` (subspesialis BPJS), `namapoli`, `terlaksana` (0/1).

### 2.10 Ambil Antrean Farmasi *(New)*
- **Method**: `POST`
- **Request**: `{"kodebooking": "00012345678"}`
- **Response**: `response` berisi `jenisresep` (`"Racikan/Non Racikan"`), `nomorantrean`, `keterangan`.

### 2.11 Status Antrean Farmasi *(New)*
- **Method**: `POST`
- **Request**: `{"kodebooking": "00012345678"}`
- **Response**: `response` berisi `jenisresep`, `totalantrean`, `sisaantrean`, `antreanpanggil`, `keterangan`.

# 02. Alur Pelayanan & Task ID BPJS

[⬅️ Bab Sebelumnya](01-pendahuluan-dan-akses.md) | [🏠 Beranda](README.md) | [Bab Selanjutnya ➡️](03-modul-pendaftaran-dan-kiosk.md)

---

## 2.1 Alur Pelayanan Pasien Rumah Sakit (Fokus Rawat Jalan)

Pelayanan pasien di rumah sakit terbagi menjadi 3 instalasi utama: **Rawat Jalan (Rajal)**, **Gawat Darurat (IGD)**, dan **Rawat Inap (Ranap)**. Khusus untuk **Rawat Jalan**, pasien dapat mendaftar melalui jalur **Online** (Web / Mobile JKN) maupun **Offline** (Anjungan Mandiri / Kiosk di rumah sakit), kemudian berlanjut hingga pengarsipan **Rekam Medis Rawat Jalan**:

```mermaid
flowchart TD
    A["1. Pendaftaran Awal Pasien"] -->|Online: Web / Mobile JKN| B1["Dapat Kode Booking (Task 1 saat Check-in)"]
    A -->|Offline: Kiosk / Anjungan Mandiri| B2["Pilih Mandiri / BPJS / Umum & Cetak Karcis (Task 1)"]

    B1 --> C["2. Loket Pendaftaran Rajal (Panggil: Task 2 -> Selesai: Task 3)"]
    B2 --> C
    C -->|Pasien Baru / Lama & Verifikasi Penjamin| D["Daftarkan Kunjungan & Terbitkan SEP (BPJS)"]
    D --> E["3. Keperawatan Rajal (Asesmen Awal, TTV, CPPT, BMHP)"]
    E --> F["4. Pemeriksaan Dokter Rajal (Panggil: Task 4)"]

    F --> G{"Perlu Penunjang?"}
    G -->|Ya| H["Laboratorium / Radiologi"]
    H --> F

    G -->|Tidak| I["Simpan SOAP, ICD-10, ICD-9-CM & E-Resep (Task 5)"]
    I --> J{"Tindak Lanjut"}
    J -->|Ada Resep Obat| K["5. Farmasi Rajal (Terima: Task 6 -> Serah: Task 7)"]
    J -->|Tanpa Resep / Setelah Obat| L["6. Kasir / Billing Rajal"]
    K --> L
    J -->|Perlu Rawat Inap| M["Terbit SPRI & Masuk Rawat Inap"]

    L --> N["7. Rekam Medis Rawat Jalan (Audit RME, Cetak SEP/Resep, Sync Task ID BPJS)"]
    M --> N
    N --> O["8. Pengiriman SATUSEHAT Kemenkes RI (Encounter & FHIR Bundle Rajal)"]
```

---

## 2.2 Penyelarasan Task ID Antrean BPJS Kesehatan

Untuk pasien peserta JKN-KIS (BPJS Kesehatan) maupun pemantauan waktu tunggu internal, SIMRS secara otomatis mencatat dan menyinkronkan *timestamp* **Task ID** ke server Antrean Online BPJS:

| Task ID | Nama Status | Kapan Tercatat di SIMRS? | Unit / Halaman Terkait |
| :---: | :--- | :--- | :--- |
| **Task 1** | Mulai Waktu Tunggu Admisi | Pasien mengambil tiket di Kiosk (`Offline`), daftar via Web (`/daftarantrian`), check-in Mobile JKN (`MJKN`), atau petugas menekan tombol **Checkin/Hadir** di Pendaftaran Rajal. | Kiosk / Web / Front Office |
| **Task 2** | Mulai Pelayanan Admisi | Petugas pendaftaran menekan tombol **Panggil Pendaftaran** pada detail antrean pasien. | Pendaftaran Rajal |
| **Task 3** | Selesai Pelayanan Admisi | Petugas pendaftaran selesai mendaftarkan kunjungan/SEP dan menekan tombol **Selesai Pendaftaran**. | Pendaftaran Rajal |
| **Task 4** | Mulai Pelayanan Poliklinik | Dokter menekan tombol **Panggil** atau **Panggil Tanpa Suara** di halaman proses Pemeriksaan Rajal. | Dokter Poliklinik |
| **Task 5** | Selesai Pelayanan Poliklinik | Dokter selesai mengisi pemeriksaan & menekan **Lanjutkan Farmasi** (jika ada e-resep) atau **Selesai Pelayanan**. | Dokter Poliklinik |
| **Task 6** | Mulai Pelayanan Farmasi | Bagian farmasi menerima e-resep dan memulai proses penyiapan/peracikan obat. | Farmasi / Apotek |
| **Task 7** | Selesai Pelayanan Farmasi | Petugas farmasi menyerahkan obat kepada pasien (*Obat Diserahkan*). | Farmasi / Apotek |
| **Task 99** | Antrean Dibatalkan | Petugas menekan tombol **Batal** disertai alasan pembatalan (status kunjungan ikut dibatalkan). | Pendaftaran / Rekam Medis |

> 📌 **Catatan Penting:**  
> - Jika koneksi ke server BPJS sempat terkendala saat tombol **Checkin/Hadir** atau **Selesai Pendaftaran** ditekan, data tetap tersimpan lokal dengan status **Belum Sync (`Pending`)** dan dapat disinkronkan ulang melalui modul **Rekam Medis Rawat Jalan** (*Monitoring TaskId BPJS*).  
> - Pastikan urutan **Task 1 → Task 7** berjalan berurutan agar kepatuhan waktu tunggu BPJS tetap terjaga.

---

[⬅️ Bab Sebelumnya](01-pendahuluan-dan-akses.md) | [Lanjut ke 03. Modul Pendaftaran & Anjungan Antrean ➡️](03-modul-pendaftaran-dan-kiosk.md)

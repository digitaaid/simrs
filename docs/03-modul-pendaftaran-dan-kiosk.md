# 03. Modul Pendaftaran & Anjungan Antrean

[⬅️ Bab Sebelumnya](02-alur-pelayanan-dan-antrean.md) | [🏠 Beranda](README.md) | [Bab Selanjutnya ➡️](04-modul-keperawatan.md)

---

## 3.1 Jalur Pendaftaran Awal Pasien Rawat Jalan (Online & Offline)

Sebelum dilayani di loket pendaftaran atau langsung menuju poliklinik, pasien Rawat Jalan dapat memperoleh **Kode Booking** dan **Nomor Antrean** melalui dua jalur:

### A. Pendaftaran Online
1. **Pendaftaran Online via Web SIMRS** (`/daftarantrian`)
   - Pasien/keluarga membuka halaman pendaftaran online di web rumah sakit.
   - Masukkan **NIK** lalu klik **Cek Pasien** untuk menarik data pasien lama (No. RM, Nama, No. Kartu BPJS).
   - Pilih **Tanggal Periksa**, lalu klik **Cek Jadwal** untuk melihat daftar jadwal dokter poliklinik yang tersedia pada hari tersebut.
   - Pilih jenis pasien (`JKN` / `NON-JKN`), lengkapi No. HP, pilih jadwal dokter, lalu klik **Daftar Antrian**.
   - Sistem membuat **Kode Booking** dan **Nomor Antrean** (`Task ID 1`, metode `Web`) serta menampilkan bukti antrean online (`/antrianonline/{kodebooking}`).
2. **Pendaftaran Online via Aplikasi Mobile JKN (MJKN)**
   - Pasien peserta BPJS Kesehatan mendaftar melalui aplikasi Mobile JKN yang terhubung langsung dengan API Antrean BPJS SIMRS (`ambilantrean`).
   - Saat tiba di rumah sakit, pasien melakukan **Check-in** melalui Mobile JKN (`checkin`) atau melalui Anjungan Mandiri/loket pendaftaran untuk mengaktifkan **Task ID 1**.

### B. Pendaftaran Offline (Anjungan Antrean Mandiri / Kiosk)
Menu: `Antrian > Anjungan Antrian` (`/anjunganantrian`)

Saat pasien datang langsung ke rumah sakit tanpa mendaftar online, pasien menggunakan mesin **Anjungan Antrian (Kiosk)** yang menyediakan 3 layanan utama:
1. **ANJUNGAN MANDIRI** (`/anjunganantrian/mandiri`)
   - Khusus pendaftaran mandiri pasien BPJS menggunakan **NIK** atau **Nomor Kartu BPJS**.
   - Sistem otomatis mengecek kepesertaan aktif VClaim, data rujukan FKTP/RS, serta Surat Kontrol yang berlaku, lalu mencetak tiket antrean dan SEP mandiri (bila memenuhi syarat).
2. **PASIEN BPJS (JKN)** (`/anjunganantrian/bpjs`)
   - Mengambil nomor antrean pendaftaran khusus pasien peserta BPJS Kesehatan (`Task ID 1`, metode `Offline`) untuk diproses oleh petugas di loket pendaftaran.
3. **PASIEN UMUM (NON-JKN)** (`/anjunganantrian/umum`)
   - Mengambil nomor antrean pendaftaran pasien umum atau asuransi non-BPJS (`Task ID 1`, metode `Offline`).

> 🖨️ **Cetak & Utilitas Kiosk:**  
> Mesin kiosk otomatis mencetak karcis antrean (`/anjunganantrian/print/{kodebooking}`) yang memuat **Kode Booking**, **Nomor Antrean**, **Poliklinik Tujuan**, **Dokter**, dan **Estimasi Jam Pelayanan**. Tersedia pula tombol **Reload**, **Antrian BPJS**, dan **Test Printer** di bagian bawah layar kiosk.

---

## 3.2 Display Antrean Poliklinik & Farmasi

- **Display Antrean Poli (`Antrian > Display Antrian` / `/displayantrian`)**:
  - Ditampilkan pada layar TV di ruang tunggu pendaftaran dan poliklinik.
  - Menampilkan nomor antrean yang sedang dipanggil secara *real-time* beserta suara pemanggil otomatis.
- **Display Antrean Farmasi (`Antrian > Display Antrian Farmasi` / `/displayantrianfarmasi`)**:
  - Ditampilkan pada layar TV di ruang tunggu farmasi/apotek.
  - Memisahkan daftar resep yang **Sedang Disiapkan** dan **Siap Diambil**.

---

## 3.3 Pendaftaran Rawat Jalan (Loket Front Office)
Menu: `Pelayanan Rawat Jalan > Pendaftaran Rajal` (`/rajal/pendaftaran`)

Petugas loket pendaftaran memverifikasi pasien yang sudah mengambil antrean (baik dari Web, Mobile JKN, maupun Kiosk Offline):

### 1. Pencarian & Pemantauan Antrean
- Gunakan filter **Tanggal Periksa** (tersedia tombol cepat **Hari Ini**, **Prev**, dan **Next**), filter **Jadwal Dokter**, **Jenis Pasien** (`JKN` / `NON-JKN`), dan **Status Task ID**.
- Gunakan kolom **Pencarian** untuk mencari pasien berdasarkan No. RM, NIK, Nama, atau Kode Booking.
- Tersedia tombol **Export / Laporan Pendaftaran (Excel)** serta ringkasan **Analisa Dokter** untuk rekap harian front office.

### 2. Proses Pendaftaran Pasien (`/rajal/pendaftaran/proses/{kodebooking}`)
Klik tombol **Proses** pada baris antrean pasien untuk membuka halaman detail pendaftaran:
1. **Check-in / Panggil Pasien**:
   - Jika pasien online belum check-in, klik **Checkin/Hadir** untuk mencatat **Task ID 1**.
   - Klik **Panggil Pendaftaran** untuk memanggil pasien ke loket dan mencatat **Task ID 2**.
2. **Verifikasi Data Pasien** (Tab **Data Pasien** & **Identitas**):
   - Cocokkan identitas pasien (No. RM, NIK, Nama, Tanggal Lahir, Alamat, No. HP). Jika pasien baru, lengkapi data pasien dan simpan agar mendapatkan No. RM.
3. **Verifikasi Penjamin & Berkas BPJS** (Tab **Berkas BPJS**):
   - Untuk pasien **Umum / Non-JKN**, pastikan jaminan kunjungan diset ke *Umum* atau asuransi terkait.
   - Untuk pasien **BPJS Kesehatan (JKN)**, cek Rujukan FKTP/RS atau Surat Kontrol, lalu terbitkan **SEP (Surat Eligibilitas Peserta)**.
4. **Daftarkan Kunjungan & Selesaikan Pendaftaran**:
   - Pastikan **Kunjungan** pasien sudah terbentuk/terdaftar (pilih Unit/Poliklinik, Dokter, Jaminan, dan Cara Masuk).
   - Klik tombol **Selesai Pendaftaran**:
     - Sistem memvalidasi bahwa kunjungan sudah terdaftar.
     - Status antrean berubah menjadi **Task ID 3** dan otomatis disinkronkan ke server Antrean BPJS (jika bridging aktif).
     - Pasien otomatis masuk ke daftar antrean **Keperawatan Rajal** di poliklinik tujuan.
5. **Pembatalan Antrean (Bila Pasien Tidak Hadir / Batal)**:
   - Klik tombol **Batal**, isi alasan pembatalan pada modal konfirmasi, lalu klik **Ya, Batalkan Antrian & Kunjungan**. Status berubah menjadi **Task ID 99** (dan batal di BPJS jika bridging aktif) serta tercatat di **Log Aktivitas**.

> 💡 **Tab Pendukung di Proses Pendaftaran Rajal:**  
> Petugas juga dapat memeriksa tab **Riwayat Kunjungan**, **Antrian**, **CPPT**, **Layanan**, dan **Nota Pembayaran** langsung dari halaman yang sama.

---

## 3.4 Pendaftaran Instalasi Gawat Darurat (IGD)
Menu: `Pelayanan Gawat Darurat > Pendaftaran IGD` (`/igd/pendaftaran`)

1. Buka menu **Pendaftaran IGD**.
2. Untuk pasien gawat darurat yang identitas resminya belum diketahui, sistem menyediakan registrasi cepat (*Mr./Mrs. X*).
3. Isi data pengantar / penanggung jawab dan asal kedatangan (Datang Sendiri / Rujukan Faskes Lain / Ambulans).
4. Klik **Simpan Pendaftaran IGD**. Pasien langsung tampil di antrean triase IGD.

---

## 3.5 Pendaftaran Rawat Inap (Ranap)
Menu: `Pelayanan Rawat Inap > Pendaftaran Ranap` (`/ranap/pendaftaran`)

1. Pasien masuk rawat inap harus memiliki **Surat Perintah Rawat Inap (SPRI)** dari dokter poli atau IGD.
2. Buka menu **Pendaftaran Ranap**.
3. Pilih kunjungan pasien yang dirujuk ke rawat inap.
4. Tentukan ruangan / bangsal perawatan, kelas kamar, dan nomor bed yang masih tersedia.
   - Pantau ketersediaan ranjang kosong melalui menu `Pelayanan Rawat Inap > Display Ranap`.
5. Klik **Proses Masuk Rawat Inap**.

---

## 3.6 Cetak Dokumen Pendaftaran
Setelah pasien terdaftar, petugas dapat mencetak dokumen penunjang:
- **Label Pasien & Barcode**: Ditempelkan pada berkas rekam medis, tabung spesimen darah, dan botol sampel.
- **Gelang Pasien**: Dikenakan pada pergelangan tangan pasien (*Biru: Laki-laki, Merah Muda: Perempuan, Klip Kuning: Risiko Jatuh, Klip Merah: Alergi*).
- **Lembar SEP**: Bukti keabsahan penjaminan pasien BPJS Kesehatan (dapat juga dicetak ulang dari menu Rekam Medis Rajal).

---

[⬅️ Bab Sebelumnya](02-alur-pelayanan-dan-antrean.md) | [Lanjut ke 04. Modul Pelayanan Keperawatan ➡️](04-modul-keperawatan.md)

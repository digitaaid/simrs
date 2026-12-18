# 04. Modul Pelayanan Keperawatan

[⬅️ Bab Sebelumnya](03-modul-pendaftaran-dan-kiosk.md) | [🏠 Beranda](README.md) | [Bab Selanjutnya ➡️](05-modul-pemeriksaan-dokter.md)

---

## 4.1 Keperawatan Rawat Jalan (Rajal)
Menu: `Pelayanan Rawat Jalan > Keperawatan Rajal` (`/rajal/keperawatan`)

Perawat poliklinik bertugas melakukan asesmen awal sebelum pasien diperiksa oleh dokter spesialis:
1. Buka menu **Keperawatan Rajal**, filter berdasarkan **Tanggal Periksa** dan **Jadwal Dokter / Poliklinik** tempat Anda bertugas.
2. Pasien yang telah selesai di loket pendaftaran (**Task ID 3**) akan muncul di daftar antrean poliklinik.
3. Klik tombol **Proses** pada baris pasien (`/rajal/keperawatan/proses/{kodebooking}`):
   - **Asesmen Keperawatan Rajal**:
     - **Tanda-tanda Vital (TTV)**: Tekanan Darah (Sistolik / Diastolik), Nadi (bpm), Laju Pernapasan (x/menit), dan Suhu Tubuh (°C).
     - **Antropometri**: Berat Badan (BB) dan Tinggi Badan (TB) — sistem otomatis menghitung Indeks Massa Tubuh (IMT).
     - **Anamnesis Awal**: Keluhan utama yang dirasakan pasien saat ini.
     - **Skrining Alergi, Risiko Jatuh & Nyeri**: Riwayat alergi obat/makanan, skala risiko jatuh, dan skala nyeri.
   - **CPPT & Layanan/Tindakan**: Catat CPPT keperawatan atau input tindakan keperawatan bila ada.
   - **Pemakaian BMHP Rajal** (`Pelayanan Rawat Jalan > Pemakaian BMHP Rajal` / `/rajal/pemakaian-bmhp`): Catat pemakaian Bahan Medis Habis Pakai bila digunakan selama pelayanan di poliklinik.
4. Klik tombol **Selesai Perawat** setelah asesmen selesai disimpan.
   - Data asesmen otomatis tersimpan ke Rekam Medis Elektronik (RME) dan pasien siap dipanggil oleh **Dokter Poliklinik**.

---

## 4.2 Triase & Keperawatan IGD
Menu: `Pelayanan Gawat Darurat > Keperawatan IGD`

### 1. Triase Pasien Gawat Darurat:
- Buka antrean IGD dan klik **Triase Pasien**.
- Tentukan kategori tingkat kegawatdaruratan:
  - **ATS 1 (Resusitasi)**: Henti jantung/napas, ancaman nyawa langsung (warna Merah).
  - **ATS 2 (Emergency)**: Nyeri dada hebat, sesak berat, syok (warna Oranye).
  - **ATS 3 (Urgent)**: Nyeri sedang, dehidrasi sedang, fraktur tanpa syok (warna Kuning).
  - **ATS 4 (Semi-Urgent)**: Luka ringan, demam tanpa komplikasi (warna Hijau).
  - **ATS 5 (Non-Urgent)**: Kontrol luka, keluhan ringan (warna Biru).
- Catat evaluasi primer: *Airway, Breathing, Circulation, Disability (GCS)*.

### 2. Asesmen Lanjutan & Observasi:
- Catat tindakan keperawatan yang dilakukan (pemasangan jalur IV/infus, nebulizer, oksigen, EKG).
- Catat grafik observasi kondisi pasien jam ke jam hingga ada keputusan rawat inap atau pulang.

---

## 4.3 Keperawatan Rawat Inap (Ranap)
Menu: `Pelayanan Rawat Inap > Keperawatan Ranap`

Di ruang rawat inap, perawat memiliki fitur dokumentasi klinis terpadu:
- **CPPT (Catatan Perkembangan Pasien Terintegrasi)**:
  - Format dokumentasi SOAP/SBAR keperawatan harian per shift dinas.
- **Grafik Tanda Vital**:
  - Masukkan catatan suhu, denyut nadi, dan tensi setiap pergantian shift untuk menghasilkan grafik tren suhu dan hemodinamik pasien.
- **SBAR Handover (Timbang Terima)**:
  - Mengisi catatan serah terima pasien antar shift dinas (*Situation, Background, Assessment, Recommendation*) guna menjamin keselamatan pasien (*patient safety*).
- **Perintah Lisan / Telepon (TBaK)**:
  - Jika perawat menerima instruksi dokter via telepon: Tulis perintah, Baca kembali, dan Konfirmasi (TBaK). Dokter akan menandatanganinya saat visite berikutnya.
- **Implementasi & Pemberian Obat**:
  - Mencatat jam realisasi pemberian obat suntik atau oral sesuai resep dokter.

---

[⬅️ Bab Sebelumnya](03-modul-pendaftaran-dan-kiosk.md) | [Lanjut ke 05. Modul Pemeriksaan Dokter (RME & SOAP) ➡️](05-modul-pemeriksaan-dokter.md)

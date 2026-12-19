# PRD — SIMRS

**Status:** Draft berdasarkan dokumentasi dan struktur repository  
**Tujuan:** Memberi konteks produk konsisten bagi tim dan AI saat merencanakan, mengubah, atau meninjau SIMRS.  
**Sumber:** `README.md`, `ROADMAP.md`, `SECURITY.md`, `AGENTS.md`, dan struktur aplikasi. Detail operasional serta kebijakan rumah sakit perlu dikonfirmasi pemilik produk.

## 1. Ringkasan Produk

SIMRS adalah aplikasi web untuk mendukung administrasi rumah sakit, alur pelayanan klinis, rekam medis elektronik, farmasi, penunjang medis, keuangan, kepegawaian, serta integrasi eksternal. Sistem mendukung proses dari pendaftaran dan antrean hingga pelayanan, dokumentasi klinis, farmasi, pembayaran, dan pelaporan.

Dokumen ini menjelaskan arah dan kebutuhan tingkat produk. Aturan implementasi dan teknologi mengikuti `AGENTS.md`; rencana pengembangan terperinci tetap dicatat dalam `ROADMAP.md`.

## 2. Masalah dan Tujuan

### Masalah yang ditangani

- Proses layanan dan administrasi rumah sakit melibatkan banyak fungsi dan unit.
- Petugas membutuhkan akses sesuai peran terhadap data dan alur pasien.
- Rekam medis dan transaksi operasional perlu terhubung dengan alur layanan terkait.
- Pertukaran data dengan BPJS Kesehatan dan SATUSEHAT membutuhkan dukungan integrasi.

### Tujuan produk

1. Mendukung kesinambungan proses pasien lintas unit dan jenis layanan.
2. Menyediakan pencatatan klinis dan administrasi yang konsisten serta dapat ditelusuri.
3. Menjaga kerahasiaan data dengan kontrol akses dan penanganan data yang aman.
4. Mendukung integrasi eksternal dan pelaporan operasional.
5. Mengurangi pekerjaan berulang melalui alur digital yang jelas bagi tiap peran.

## 3. Pengguna dan Peran

Peran ini disimpulkan dari modul aplikasi. Rincian kewenangan harus mengikuti konfigurasi permission dan kebijakan rumah sakit.

- Petugas pendaftaran dan admisi
- Dokter
- Perawat dan tenaga klinis
- Petugas farmasi/apoteker
- Petugas laboratorium, radiologi, dan penunjang lain
- Kasir, petugas keuangan, dan casemix/klaim
- Petugas kepegawaian dan absensi
- Administrator aplikasi dan pengelola akses
- Pasien/pengunjung pada anjungan antrean atau alur check-in yang tersedia

## 4. Cakupan Produk

### Cakupan yang tercermin di repository

- Pendaftaran, antrean, check-in, dan display antrean.
- Pelayanan Rawat Jalan, IGD, dan Rawat Inap beserta dokumentasi klinis pada modul terkait.
- Rekam medis elektronik dan pencetakan dokumen klinis/administratif.
- Farmasi, resep, persediaan, pemesanan, mutasi, dan stok opname.
- Laboratorium, radiologi, dan layanan penunjang.
- Kasir, transaksi, laporan keuangan, dan casemix.
- Data pegawai, jadwal, absensi, serta administrasi akses.
- Integrasi BPJS (Antrean, VClaim, Aplicares) dan SATUSEHAT.

Daftar tersebut menggambarkan cakupan yang didokumentasikan, bukan jaminan seluruh alur sudah lengkap atau tervalidasi di produksi.

### Di luar penetapan PRD ini

- Menentukan SOP klinis atau keputusan medis.
- Menentukan tarif, kebijakan penjamin, atau aturan klaim rumah sakit.
- Menetapkan kewajiban hukum dan konfigurasi produksi tanpa persetujuan pemilik terkait.
- Menganggap item roadmap selesai sebelum implementasi dan operasional diverifikasi.

## 5. Alur Utama

1. Pasien mengambil antrean atau didaftarkan petugas.
2. Petugas memverifikasi identitas dan tujuan layanan serta membuat/memperbarui kunjungan.
3. Unit klinis memberikan pelayanan dan mencatat asesmen, pemeriksaan, tindakan, serta rencana sesuai kewenangan.
4. Permintaan resep atau pemeriksaan penunjang diteruskan ke unit terkait.
5. Farmasi dan/atau kasir memproses layanan sesuai tanggung jawabnya.
6. Dokumen, hasil, status layanan, dan kebutuhan integrasi diperbarui sesuai alur.
7. Pengguna berwenang meninjau laporan dan jejak aktivitas.

Alur dapat berbeda antara Rawat Jalan, IGD, Rawat Inap, dan layanan lain; perubahan harus memeriksa dampak lintas unit.

## 6. Kebutuhan Produk Tingkat Tinggi

- **Identitas dan kunjungan:** pengguna berwenang dapat mencari pasien, mengelola data demografi, dan membuat kunjungan tanpa mencampur episode pelayanan.
- **Antrean dan pendaftaran:** status antrean dapat dipantau dan diproses sesuai unit, jadwal, dan jenis layanan.
- **Dokumentasi klinis:** tenaga berwenang dapat membuat dan melihat catatan sesuai konteks kunjungan dan hak akses.
- **Farmasi dan persediaan:** resep dan transaksi persediaan tercatat dengan konsistensi stok serta riwayat perubahan.
- **Penunjang:** permintaan dan hasil pemeriksaan terkait dengan pasien serta kunjungan yang tepat.
- **Keuangan dan klaim:** transaksi dan data pendukung dapat ditelusuri ke layanan asal.
- **Integrasi:** pertukaran data eksternal memiliki status yang dapat dipantau dan kegagalan dapat ditindaklanjuti.
- **Administrasi:** pengelola berwenang dapat mengelola akun, role, permission, dan konfigurasi.
- **Audit:** perubahan data operasional dan akses yang diwajibkan kebijakan dapat ditelusuri tanpa membocorkan data sensitif ke log umum.

## 7. Kualitas, Keamanan, dan Batasan

- Terapkan hak akses minimum sesuai peran dan konteks layanan.
- Lindungi data pasien dan kredensial integrasi dari log, ekspor, dan tampilan yang tidak berwenang.
- Jaga integritas relasi pasien, kunjungan, resep, stok, transaksi, dan dokumen.
- Sediakan penanganan kesalahan aman dan informasi status integrasi yang berguna.
- Perubahan harus memperhatikan performa query, volume data, dan penggunaan bersamaan.
- Kebutuhan ketersediaan, pemulihan bencana, retensi, masking, persetujuan, dan penguncian rekam medis mengikuti kebijakan resmi serta roadmap yang statusnya perlu diverifikasi.
- Gunakan data sintetis untuk pengujian dan contoh AI; jangan gunakan data pasien nyata.

## 8. Indikator Keberhasilan

Usulan indikator berikut perlu disepakati pemilik produk; baseline dan target belum ditetapkan pada dokumentasi yang ditinjau.

- Tingkat keberhasilan penyelesaian alur pendaftaran hingga layanan per unit.
- Waktu tunggu antrean dan waktu penyelesaian proses operasional.
- Kelengkapan dokumentasi yang diwajibkan per alur.
- Kesalahan rekonsiliasi resep, stok, transaksi, atau kunjungan.
- Keberhasilan dan waktu pemulihan sinkronisasi integrasi eksternal.
- Ketersediaan sistem dan waktu pemulihan layanan.
- Temuan akses tidak sah dan insiden kebocoran data.

## 9. Prioritas dan Sumber Kebenaran

- Gunakan `ROADMAP.md` untuk status inisiatif dan urutan pekerjaan yang sudah dicatat.
- Jangan mengubah roadmap menjadi komitmen tanggal atau fitur tanpa kesepakatan pemilik produk.
- Untuk tugas baru, telaah modul/file aktif, data/model, alur terkait, permission, ActivityLog, serta dampak ke stok, billing, klaim, dan integrasi bila relevan.
- Jika aturan bisnis atau konsekuensi lintas modul belum jelas, minta klarifikasi sebelum mengubah perilaku sistem.
- Pisahkan fakta repository, asumsi, keputusan yang disetujui, dan pertanyaan terbuka dalam analisis AI.

## 10. Pertanyaan Terbuka untuk Pemilik Produk

- Siapa pemilik produk dan pengambil keputusan untuk tiap domain klinis/administratif?
- Rumah sakit, unit, jenis pengguna, dan proses mana yang menjadi prioritas pertama?
- Apa target terukur untuk performa, waktu tunggu, ketersediaan, dan keberhasilan integrasi?
- SOP mana yang menjadi acuan untuk finalisasi, koreksi/addendum, pembatalan, dan penghapusan?
- Bagaimana kebijakan consent, akses pasien, retensi, ekspor, dan pembukaan data darurat?
- Apa batasan produksi, dukungan, backup, pemulihan, serta pelaporan insiden?
- Bagaimana prioritas dan kriteria penerimaan setiap fase roadmap disetujui?

## 11. Cara AI Menggunakan Dokumen Ini

1. Baca `AGENTS.md` dan skill domain yang relevan sebelum mengubah kode.
2. Perlakukan PRD sebagai konteks produk tingkat tinggi, bukan sumber SOP klinis atau otorisasi baru.
3. Verifikasi klaim terhadap kode dan konfigurasi terkini; dokumentasi dapat tertinggal.
4. Nyatakan asumsi dan pertanyaan yang belum terjawab; jangan mengarang keputusan bisnis.
5. Jelaskan dampak lintas modul dan bukti validasi yang benar-benar dilakukan.
6. Hindari data pasien dan rahasia operasional dalam prompt, log, contoh, dan keluaran.

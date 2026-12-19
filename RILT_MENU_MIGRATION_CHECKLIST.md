# Checklist Migrasi Menu Livewire ke RILT

Catatan ini membandingkan menu aplikasi Livewire/AdminLTE dengan implementasi RILT. Perbarui status setelah halaman RILT menggantikan fungsi Livewire dan alur terkait selesai diverifikasi.

## Arti status

- ✅ **Selesai** — halaman Inertia khusus sudah tersedia; validasi alur kerja tetap dicatat.
- 🟨 **Placeholder** — tautan RILT tersedia, tetapi masih memakai halaman `RiltComingSoon`/fallback ke Livewire.
- ⬜ **Belum dimigrasikan** — belum ada implementasi RILT khusus yang terkonfirmasi.
- ❔ **Perlu verifikasi** — status halaman atau kesetaraan fungsi belum dapat dipastikan dari pemeriksaan kode.

> Catatan awal (2026-12-19): sidebar RILT berisi tautan luas, tetapi route generik `/rilt/{module}` mengarah ke `RiltComingSoon`. Karena itu, keberadaan tautan saja tidak dihitung sebagai migrasi selesai. Pendaftaran Rajal dan Keperawatan Rajal memiliki halaman Inertia khusus. Status ini adalah inventaris statis, bukan hasil uji runtime atau verifikasi kesetaraan seluruh fitur.

## Daftar menu RILT yang dipasangkan dengan menu Livewire

| Menu | Route RILT | Status | Catatan |
|---|---|---|---|
| Dashboard | `/rilt/home` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Antrian | `/rilt/anjunganantrian` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Display Antrian | `/rilt/displayantrian` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Display Antrian Farmasi | `/rilt/displayantrianfarmasi` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Dashboard Rawat Jalan | `/rilt/dashboard` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Monitoring Antrian Bulan | `/rilt/monitoring-rajal` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pelayanan Rawat Jalan | `/rilt/rajal/pendaftaran` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Keperawatan Rajal | `/rilt/rajal/keperawatan` | ✅ Selesai | Halaman Inertia tersedia; verifikasi seluruh alur tetap perlu dilakukan. |
| Pemakaian BMHP Rajal | `/rilt/rajal/pemakaian-bmhp` | ✅ Selesai | Halaman Inertia tersedia; fungsi pencatatan, riwayat, pencarian, dan pembatalan sudah dipindahkan. Uji runtime dan alur telaah Farmasi perlu diverifikasi. |
| Pemeriksaan Rajal | `/rilt/rajal/pemeriksaan` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pengaturan Rawat Jalan | `/rilt/unit` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Data Jadwal Dokter | `/rilt/rajal/pendaftaran/jadwaldokter` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Diagnosa | `/rilt/diagnosa` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Wilayah Indonesia | `/rilt/wilayah-indonesia` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pelayanan Gawat Darurat | `/rilt/igd/pendaftaran` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Keperawatan IGD | `/rilt/igd/keperawatan` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pemakaian BMHP IGD | `/rilt/igd/pemakaian-bmhp` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pemeriksaan IGD | `/rilt/igd/pemeriksaan` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pelayanan Rawat Inap | `/rilt/displayranap` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pendaftaran Ranap | `/rilt/ranap/pendaftaran` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Keperawatan Ranap | `/rilt/ranap/keperawatan` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pemakaian BMHP Ranap | `/rilt/ranap/pemakaian-bmhp` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pemeriksaan Ranap | `/rilt/ranap/pemeriksaan` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pengaturan Rawat Inap | `/rilt/kamar-bed` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pelayanan Penunjang | `/rilt/laboratorium` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Radiologi | `/rilt/radiologi` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Penunjang Lainnya | `/rilt/penunjang-lainnya` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Upload Berkas Pasien | `/rilt/upload-berkas` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Kemoterapi | `/rilt/kemoterapi` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Bank Darah | `/rilt/bank-darah` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Farmasi & Apotek | `/rilt/apotek/penjualan_obat` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Penerimaan Resep Obat | `/rilt/farmasi/penerimaan-resep` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Satuan & Kemasan | `/rilt/farmasi/satuan-kemasan` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Supplier Obat | `/rilt/farmasi/supplier-obat` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Data Obat & KFA | `/rilt/farmasi/obat` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Stok Masuk Obat | `/rilt/farmasi/stok-obat` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pemesanan Obat (PO) | `/rilt/farmasi/pemesanan-obat` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Stok Opname Obat | `/rilt/farmasi/stok-opname` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Mutasi Antar Depo | `/rilt/farmasi/mutasi-depo` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Laporan Pengeluaran Obat | `/rilt/farmasi/laporan-pengeluaran-obat` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Riwayat Pengeluaran Per Obat | `/rilt/farmasi/riwayat-pengeluaran-obat` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Laporan Obat Pasien | `/rilt/farmasi/laporan-obat-pasien` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Laporan Resep | `/rilt/farmasi/laporan-resep` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Rekam Medis & Casemix | `/rilt/rekam-medis/igd` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Rekam Medis Rawat Jalan | `/rilt/rekam-medis/rajal` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Rekam Medis Rawat Inap | `/rilt/rekam-medis/ranap` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Data Casemix | `/rilt/casemix` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pasien | `/rilt/label-pasien` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Data Pasien | `/rilt/pasien` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Data Kunjungan Pasien | `/rilt/kunjungan-pasien` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Keuangan | `/rilt/pelayanan-kasir` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Eksekutif Dashboard | `/rilt/keuangan/dashboard` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Transaksi Penjualan & Kasir | `/rilt/keuangan/transaksi-kasir` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Manajemen Keuangan | `/rilt/keuangan/manajemen` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pengelolaan Kepegawaian (Payroll) | `/rilt/keuangan/kepegawaian` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Laporan Keuangan Lengkap | `/rilt/keuangan/laporan` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Data Tarif Tindakan | `/rilt/tindakan` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Data Jaminan | `/rilt/jaminan` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Kepegawaian | `/rilt/pegawai` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Data Dokter | `/rilt/dokter` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Data Perawat | `/rilt/perawat` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Data Apoteker | `/rilt/apoteker` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Absensi | `/rilt/absensi-proses` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Lokasi Saya | `/rilt/lokasi-saya` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Lokasi Absensi | `/rilt/lokasi-absensi` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Jadwal Absensi | `/rilt/shift-absensi` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Absensi Pegawai | `/rilt/shift-pegawai` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Laporan Absensi | `/rilt/laporan-absensi` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Lembur | `/rilt/lembur-index` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Lembur Pegawai | `/rilt/lokasi-pegawai` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Cuti | `/rilt/lokasi-index` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Cuti Pegawai | `/rilt/lokasi-pegawai` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Aplicares BPJS | `/rilt/bpjs/aplicare/refkelas` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Ketersediaan Kamar | `/rilt/bpjs/aplicare/ketersediaankamar` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Antrian BPJS | `/rilt/bpjs/antrian/refpoliklinik` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Dokter | `/rilt/bpjs/antrian/refdokter` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Jadwal Dokter | `/rilt/bpjs/antrian/refjadwaldokter` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Poliklinik Fingerprint | `/rilt/bpjs/antrian/refpoliklinik-fingerprint` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Peserta Fingerprint | `/rilt/bpjs/antrian/refpeserta-fingerprint` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| List Taskid | `/rilt/bpjs/antrian/listtaskid` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Dasboard Tanggal | `/rilt/bpjs/antrian/dashboardtanggal` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Dashboard Bulan | `/rilt/bpjs/antrian/dashboardbulan` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Antrian Per Tanggal | `/rilt/bpjs/antrian/antreantanggal` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Antrian Per Kodebooking | `/rilt/bpjs/antrian/antreankodebooking/*` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Antrian Belum Dilayani | `/rilt/bpjs/antrian/antreanbelumlayani` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Antrian Per Dokter | `/rilt/bpjs/antrian/antreandokter` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pengaturan Antrian BPJS | `/rilt/bpjs/antrian/pengaturan` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| VClaim BPJS | `/rilt/lpk` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Monitoring Data Kunjungan | `/rilt/bpjs/vclaim/monitoring-data-kunjungan` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Monitoring Data Klaim | `/rilt/bpjs/vclaim/monitoring-data-klaim` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Monitoring Pelayanan Peserta | `/rilt/bpjs/vclaim/monitoring-pelayanan-peserta` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Monitoring Klaim Jasa Raharja | `/rilt/bpjs/vclaim/monitoring-klaim-jasa-raharja` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Peserta BPJS | `/rilt/bpjs/vclaim/peserta-bpjs` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| PRB | `/rilt/vclaim/prb` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Referensi | `/rilt/bpjs/vclaim/referensi` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Surat Kontrol | `/rilt/bpjs/vclaim/surat-kontrol` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Rujukan | `/rilt/bpjs/vclaim/rujukan` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| SEP | `/rilt/bpjs/vclaim/sep` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pengaturan Vclaim BPJS | `/rilt/bpjs/vclaim/pengaturan` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Satu Sehat | `/rilt/satusehat/master-resource` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Patient | `/rilt/satusehat/patient` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Practitioner | `/rilt/satusehat/practitioner` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Organization | `/rilt/satusehat/organization` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Location | `/rilt/satusehat/location` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Encounter | `/rilt/satusehat/encounter` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Condition | `/rilt/satusehat/condition` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pengaturan Satu Sehat | `/rilt/satusehat/pengaturan` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Kode Medis | `/rilt/kodemedis/referensi` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pengaturan Kode Medis | `/rilt/kodemedis/pengaturan` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Terminologi | `/rilt/terminologi` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| INACBG | `/rilt/inacbg/token` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| User | `/rilt/user` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pengaturan Aplikasi | `/rilt/pengaturan-aplikasi` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Log Viewer | `/rilt/log-viewer` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Log Aktifitas | `/rilt/log-aktifitas` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Monitoring Performa | `/rilt/monitoring-performa` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pengetesan Aplikasi | `/rilt/pengetesan-aplikasi` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Pengetesan Database | `/rilt/pengetesan-database` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |
| Profil | `/rilt/profil` | 🟨 Placeholder | Periksa route; saat ini menu belum memiliki halaman Inertia khusus. |

## Menu Livewire yang belum tercantum pada sidebar RILT

Periksa menu aktif di `config/adminlte.php` terhadap tabel di atas. Tambahkan item di sini jika menu Livewire aktif belum memiliki pasangan RILT.

- Belum diinventarisasi per item; lengkapi melalui perbandingan menu aktif AdminLTE dan sidebar RILT sebelum menyatakan cakupan seluruh menu sudah terpetakan.

## Riwayat pembaruan

| Tanggal | Perubahan | Verifikasi |
|---|---|---|
| 2026-12-19 | Inventaris awal sidebar RILT; tandai halaman dengan implementasi khusus. | Pemeriksaan statis route dan halaman Inertia. |
| 2026-12-19 | Implementasi Pemakaian BMHP Rajal pada RILT. | Pencatatan dan pembatalan mengikuti alur Livewire; uji runtime belum dijalankan. |


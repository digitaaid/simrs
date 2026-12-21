<?php

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\Auth\IdleTimeoutController;
use App\Http\Controllers\Auth\TwoFactorChallengeController;
use App\Http\Controllers\FarmasiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\KemoterapiController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\LaporanPengeluaranObatController;
use App\Http\Controllers\PcareController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PublicStorageController;
use App\Http\Controllers\RekamMedisController;
use App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController;
use App\Http\Controllers\Rilt\DiagnosaRiltController;
use App\Http\Controllers\Rilt\KeperawatanRajalController as RiltKeperawatanRajalController;
use App\Http\Controllers\Rilt\MonitoringRajalRiltController;
use App\Http\Controllers\Rilt\PemakaianBmhpRajalController;
use App\Http\Controllers\Rilt\PendaftaranRajalController as RiltPendaftaranRajalController;
use App\Http\Controllers\Rilt\PendaftaranRajalProsesController as RiltPendaftaranRajalProsesController;
use App\Http\Controllers\Rilt\PendaftaranRanapController;
use App\Http\Controllers\Rilt\RajalMasterController;
use App\Http\Controllers\Rilt\RanapWorkflowController;
use App\Http\Controllers\RiltCheckController;
use App\Http\Controllers\SepController;
use App\Http\Controllers\SuratKontrolController;
use App\Http\Controllers\UiModeController;
use App\Livewire\Absensi\AbsensiProses;
use App\Livewire\Absensi\LaporanAbsensi;
use App\Livewire\Absensi\LokasiAbsensi;
use App\Livewire\Absensi\LokasiSaya;
use App\Livewire\Absensi\ShiftAbsensi;
use App\Livewire\Absensi\ShiftPegawai;
use App\Livewire\Absensi\ShiftPegawaiEdit;
use App\Livewire\Admin\BackupManagerIndex;
use App\Livewire\Admin\HealthCheckIndex;
use App\Livewire\Admin\LaravelSettingsIndex;
use App\Livewire\Admin\MonitoringPerforma;
use App\Livewire\Admin\PengetesanAplikasi;
use App\Livewire\Admin\PengetesanDatabase;
use App\Livewire\Admin\WilayahIndonesia;
use App\Livewire\Antrian\AnjunganAntrian;
use App\Livewire\Antrian\AnjunganAntrianBpjs;
use App\Livewire\Antrian\AnjunganAntrianCreate;
use App\Livewire\Antrian\AnjunganAntrianMandiri;
use App\Livewire\Antrian\AnjunganAntrianUmum;
use App\Livewire\Antrian\DaftarAntrian;
use App\Livewire\Aplikasi\PengaturanAplikasiIndex;
use App\Livewire\Apotek\PenjualanObat;
use App\Livewire\Apoteker\ApotekerIndex;
use App\Livewire\Bpjs\Antrian\AntreanBelumLayani;
use App\Livewire\Bpjs\Antrian\AntreanDokter;
use App\Livewire\Bpjs\Antrian\AntreanKodebooking;
use App\Livewire\Bpjs\Antrian\AntreanTanggal;
use App\Livewire\Bpjs\Antrian\DashboardBulan;
use App\Livewire\Bpjs\Antrian\DashboardTanggal;
use App\Livewire\Bpjs\Antrian\ListTaskid;
use App\Livewire\Bpjs\Antrian\PengaturanAntrianIndex;
use App\Livewire\Bpjs\Antrian\RefDokter;
use App\Livewire\Bpjs\Antrian\RefJadwalDokter;
use App\Livewire\Bpjs\Antrian\RefPesertaFingerprint;
use App\Livewire\Bpjs\Antrian\RefPoliklinik;
use App\Livewire\Bpjs\Antrian\RefPoliklinikFingerprint;
use App\Livewire\Bpjs\Aplicares\KetersediaanKamarIndex;
use App\Livewire\Bpjs\Aplicares\ReferensiKamarIndex;
use App\Livewire\Bpjs\Vclaim\LembarPengajuanKlaim;
use App\Livewire\Bpjs\Vclaim\MonitoringDataKlaim;
use App\Livewire\Bpjs\Vclaim\MonitoringDataKunjungan;
use App\Livewire\Bpjs\Vclaim\MonitoringKlaimJasaRaharja;
use App\Livewire\Bpjs\Vclaim\MonitoringPelayananPeserta;
use App\Livewire\Bpjs\Vclaim\PengaturanVclaimIndex;
use App\Livewire\Bpjs\Vclaim\Peserta;
use App\Livewire\Bpjs\Vclaim\PrbIndex;
use App\Livewire\Bpjs\Vclaim\Referensi;
use App\Livewire\Bpjs\Vclaim\Rujukan;
use App\Livewire\Bpjs\Vclaim\Sep;
use App\Livewire\Bpjs\Vclaim\SuratKontrol;
use App\Livewire\Dokter\DokterIndex;
use App\Livewire\Farmasi\LaporanObatPasienIndex;
use App\Livewire\Farmasi\LaporanPengeluaranObatIndex;
use App\Livewire\Farmasi\LaporanResepIndex;
use App\Livewire\Farmasi\MutasiObatIndex;
use App\Livewire\Farmasi\ObatIndex;
use App\Livewire\Farmasi\PemesananObatIndex;
use App\Livewire\Farmasi\RiwayatPengeluaranObatIndex;
use App\Livewire\Farmasi\SatuanKemasanIndex;
use App\Livewire\Farmasi\StokObatIndex;
use App\Livewire\Farmasi\StokOpnameIndex;
use App\Livewire\Farmasi\SupplierObatIndex;
use App\Livewire\Igd\KasirIgd;
use App\Livewire\Igd\KasirIgdProses;
use App\Livewire\Igd\KeperawatanIgd;
use App\Livewire\Igd\KeperawatanIgdProses;
use App\Livewire\Igd\PemeriksaanIgd;
use App\Livewire\Igd\PemeriksaanIgdProses;
use App\Livewire\Igd\PendaftaranIgd;
use App\Livewire\Igd\PendaftaranIgdProses;
use App\Livewire\Jadwaldokter\JadwalDokterIndex;
use App\Livewire\Jaminan\JaminanIndex;
use App\Livewire\Kamarbed\KamarBedIndex;
use App\Livewire\Kasir\PelayananKasir;
use App\Livewire\Kemoterapi\KemoterapiIndex;
use App\Livewire\Keuangan\EksekutifDashboard;
use App\Livewire\Keuangan\LaporanKeuanganIndex;
use App\Livewire\Keuangan\ManajemenKeuanganIndex;
use App\Livewire\Keuangan\PayrollKepegawaianIndex;
use App\Livewire\Keuangan\TransaksiKasirIndex;
use App\Livewire\Kodemedis\PengaturanKodemedisIndex;
use App\Livewire\Kodemedis\ReferensiKodemedisIndex;
use App\Livewire\Kunjungan\KunjunganForm;
use App\Livewire\Kunjungan\KunjunganIndex;
use App\Livewire\Laboratorium\HasilLaboratoriumIndex;
use App\Livewire\Pasien\PasienForm;
use App\Livewire\Pasien\PasienIndex;
use App\Livewire\Pasien\PasienLabel;
use App\Livewire\Pegawai\PegawaiForm;
use App\Livewire\Pegawai\PegawaiIndex;
use App\Livewire\Pendaftaran\DashboardPendaftaran;
use App\Livewire\Pendaftaran\MonitoringRajal;
use App\Livewire\Penunjang\FileUploadPasienIndex;
use App\Livewire\Penunjang\HasilPenunjangIndex;
use App\Livewire\Perawat\PemakaianBmhpIndex;
use App\Livewire\Perawat\PerawatIndex;
use App\Livewire\Perawat\TindakanIndex;
use App\Livewire\Radiologi\HasilRadiologiIndex;
use App\Livewire\Rajal\CasemixRajal;
use App\Livewire\Rajal\FarmasiRajal;
use App\Livewire\Rajal\KasirRajal;
use App\Livewire\Rajal\KeperawatanRajal;
use App\Livewire\Rajal\KeperawatanRajalProses;
use App\Livewire\Rajal\PemeriksaanRajal;
use App\Livewire\Rajal\PemeriksaanRajalProses;
use App\Livewire\Rajal\PendaftaranRajal;
use App\Livewire\Rajal\PendaftaranRajalProses;
use App\Livewire\Ranap\DisplayRanap;
use App\Livewire\Ranap\KeperawatanRanap;
use App\Livewire\Ranap\KeperawatanRanapProses;
use App\Livewire\Ranap\PemeriksaanRanap;
use App\Livewire\Ranap\PemeriksaanRanapProses;
use App\Livewire\Ranap\PendaftaranRanap;
use App\Livewire\Ranap\PendaftaranRanapProses;
use App\Livewire\Rekammedis\RekamMedisIgd;
use App\Livewire\Rekammedis\RekamMedisIgdDetail;
use App\Livewire\Rekammedis\RekamMedisRajal;
use App\Livewire\Rekammedis\RekamMedisRajalEdit;
use App\Livewire\Rekammedis\RekamMedisRanap;
use App\Livewire\Rekammedis\RekamMedisRanapEdit;
use App\Livewire\Satusehat\CondititionIndex;
use App\Livewire\Satusehat\EncounterEdit;
use App\Livewire\Satusehat\EncounterIndex;
use App\Livewire\Satusehat\LocationIndex;
use App\Livewire\Satusehat\MasterResourceIndex;
use App\Livewire\Satusehat\OrganizationIndex;
use App\Livewire\Satusehat\PatientIndex;
use App\Livewire\Satusehat\PengaturanSatusehatIndex;
use App\Livewire\Satusehat\PractitionerIndex;
use App\Livewire\Satusehat\TokenIndex;
use App\Livewire\Terminologi\TerminologiIndex;
use App\Livewire\Unit\UnitIndex;
use App\Livewire\User\HomeIndex;
use App\Livewire\User\LogAktifitas;
use App\Livewire\User\ProfilIndex;
use App\Livewire\User\UserIndex;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Spatie\Honeypot\ProtectAgainstSpam;
use Spatie\Permission\Middleware\PermissionMiddleware;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/refresh-captcha', function () {
    return response()
        ->json(['captcha' => (string) captcha_img()])
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
});
Route::middleware(ProtectAgainstSpam::class)->group(function () {
    Auth::routes(['verify' => true]);
});
Route::get('/', [HomeController::class, 'landingpage'])->name('landingpage');
// display antrian
Route::get('anjunganantrian', AnjunganAntrian::class)->name('anjunganantrian.index');
Route::get('displayantrian', [AntrianController::class, 'displayAntrian'])->name('displayantrian');
Route::get('updatenomorantrean', [AntrianController::class, 'updatenomorantrean'])->name('updatenomorantrean');
Route::get('displaynomor', [AntrianController::class, 'displaynomor'])->name('displaynomor');
Route::get('getdisplayantrian', [AntrianController::class, 'getdisplayantrian'])->name('getdisplayantrian');
Route::get('displayantrianfarmasi', [AntrianController::class, 'displayantrianfarmasi'])->name('displayantrianfarmasi');
Route::get('displaynomorfarmasi', [AntrianController::class, 'displaynomorfarmasi'])->name('displaynomorfarmasi');
Route::get('displayranap', DisplayRanap::class)->name('displayranap');
// daftar online
Route::get('daftarantrian', DaftarAntrian::class)->name('daftarantrian');
Route::get('antrianonline/{kodebooking}', [PendaftaranController::class, 'antrianonline'])->name('antrianonline');
// 2FA Challenge & Idle Lock Screen
Route::middleware(['auth'])->group(function () {
    Route::get('two-factor-challenge', [TwoFactorChallengeController::class, 'show'])->name('two-factor.challenge');
    Route::post('two-factor-challenge', [TwoFactorChallengeController::class, 'verify'])->name('two-factor.verify');

    Route::get('idle/lock-screen', [IdleTimeoutController::class, 'showLockScreen'])->name('idle.lock-screen');
    Route::post('idle/heartbeat', [IdleTimeoutController::class, 'heartbeat'])->name('idle.heartbeat');
    Route::post('idle/lock', [IdleTimeoutController::class, 'lock'])->name('idle.lock');
    Route::post('idle/unlock', [IdleTimeoutController::class, 'unlock'])->name('idle.unlock');
});

// login
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('home', HomeIndex::class)->name('home');
    Route::get('profil', ProfilIndex::class)->name('profil');
    Route::get('dashboard', DashboardPendaftaran::class)->name('dashboard');
    // admin
    Route::middleware(['can:admin', 'ip.allowlist:admin'])->group(function () {
        Route::get('log-aktifitas', LogAktifitas::class)->name('log-aktifitas');
        Route::get('monitoring-performa', MonitoringPerforma::class)->name('monitoring-performa');
        Route::get('health-check', HealthCheckIndex::class)->name('health-check');
        Route::get('backup-sistem', BackupManagerIndex::class)->name('backup-sistem');
        Route::get('pengaturan-spatie', LaravelSettingsIndex::class)->name('pengaturan.spatie.index');
        Route::get('pengetesan-aplikasi', PengetesanAplikasi::class)->name('pengetesan-aplikasi');
        Route::get('pengetesan-database', PengetesanDatabase::class)->name('pengetesan-database');
        Route::get('user', UserIndex::class)->name('user.index');
        Route::get('pengaturan-aplikasi', PengaturanAplikasiIndex::class)->name('pengaturan.aplikasi.index');
    });

    Route::middleware(['can:data-pegawai'])->get('pegawai', PegawaiIndex::class)->name('pegawai.index');
    Route::middleware(['can:data-pegawai'])->get('pegawai/create', PegawaiForm::class)->name('pegawai.create');
    Route::middleware(['can:data-pegawai'])->get('pegawai/edit/{id}', PegawaiForm::class)->name('pegawai.edit');

    Route::middleware(['can:data-absensi'])->get('absensi-proses', AbsensiProses::class)->name('absensi.proses');
    Route::middleware(['can:data-absensi'])->put('absensi-masuk/{id}', [AbsensiProses::class, 'masuk'])->name('absensi.masuk');
    Route::middleware(['can:data-absensi'])->put('absensi-pulang/{id}', [AbsensiProses::class, 'pulang'])->name('absensi.pulang');
    Route::middleware(['can:data-absensi'])->get('laporan-absensi', LaporanAbsensi::class)->name('laporan.absensi');
    Route::middleware(['can:data-absensi'])->get('print-laporan-absensi', [LaporanAbsensi::class, 'print'])->name('print.laporan.absensi');
    Route::middleware(['can:data-absensi'])->get('lokasi-saya', LokasiSaya::class)->name('lokasi.saya');
    Route::middleware(['can:data-absensi'])->get('lokasi-absensi', LokasiAbsensi::class)->name('lokasi.absensi');
    Route::middleware(['can:data-absensi'])->get('shift-absensi', ShiftAbsensi::class)->name('shift.absensi');
    Route::middleware(['can:data-absensi'])->get('shift-pegawai', ShiftPegawai::class)->name('shift.pegawai');
    Route::middleware(['can:data-absensi'])->get('shift-pegawai-edit', ShiftPegawaiEdit::class)->name('shift.pegawai.edit');

    Route::middleware(['can:data-pasien'])->get('pasien', PasienIndex::class)->name('pasien.index');
    Route::middleware(['can:data-pasien'])->get('label-pasien', PasienLabel::class)->name('pasien.label');
    Route::middleware(['can:data-pasien'])->get('pasien/print_label_pasien', [PasienLabel::class, 'print_label'])->name('print.label.pasien');
    Route::middleware(['can:data-pasien'])->get('pasien/create', PasienForm::class)->name('pasien.create');
    Route::middleware(['can:data-pasien'])->get('pasien/edit/{norm}', PasienForm::class)->name('pasien.edit');
    Route::middleware(['can:data-pasien'])->get('kunjungan-pasien', KunjunganIndex::class)->name('kunjungan-pasien.index');
    Route::middleware(['can:data-pasien'])->get('kunjungan-pasien/create', KunjunganForm::class)->name('kunjungan-pasien.create');
    Route::middleware(['can:data-pasien'])->get('kunjungan-pasien/edit/{id}', KunjunganForm::class)->name('kunjungan-pasien.edit');
    Route::middleware(['can:laboratorium'])->get('laboratorium', HasilLaboratoriumIndex::class)->name('laboratorium.index');
    Route::middleware(['can:radiologi'])->get('radiologi', HasilRadiologiIndex::class)->name('radiologi.index');
    Route::get('penunjang-lainnya', HasilPenunjangIndex::class)->name('penunjang-lainnya.index');
    Route::get('upload-berkas', FileUploadPasienIndex::class)->name('upload-berkas.index');

    Route::middleware(['can:data-unit'])->get('unit', UnitIndex::class)->name('unit.index');
    Route::middleware(['can:data-dokter'])->get('dokter', DokterIndex::class)->name('dokter.index');
    Route::middleware(['can:data-perawat'])->get('perawat', PerawatIndex::class)->name('perawat.index');
    Route::middleware(['can:data-apoteker'])->get('apoteker', ApotekerIndex::class)->name('apoteker.index');
    Route::middleware(['can:data-tindakan'])->get('tindakan', TindakanIndex::class)->name('tindakan.index');
    Route::middleware(['can:data-jaminan'])->get('jaminan', JaminanIndex::class)->name('jaminan.index');
    Route::middleware(['can:rajal-pendaftaran'])->get('/rilt/monitoring-rajal', [MonitoringRajalRiltController::class, 'index'])->name('rilt.monitoring-rajal.index');

    Route::middleware(['can:data-diagnosa'])
        ->prefix('/rilt/diagnosa')
        ->name('rilt.diagnosa.')
        ->group(function () {
            Route::get('/', [DiagnosaRiltController::class, 'index'])->name('index');
            Route::post('/', [DiagnosaRiltController::class, 'store'])->name('store');
            Route::delete('/{diagnosa}', [DiagnosaRiltController::class, 'destroy'])->name('destroy');
        });

    Route::middleware(['can:data-wilayah-indonesia'])->get('wilayah-indonesia', WilayahIndonesia::class)->name('wilayah.indonesia');

    Route::middleware(['can:rajal-pendaftaran'])->group(function () {
        Route::get('anjunganantrian/mandiri', AnjunganAntrianMandiri::class)->name('anjunganantrian.mandiri');
        Route::get('anjunganantrian/umum', AnjunganAntrianUmum::class)->name('anjunganantrian.umum');
        Route::get('anjunganantrian/bpjs', AnjunganAntrianBpjs::class)->name('anjunganantrian.bpjs');
        Route::get('anjunganantrian/create', AnjunganAntrianCreate::class)->name('anjunganantrian.create');
        Route::get('anjunganantrian/checkin/', AnjunganAntrian::class)->name('anjunganantrian.checkin');
        Route::get('anjunganantrian/print/{kodebooking}', [PendaftaranController::class, 'printkarcis'])->name('anjunganantrian.print');
        Route::get('anjunganantrian/test/', [AnjunganAntrian::class, 'test'])->name('anjunganantrian.test');
    });

    Route::middleware(['can:rajal-pendaftaran'])->get('rajal/pendaftaran', PendaftaranRajal::class)->name('pendaftaran.rajal.index');
    Route::middleware(['can:rajal-pendaftaran'])->get('rajal/pendaftaran/proses/{kodebooking}', PendaftaranRajalProses::class)->name('pendaftaran.rajal.proses');
    Route::middleware(['can:rajal-keperawatan'])->get('rajal/keperawatan', KeperawatanRajal::class)->name('keperawatan.rajal.index');
    Route::middleware(['can:rajal-keperawatan'])->get('rajal/keperawatan/proses/{kodebooking}', KeperawatanRajalProses::class)->name('keperawatan.rajal.proses');
    Route::middleware(['can:rajal-keperawatan'])->get('rajal/pemakaian-bmhp', PemakaianBmhpIndex::class)->name('rajal.pemakaian-bmhp');
    Route::middleware(['can:rajal-pemeriksaan'])->get('rajal/pemeriksaan', PemeriksaanRajal::class)->name('pemeriksaan.rajal.index');
    Route::middleware(['can:rajal-pemeriksaan'])->get('rajal/pemeriksaan/proses/{kodebooking}', PemeriksaanRajalProses::class)->name('pemeriksaan.rajal.proses');
    Route::middleware(['can:rajal-farmasi'])->get('rajal/farmasi', FarmasiRajal::class)->name('farmasi.rajal.index');
    Route::middleware(['can:rajal-farmasi'])->get('rajal/farmasi/penjualanobat', PenjualanObat::class)->name('apotek.resepobat.rajal');
    Route::middleware(['can:rajal-kasir'])->get('rajal/kasir', KasirRajal::class)->name('kasir.rajal.index');
    Route::middleware(['can:rajal-kasir'])->get('rajal/kasir/proses/{kodebooking}', KasirIgdProses::class)->name('kasir.rajal.proses');

    Route::middleware(['can:rajal-casemix'])->get('rajal/casemix', CasemixRajal::class)->name('casemix.rajal');

    Route::middleware(['can:rajal-pendaftaran'])->get('rajal/monitoring', MonitoringRajal::class)->name('monitoring.rajal');
    Route::middleware(['can:data-jadwaldokter'])->get('rajal/pendaftaran/jadwaldokter', JadwalDokterIndex::class)->name('pendaftaran.rajal.jadwaldokter');

    Route::middleware(['can:igd-pendaftaran'])->get('igd/pendaftaran', PendaftaranIgd::class)->name('pendaftaran.igd');
    Route::middleware(['can:igd-pendaftaran'])->get('igd/pendaftaran/proses/{kodebooking}', PendaftaranIgdProses::class)->name('pendaftaran.igd.proses');
    Route::middleware(['can:igd-keperawatan'])->get('igd/keperawatan', KeperawatanIgd::class)->name('keperawatan.igd');
    Route::middleware(['can:igd-keperawatan'])->get('igd/keperawatan/proses/{kodebooking}', KeperawatanIgdProses::class)->name('keperawatan.igd.proses');
    Route::middleware(['can:igd-keperawatan'])->get('igd/pemakaian-bmhp', PemakaianBmhpIndex::class)->name('igd.pemakaian-bmhp');
    Route::middleware(['can:igd-pemeriksaan'])->get('igd/pemeriksaan', PemeriksaanIgd::class)->name('pemeriksaan.igd');
    Route::middleware(['can:igd-pemeriksaan'])->get('igd/pemeriksaan/proses/{kodebooking}', PemeriksaanIgdProses::class)->name('pemeriksaan.igd.proses');
    Route::middleware(['can:igd-farmasi'])->get('igd/farmasi', FarmasiRajal::class)->name('farmasi.igd');
    Route::middleware(['can:igd-kasir'])->get('igd/kasir', KasirIgd::class)->name('kasir.igd');
    Route::middleware(['can:igd-kasir'])->get('igd/kasir/proses/{kodebooking}', KasirIgdProses::class)->name('kasir.igd.proses');

    Route::middleware(['can:ranap-pendaftaran'])->get('ranap/pendaftaran', PendaftaranRanap::class)->name('pendaftaran.ranap');
    Route::middleware(['can:ranap-pendaftaran'])->get('ranap/pendaftaran/proses/{kodebooking}', PendaftaranRanapProses::class)->name('pendaftaran.ranap.proses');
    Route::middleware(['can:ranap-keperawatan'])->get('ranap/keperawatan', KeperawatanRanap::class)->name('keperawatan.ranap');
    Route::middleware(['can:ranap-keperawatan'])->get('ranap/keperawatan/proses/{kodebooking}', KeperawatanRanapProses::class)->name('keperawatan.ranap.proses');
    Route::middleware(['can:ranap-keperawatan'])->get('ranap/pemakaian-bmhp', PemakaianBmhpIndex::class)->name('ranap.pemakaian-bmhp');
    Route::middleware(['can:ranap-pemeriksaan'])->get('ranap/pemeriksaan', PemeriksaanRanap::class)->name('pemeriksaan.ranap');
    Route::middleware(['can:ranap-pemeriksaan'])->get('ranap/pemeriksaan/proses/{kodebooking}', PemeriksaanRanapProses::class)->name('pemeriksaan.ranap.proses');
    Route::middleware(['can:ranap-farmasi'])->get('ranap/farmasi', FarmasiRajal::class)->name('farmasi.ranap');
    Route::middleware(['can:ranap-farmasi'])->get('ranap/farmasi/proses/{kodebooking}', FarmasiRajal::class)->name('farmasi.ranap.proses');
    Route::middleware(['can:ranap-kasir'])->get('ranap/kasir', KasirIgd::class)->name('kasir.ranap');
    Route::middleware(['can:ranap-kasir'])->get('ranap/kasir/proses/{kodebooking}', KasirIgdProses::class)->name('kasir.ranap.proses');

    Route::middleware([PermissionMiddleware::class.':farmasi|apotek|rajal-farmasi|igd-farmasi|ranap-farmasi'])->get('farmasi/penerimaan-resep', FarmasiRajal::class)->name('farmasi.penerimaan-resep');
    Route::middleware([PermissionMiddleware::class.':farmasi|apotek'])->group(function () {
        Route::get('apotek/penjualan_obat', PenjualanObat::class)->name('apotek.penjualan.obat');
        Route::get('apotek/resep_obat_igd', FarmasiRajal::class)->name('apotek.resepobat.igd');
        Route::get('apotek/resep_obat_ranap', FarmasiRajal::class)->name('apotek.resepobat.ranap');
        Route::get('farmasi/supplier-obat', SupplierObatIndex::class)->name('supplier.obat');
        Route::get('farmasi/satuan-kemasan', SatuanKemasanIndex::class)->name('satuan.kemasan');
        Route::get('farmasi/pemesanan-obat', PemesananObatIndex::class)->name('pemesanan.obat');
        Route::get('farmasi/obat', ObatIndex::class)->name('obat.index');
        Route::get('farmasi/stok-obat', StokObatIndex::class)->name('farmasi.stok-obat');
        Route::get('stokobat', StokObatIndex::class)->name('stokobat.index');
        Route::get('farmasi/stok-opname', StokOpnameIndex::class)->name('stok.opname');
        Route::get('stok-opname', StokOpnameIndex::class)->name('stok.opname.alias');
        Route::get('farmasi/mutasi-depo', MutasiObatIndex::class)->name('mutasi.obat.index');
        Route::get('farmasi/laporan-pengeluaran-obat', LaporanPengeluaranObatIndex::class)->name('laporan.pengeluaran.obat');
        Route::get('farmasi/laporan-pengeluaran-obat/pdf', [LaporanPengeluaranObatController::class, 'print'])->name('print.laporan.pengeluaran.obat');
        Route::get('farmasi/riwayat-pengeluaran-obat', RiwayatPengeluaranObatIndex::class)->name('riwayat.pengeluaran.obat');
        Route::get('farmasi/riwayat-pengeluaran-obat/pdf', [LaporanPengeluaranObatController::class, 'printRiwayat'])->name('print.riwayat.pengeluaran.obat');
        Route::get('farmasi/laporan-obat-pasien', LaporanObatPasienIndex::class)->name('laporan.obat.pasien');
        Route::get('farmasi/laporan-resep', LaporanResepIndex::class)->name('laporan.resep');
    });
    Route::middleware(['can:kemoterapi'])->group(function () {
        Route::get('kemoterapi', KemoterapiIndex::class)->name('kemoterapi.index');
    });
    Route::get('kemoterapi/print/{kode}', [KemoterapiController::class, 'print'])->name('print.kemoterapi');

    // Pelayanan Kasir Terpadu (Rajal, Ranap & IGD) + Shift & Laporan Kasir
    Route::middleware([PermissionMiddleware::class.':kasir|rajal-kasir|ranap-kasir|igd-kasir|keuangan'])->group(function () {
        Route::get('pelayanan-kasir', PelayananKasir::class)->name('pelayanan-kasir.index');
        Route::get('pelayanan-kasir/proses/{kodebooking}', KasirIgdProses::class)->name('kasir.proses');
        Route::get('pelayanan-kasir/laporan/print/{id}', [KasirController::class, 'printLaporanKasir'])->name('kasir.laporan.print');
    });

    // Modul Keuangan (Standar SATUSEHAT SIMRS)
    Route::middleware(['can:keuangan'])->prefix('keuangan')->name('keuangan.')->group(function () {
        Route::get('dashboard', EksekutifDashboard::class)->name('dashboard');
        Route::get('transaksi-kasir', TransaksiKasirIndex::class)->name('transaksi.kasir');
        Route::get('manajemen', ManajemenKeuanganIndex::class)->name('manajemen');
        Route::get('kepegawaian', PayrollKepegawaianIndex::class)->name('kepegawaian');
        Route::get('laporan', LaporanKeuanganIndex::class)->name('laporan');
        Route::get('print/kwitansi/{id}', [KeuanganController::class, 'printKwitansi'])->name('print.kwitansi');
        Route::get('print/slip-gaji/{id}', [KeuanganController::class, 'printSlipGaji'])->name('print.slip');
        Route::get('print/laporan', [KeuanganController::class, 'printLaporan'])->name('print.laporan');
        Route::get('export/csv', [KeuanganController::class, 'exportCsv'])->name('export.csv');
    });
    // rekam medis
    Route::middleware(['can:rekam-medis'])->group(function () {
        Route::get('rekam-medis/igd', RekamMedisIgd::class)->name('rekammedis.igd');
        Route::get('rekam-medis/igd/{kodebooking}', RekamMedisIgdDetail::class)->name('rekammedis.igd.detail');
        Route::get('rekam-medis/rajal', RekamMedisRajal::class)->name('rekammedis.rajal');
        Route::get('rekam-medis/rajal/edit/{kodebooking}', RekamMedisRajalEdit::class)->name('rekammedis.rajal.edit');
        Route::get('rekam-medis/ranap', RekamMedisRanap::class)->name('rekammedis.ranap');
        Route::get('rekam-medis/ranap/edit/{kodebooking}', RekamMedisRanapEdit::class)->name('rekammedis.ranap.edit');
    });
    Route::get('kamar-bed', KamarBedIndex::class)->name('kamar.bed.index');

    Route::middleware(['can:satusehat'])->group(function () {
        Route::get('satusehat/pengaturan', PengaturanSatusehatIndex::class)->name('pengaturan.satusehat.index');
        Route::get('satusehat/token', TokenIndex::class)->name('satusehat.token');
        Route::get('satusehat/master-resource', MasterResourceIndex::class)->name('satusehat.master');
        Route::get('satusehat/patient', PatientIndex::class)->name('satusehat.patient');
        Route::get('satusehat/practitioner', PractitionerIndex::class)->name('satusehat.practitioner');
        Route::get('satusehat/organization', OrganizationIndex::class)->name('satusehat.organization');
        Route::get('satusehat/location', LocationIndex::class)->name('satusehat.location');
        Route::get('satusehat/encounter', EncounterIndex::class)->name('satusehat.encounter');
        Route::get('satusehat/encounter/{idencounter}', EncounterEdit::class)->name('satusehat.encounter.edit');
        Route::get('satusehat/condition', CondititionIndex::class)->name('satusehat.condition');
    });
    Route::middleware(['can:bpjs-antrian'])->group(function () {
        Route::get('bpjs/aplicare/refkelas', ReferensiKamarIndex::class)->name('aplicare.refkelas');
        Route::get('bpjs/aplicare/ketersediaankamar', KetersediaanKamarIndex::class)->name('aplicare.ketersediaankamar');
    });
    Route::middleware(['can:bpjs-antrian'])->group(function () {
        Route::get('bpjs/antrian/pengaturan', PengaturanAntrianIndex::class)->name('pengaturan.antrian.index');
        Route::get('bpjs/antrian/refpoliklinik', RefPoliklinik::class)->name('antrian.refpoliklinik');
        Route::get('bpjs/antrian/refdokter', RefDokter::class)->name('antrian.refdokter');
        Route::get('bpjs/antrian/refjadwaldokter', RefJadwalDokter::class)->name('antrian.refjadwaldokter');
        Route::get('bpjs/antrian/refpoliklinik-fingerprint', RefPoliklinikFingerprint::class)->name('antrian.refpoliklinik.fingerprint');
        Route::get('bpjs/antrian/refpeserta-fingerprint', RefPesertaFingerprint::class)->name('antrian.refpeserta.fingerprint');
        Route::get('bpjs/antrian/listtaskid', ListTaskid::class)->name('antrian.listtaskid');
        Route::get('bpjs/antrian/dashboardtanggal', DashboardTanggal::class)->name('antrian.dashboardtanggal');
        Route::get('bpjs/antrian/dashboardbulan', DashboardBulan::class)->name('antrian.dashboardbulan');
        Route::get('bpjs/antrian/antreantanggal', AntreanTanggal::class)->name('antrian.antreantanggal');
        Route::get('bpjs/antrian/antreankodebooking/{kodebooking}', AntreanKodebooking::class)->name('antrian.antreankodebooking');
        Route::get('bpjs/antrian/antreanbelumlayani', AntreanBelumLayani::class)->name('antrian.antreanbelumlayani');
        Route::get('bpjs/antrian/antreandokter', AntreanDokter::class)->name('antrian.antreandokter');
    });
    Route::middleware(['can:bpjs-vclaim'])->group(function () {
        Route::get('lpk', LembarPengajuanKlaim::class)->name('vclaim.lpk');
        Route::get('vclaim/prb', PrbIndex::class)->name('vclaim.prb');
        Route::get('bpjs/vclaim/pengaturan', PengaturanVclaimIndex::class)->name('pengaturan.vclaim.index');
        Route::get('bpjs/vclaim/monitoring-data-kunjungan', MonitoringDataKunjungan::class)->name('vclaim.monitoring.datakunjungan');
        Route::get('bpjs/vclaim/monitoring-data-klaim', MonitoringDataKlaim::class)->name('vclaim.monitoring.dataklaim');
        Route::get('bpjs/vclaim/monitoring-pelayanan-peserta', MonitoringPelayananPeserta::class)->name('vclaim.monitoring.pelayananpeserta');
        Route::get('bpjs/vclaim/monitoring-klaim-jasa-raharja', MonitoringKlaimJasaRaharja::class)->name('vclaim.monitoring.klaimjasaraharja');
        Route::get('bpjs/vclaim/peserta-bpjs', Peserta::class)->name('vclaim.peserta.bpjs');
        Route::get('bpjs/vclaim/referensi', Referensi::class)->name('vclaim.referensi');
        Route::get('bpjs/vclaim/surat-kontrol', SuratKontrol::class)->name('vclaim.suratkontrol');
        Route::get('bpjs/vclaim/suratkontrol_print', [SuratKontrolController::class, 'suratkontrol_print'])->name('vclaim.suratkontrol_print');
        Route::get('bpjs/vclaim/spri_print', [SuratKontrolController::class, 'spri_print'])->name('vclaim.spri_print');
        Route::get('bpjs/vclaim/rujukan', Rujukan::class)->name('vclaim.rujukan');
        Route::get('bpjs/vclaim/sep', Sep::class)->name('vclaim.sep');
        Route::get('bpjs/vclaim/sep_print', [SepController::class, 'sep_print'])->name('vclaim.sep_print');
    });
    // Route::middleware(['can:pcare'])->group(function () {
    Route::get('bpjs/vclaim/refspesialis', [PcareController::class, 'refspesialis'])->name('pcare.refspesialis');
    // });
    Route::middleware(['can:inacbg'])->group(function () {
        Route::get('kodemedis/referensi', ReferensiKodemedisIndex::class)->name('kodemedis.referensi.index');
        Route::get('kodemedis/pengaturan', PengaturanKodemedisIndex::class)->name('pengaturan.kodemedis.index');
    });
    Route::middleware([PermissionMiddleware::class.':inacbg|satusehat|rekam-medis'])->group(function () {
        Route::redirect('terminologi', '/terminologi/snomed')->name('terminologi.index');
        Route::get('terminologi/snomed', TerminologiIndex::class)->defaults('type', 'snomed')->name('terminologi.snomed');
        Route::get('terminologi/kfa', TerminologiIndex::class)->defaults('type', 'kfa')->name('terminologi.kfa');
        Route::get('terminologi/loinc', TerminologiIndex::class)->defaults('type', 'loinc')->name('terminologi.loinc');
        Route::get('terminologi/kptl', TerminologiIndex::class)->defaults('type', 'kptl')->name('terminologi.kptl');
        Route::get('terminologi/icd-10', TerminologiIndex::class)->defaults('type', 'icd10')->name('terminologi.icd10');
        Route::get('terminologi/icd-9', TerminologiIndex::class)->defaults('type', 'icd9')->name('terminologi.icd9');
    });
});
// print
Route::get('farmasi/print_resep/{kodebooking}', [FarmasiController::class, 'print_resep'])->name('print.resep');
Route::get('farmasi/print_resepfarmasi/{kodebooking}', [FarmasiController::class, 'print_resepfarmasi'])->name('print.resepfarmasi');
Route::get('farmasi/print_copy_resep/{kodebooking}', [FarmasiController::class, 'print_copy_resep'])->name('print.copy_resep');
Route::get('apoteker/print_penjualan_obat/{kode}', [FarmasiController::class, 'print_penjualan_obat'])->name('print.penjualanobat');
Route::get('apoteker/print_nota_penjualanobat/{kode}', [KasirController::class, 'print_nota_penjualanobat'])->name('print.notapenjualanobat');
Route::get('farmasi/print_etiket', [FarmasiController::class, 'print_etiket'])->name('print.etiket');
Route::get('farmasi/print_gelang', [FarmasiController::class, 'print_gelang'])->name('print.gelang');
Route::get('resumerajal/{kodebooking}', [RekamMedisController::class, 'resumerajal'])->name('resume.rajal');
Route::get('resumerajalf/{kodebooking}', [RekamMedisController::class, 'resumerajalf'])->name('resume.rajalf');
Route::get('print_cpptranap', [RekamMedisController::class, 'print_cpptranap'])->name('print.cpptranap');
Route::get('print_handoverranap', [RekamMedisController::class, 'print_handover_ranap'])->name('print.handoverranap');
Route::get('print_dischargeplanningranap', [RekamMedisController::class, 'print_discharge_planning_ranap'])->name('print.dischargeplanningranap');
Route::get('print_resumeranap', [RekamMedisController::class, 'print_resumeranap'])->name('print.resumeranap');
Route::get('rekammedis/rajal_print/{kodebooking}', [RekamMedisController::class, 'rajal_print'])->name('rekammedis.rajal.print');
Route::get('rekammedis/rajal_printf/{kodebooking}', [RekamMedisController::class, 'rajal_printf'])->name('rekammedis.rajal.printf');
Route::get('kasir/print_notarajal/{kodebooking}', [KasirController::class, 'print_notarajal'])->name('print.notarajal');
Route::get('kasir/print_notarajalf/{kodebooking}', [KasirController::class, 'print_notarajalf'])->name('print.notarajalf');
Route::get('igd/triase/print/{kodebooking}', [RekamMedisController::class, 'print_triase_igd'])->name('print.triase.igd');
Route::get('igd/asesmen/print/{kodebooking}', [RekamMedisController::class, 'print_asesmen_igd'])->name('print.asesmen.igd');
Route::get('igd/asesmen-keperawatan/print/{kodebooking}', [RekamMedisController::class, 'print_asesmen_keperawatan_igd'])->name('print.asesmen.keperawatan.igd');
Route::get('rajal/asesmen-keperawatan/print/{kodebooking}', [RekamMedisController::class, 'print_asesmen_keperawatan_rajal'])->name('print.asesmen.keperawatan.rajal');
Route::get('rajal/asesmen-medis/print/{kodebooking}', [RekamMedisController::class, 'print_asesmen_medis_rajal'])->name('print.asesmen.medis.rajal');
Route::get('igd/observasi/print/{kodebooking}', [RekamMedisController::class, 'print_observasi_igd'])->name('print.observasi.igd');
Route::get('igd/discharge-planning/print/{kodebooking}', [RekamMedisController::class, 'print_discharge_planning_igd'])->name('print.discharge.planning.igd');
Route::get('igd/resume-medis/print/{kodebooking}', [RekamMedisController::class, 'print_resume_medis_igd'])->name('print.resume.medis.igd');
Route::get('igd/berkas/print/{kodebooking}', [RekamMedisController::class, 'print_berkas_igd'])->name('print.berkas.igd');
Route::get('ranap/spri/print/{id}', [RekamMedisController::class, 'print_spri_ranap'])->name('print.spri.ranap');
Route::get('ranap/asesmen/print/{kodebooking}', [RekamMedisController::class, 'print_asesmen_ranap'])->name('print.asesmen.ranap');
Route::get('ranap/implementasi-evaluasi/print/{kodebooking}', [RekamMedisController::class, 'print_implementasi_evaluasi_ranap'])->name('print.implementasi.evaluasi.ranap');
Route::get('ranap/grafik/print/{kodebooking}', [RekamMedisController::class, 'print_grafik_ranap'])->name('print.grafik.ranap');
Route::get('ranap/perintah-lisan/print/{kodebooking}', [RekamMedisController::class, 'print_perintah_lisan_ranap'])->name('print.perintah.lisan.ranap');
Route::get('ranap/resume-keperawatan/print/{kodebooking}', [RekamMedisController::class, 'print_resume_keperawatan_ranap'])->name('print.resume.keperawatan.ranap');

// RILT (React + Inertia + Laravel + Tailwind) base route
Route::get('/rilt', function () {
    return Inertia::render('WelcomeRilt', [
        'laravelVersion' => app()->version(),
        'phpVersion' => PHP_VERSION,
    ]);
})->name('rilt.welcome');
Route::get('/rilt/check', [RiltCheckController::class, 'index'])->name('rilt.check');
Route::post('/rilt/check', [RiltCheckController::class, 'store'])->name('rilt.check.submit');
Route::get('/rilt/adminlte-components', function () {
    return Inertia::render('RiltAdminlteShowcase');
})->name('rilt.adminlte-components');

Route::middleware(['auth'])->group(function () {
    Route::post('/ui-mode/switch', [UiModeController::class, 'switch'])->name('ui-mode.switch');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::middleware(['can:rajal-pendaftaran'])
        ->prefix('rilt/rajal/pendaftaran')
        ->name('rilt.pendaftaran.rajal.')
        ->group(function () {
            Route::get('/', [RiltPendaftaranRajalController::class, 'index'])->name('index');
            Route::patch('/kunjungan/{kunjungan}/flag', [RiltPendaftaranRajalController::class, 'toggleFlag'])->name('toggle-flag');
            Route::get('/laporan-wa', [RiltPendaftaranRajalController::class, 'laporanWa'])->name('laporan-wa');
            Route::get('/export', [RiltPendaftaranRajalController::class, 'export'])->name('export');

            Route::get('/proses/{kodebooking}', [RiltPendaftaranRajalProsesController::class, 'show'])->name('proses');
            Route::post('/proses/{kodebooking}/checkin', [RiltPendaftaranRajalProsesController::class, 'checkin'])->name('proses.checkin');
            Route::post('/proses/{kodebooking}/panggil', [RiltPendaftaranRajalProsesController::class, 'panggil'])->name('proses.panggil');
            Route::post('/proses/{kodebooking}/selesai', [RiltPendaftaranRajalProsesController::class, 'selesai'])->name('proses.selesai');
            Route::post('/proses/{kodebooking}/batal', [RiltPendaftaranRajalProsesController::class, 'batal'])->name('proses.batal');
            Route::post('/proses/{kodebooking}/simpan-kunjungan', [RiltPendaftaranRajalProsesController::class, 'simpanKunjungan'])->name('proses.simpan-kunjungan');
            Route::post('/proses/{kodebooking}/tautkan-pasien', [RiltPendaftaranRajalProsesController::class, 'tautkanPasien'])->name('proses.tautkan-pasien');

            Route::get('/api/pasien', [RiltPendaftaranRajalProsesController::class, 'cariPasien'])->name('api.pasien');
            Route::post('/api/pasien', [RiltPendaftaranRajalProsesController::class, 'simpanPasienBaru'])->name('api.pasien.store');
            Route::get('/api/jadwal-kuota', [RiltPendaftaranRajalProsesController::class, 'cekJadwalKuota'])->name('api.jadwal-kuota');
            Route::get('/api/diagnosa', [RiltPendaftaranRajalProsesController::class, 'cariDiagnosa'])->name('api.diagnosa');
            Route::get('/api/rujukan', [RiltPendaftaranRajalProsesController::class, 'cariRujukan'])->name('api.rujukan');
            Route::get('/api/surat-kontrol', [RiltPendaftaranRajalProsesController::class, 'cariSuratKontrol'])->name('api.surat-kontrol');
            Route::get('/api/peserta-bpjs', [RiltPendaftaranRajalProsesController::class, 'cekPesertaBpjs'])->name('api.peserta-bpjs');
        });

    Route::middleware(['can:rajal-keperawatan'])
        ->prefix('rilt/rajal/keperawatan')
        ->name('rilt.keperawatan.rajal.')
        ->group(function () {
            Route::get('/', [RiltKeperawatanRajalController::class, 'index'])->name('index');
            Route::get('/proses/{kodebooking}', [RiltKeperawatanRajalController::class, 'proses'])->name('proses');
            Route::post('/proses/{kodebooking}/selesai', [RiltKeperawatanRajalController::class, 'selesaiPerawat'])->name('proses.selesai');
        });

    Route::middleware(['can:rajal-pemeriksaan'])->get('/rilt/rajal/pemeriksaan', [RajalMasterController::class, 'pemeriksaan'])->name('rilt.pemeriksaan.rajal.index');
    Route::middleware(['can:data-unit'])->prefix('/rilt/unit')->name('rilt.unit.')->group(function () {
        Route::get('/', [RajalMasterController::class, 'units'])->name('index');
        Route::post('/', [RajalMasterController::class, 'saveUnit'])->name('store');
        Route::delete('/{unit}', [RajalMasterController::class, 'deleteUnit'])->name('destroy');
    });
    Route::middleware(['can:data-jadwaldokter'])->prefix('/rilt/rajal/pendaftaran/jadwaldokter')->name('rilt.jadwaldokter.rajal.')->group(function () {
        Route::get('/', [RajalMasterController::class, 'schedules'])->name('index');
        Route::post('/', [RajalMasterController::class, 'saveSchedule'])->name('store');
        Route::delete('/{jadwal}', [RajalMasterController::class, 'deleteSchedule'])->name('destroy');
    });

    Route::middleware(['can:rajal-pendaftaran'])->get('/rilt/monitoring-rajal', [MonitoringRajalRiltController::class, 'index'])->name('rilt.monitoring-rajal.index');

    Route::middleware(['can:data-diagnosa'])
        ->prefix('/rilt/diagnosa')
        ->name('rilt.diagnosa.')
        ->group(function () {
            Route::get('/', [DiagnosaRiltController::class, 'index'])->name('index');
            Route::post('/', [DiagnosaRiltController::class, 'store'])->name('store');
            Route::delete('/{diagnosa}', [DiagnosaRiltController::class, 'destroy'])->name('destroy');
        });

    Route::middleware(['can:data-wilayah-indonesia'])
        ->prefix('/rilt/wilayah-indonesia')
        ->name('rilt.wilayah-indonesia.')
        ->group(function () {
            Route::get('/', [WilayahIndonesiaRiltController::class, 'index'])->name('index');
            Route::get('/api/kabupaten', [WilayahIndonesiaRiltController::class, 'kabupatens'])->name('api.kabupaten');
            Route::get('/api/kecamatan', [WilayahIndonesiaRiltController::class, 'kecamatans'])->name('api.kecamatan');
            Route::get('/api/kelurahan', [WilayahIndonesiaRiltController::class, 'kelurahans'])->name('api.kelurahan');
        });

    Route::middleware(['can:rajal-keperawatan'])
        ->prefix('rilt/rajal/pemakaian-bmhp')
        ->name('rilt.rajal.pemakaian-bmhp.')
        ->group(function () {
            Route::get('/', [PemakaianBmhpRajalController::class, 'index'])->name('index');
            Route::post('/', [PemakaianBmhpRajalController::class, 'store'])->name('store');
            Route::delete('/{id}', [PemakaianBmhpRajalController::class, 'destroy'])->whereNumber('id')->name('destroy');
        });

    Route::middleware(['can:ranap-pendaftaran'])
        ->prefix('rilt/ranap/pendaftaran')
        ->name('rilt.pendaftaran.ranap.')
        ->group(function () {
            Route::get('/', [PendaftaranRanapController::class, 'index'])->name('index');
            Route::get('/proses/{kodebooking}', [PendaftaranRanapController::class, 'show'])->name('proses');
            Route::post('/proses/{kodebooking}', [PendaftaranRanapController::class, 'store'])->name('store');
            Route::post('/proses/{kodebooking}/batal', [PendaftaranRanapController::class, 'cancel'])->name('cancel');
            Route::get('/api/beds/{unit}', [PendaftaranRanapController::class, 'beds'])->name('beds');
        });

    Route::middleware(['can:ranap-keperawatan'])->get('/rilt/ranap/keperawatan', [RanapWorkflowController::class, 'keperawatan'])->name('rilt.keperawatan.ranap.index');
    Route::middleware(['can:ranap-keperawatan'])->prefix('/rilt/ranap/pemakaian-bmhp')->name('rilt.bmhp.ranap.')->group(function () {
        Route::get('/', [RanapWorkflowController::class, 'bmhp'])->name('index');
        Route::post('/', [RanapWorkflowController::class, 'storeBmhp'])->name('store');
        Route::delete('/{id}', [RanapWorkflowController::class, 'destroyBmhp'])->whereNumber('id')->name('destroy');
    });
    Route::middleware(['can:ranap-pemeriksaan'])->get('/rilt/ranap/pemeriksaan', [RanapWorkflowController::class, 'pemeriksaan'])->name('rilt.pemeriksaan.ranap.index');
    Route::get('/rilt/displayranap', [RanapWorkflowController::class, 'display'])->name('rilt.displayranap');
    Route::middleware(['can:ranap-bed'])->prefix('/rilt/kamar-bed')->name('rilt.kamar-bed.')->group(function () {
        Route::get('/', [RanapWorkflowController::class, 'beds'])->name('index');
        Route::post('/kamar', [RanapWorkflowController::class, 'storeRoom'])->name('room.store');
        Route::post('/bed', [RanapWorkflowController::class, 'storeBed'])->name('bed.store');
        Route::delete('/bed/{bed}', [RanapWorkflowController::class, 'deleteBed'])->name('bed.destroy');
    });

    // RILT: menu Pengaturan (admin) + Profil. Masing-masing file didefinisikan di routes/rilt/*.php
    Route::middleware(['can:admin', 'ip.allowlist:admin'])->group(function () {
        require base_path('routes/rilt/user.php');
        require base_path('routes/rilt/pengaturan-log.php');
        require base_path('routes/rilt/monitoring.php');
        require base_path('routes/rilt/pengetesan.php');
    });
    require base_path('routes/rilt/profil.php');
    require base_path('routes/rilt/terminologi.php');
    require base_path('routes/rilt/kodemedis.php');
    require base_path('routes/rilt/inacbg.php');
    require base_path('routes/rilt/bpjs.php');
    require base_path('routes/rilt/vclaim.php');
    require base_path('routes/rilt/satusehat.php');
    require base_path('routes/rilt/kepegawaian.php');
    require base_path('routes/rilt/absensi.php');
    require base_path('routes/rilt/pasien.php');
    require base_path('routes/rilt/rekammedis.php');
    require base_path('routes/rilt/keuangan.php');
    require base_path('routes/rilt/penunjang.php');
    require base_path('routes/rilt/farmasi.php');
    require base_path('routes/rilt/igd.php');
    require base_path('routes/rilt/portal.php');

    Route::get('/rilt/{module}', function (string $module) {
        $cleanModule = trim($module, '/');

        return Inertia::render('RiltComingSoon', [
            'modulePath' => $cleanModule,
            'livewireUrl' => '/'.$cleanModule,
        ]);
    })->where('module', '.*')->name('rilt.fallback');
});

// Fallback untuk menyajikan file disk 'public' saat symlink public/storage tidak terbaca oleh web server
Route::get('/storage/{path}', PublicStorageController::class)
    ->where('path', '.*')
    ->name('storage.public.fallback');

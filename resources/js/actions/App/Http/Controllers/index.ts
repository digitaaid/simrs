import AntrianController from './AntrianController'
import JadwalOperasiController from './JadwalOperasiController'
import Auth from './Auth'
import HomeController from './HomeController'
import PendaftaranController from './PendaftaranController'
import LaporanPengeluaranObatController from './LaporanPengeluaranObatController'
import KemoterapiController from './KemoterapiController'
import KasirController from './KasirController'
import KeuanganController from './KeuanganController'
import SuratKontrolController from './SuratKontrolController'
import SepController from './SepController'
import PcareController from './PcareController'
import FarmasiController from './FarmasiController'
import RekamMedisController from './RekamMedisController'
import RiltCheckController from './RiltCheckController'
import UiModeController from './UiModeController'
import Rilt from './Rilt'
import PublicStorageController from './PublicStorageController'
const Controllers = {
    AntrianController: Object.assign(AntrianController, AntrianController),
JadwalOperasiController: Object.assign(JadwalOperasiController, JadwalOperasiController),
Auth: Object.assign(Auth, Auth),
HomeController: Object.assign(HomeController, HomeController),
PendaftaranController: Object.assign(PendaftaranController, PendaftaranController),
LaporanPengeluaranObatController: Object.assign(LaporanPengeluaranObatController, LaporanPengeluaranObatController),
KemoterapiController: Object.assign(KemoterapiController, KemoterapiController),
KasirController: Object.assign(KasirController, KasirController),
KeuanganController: Object.assign(KeuanganController, KeuanganController),
SuratKontrolController: Object.assign(SuratKontrolController, SuratKontrolController),
SepController: Object.assign(SepController, SepController),
PcareController: Object.assign(PcareController, PcareController),
FarmasiController: Object.assign(FarmasiController, FarmasiController),
RekamMedisController: Object.assign(RekamMedisController, RekamMedisController),
RiltCheckController: Object.assign(RiltCheckController, RiltCheckController),
UiModeController: Object.assign(UiModeController, UiModeController),
Rilt: Object.assign(Rilt, Rilt),
PublicStorageController: Object.assign(PublicStorageController, PublicStorageController),
}

export default Controllers
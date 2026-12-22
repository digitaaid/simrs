import WilayahIndonesiaRiltController from './WilayahIndonesiaRiltController'
import UserController from './UserController'
import PengaturanAplikasiController from './PengaturanAplikasiController'
import IpAllowlistController from './IpAllowlistController'
import SbomController from './SbomController'
import LogAktifitasController from './LogAktifitasController'
import LogViewerController from './LogViewerController'
import MonitoringPerformaController from './MonitoringPerformaController'
import HealthCheckController from './HealthCheckController'
import BackupManagerController from './BackupManagerController'
import PengetesanAplikasiController from './PengetesanAplikasiController'
import PengetesanDatabaseController from './PengetesanDatabaseController'
import ProfilController from './ProfilController'
const Admin = {
    WilayahIndonesiaRiltController: Object.assign(WilayahIndonesiaRiltController, WilayahIndonesiaRiltController),
UserController: Object.assign(UserController, UserController),
PengaturanAplikasiController: Object.assign(PengaturanAplikasiController, PengaturanAplikasiController),
IpAllowlistController: Object.assign(IpAllowlistController, IpAllowlistController),
SbomController: Object.assign(SbomController, SbomController),
LogAktifitasController: Object.assign(LogAktifitasController, LogAktifitasController),
LogViewerController: Object.assign(LogViewerController, LogViewerController),
MonitoringPerformaController: Object.assign(MonitoringPerformaController, MonitoringPerformaController),
HealthCheckController: Object.assign(HealthCheckController, HealthCheckController),
BackupManagerController: Object.assign(BackupManagerController, BackupManagerController),
PengetesanAplikasiController: Object.assign(PengetesanAplikasiController, PengetesanAplikasiController),
PengetesanDatabaseController: Object.assign(PengetesanDatabaseController, PengetesanDatabaseController),
ProfilController: Object.assign(ProfilController, ProfilController),
}

export default Admin
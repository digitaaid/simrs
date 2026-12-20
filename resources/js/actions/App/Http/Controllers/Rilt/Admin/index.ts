import UserController from './UserController'
import PengaturanAplikasiController from './PengaturanAplikasiController'
import LogAktifitasController from './LogAktifitasController'
import LogViewerController from './LogViewerController'
import MonitoringPerformaController from './MonitoringPerformaController'
import HealthCheckController from './HealthCheckController'
import BackupManagerController from './BackupManagerController'
import ProfilController from './ProfilController'
const Admin = {
    UserController: Object.assign(UserController, UserController),
PengaturanAplikasiController: Object.assign(PengaturanAplikasiController, PengaturanAplikasiController),
LogAktifitasController: Object.assign(LogAktifitasController, LogAktifitasController),
LogViewerController: Object.assign(LogViewerController, LogViewerController),
MonitoringPerformaController: Object.assign(MonitoringPerformaController, MonitoringPerformaController),
HealthCheckController: Object.assign(HealthCheckController, HealthCheckController),
BackupManagerController: Object.assign(BackupManagerController, BackupManagerController),
ProfilController: Object.assign(ProfilController, ProfilController),
}

export default Admin
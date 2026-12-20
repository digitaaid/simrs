import MonitoringPerforma from './MonitoringPerforma'
import HealthCheckIndex from './HealthCheckIndex'
import BackupManagerIndex from './BackupManagerIndex'
import LaravelSettingsIndex from './LaravelSettingsIndex'
import PengetesanAplikasi from './PengetesanAplikasi'
import PengetesanDatabase from './PengetesanDatabase'
import WilayahIndonesia from './WilayahIndonesia'
const Admin = {
    MonitoringPerforma: Object.assign(MonitoringPerforma, MonitoringPerforma),
HealthCheckIndex: Object.assign(HealthCheckIndex, HealthCheckIndex),
BackupManagerIndex: Object.assign(BackupManagerIndex, BackupManagerIndex),
LaravelSettingsIndex: Object.assign(LaravelSettingsIndex, LaravelSettingsIndex),
PengetesanAplikasi: Object.assign(PengetesanAplikasi, PengetesanAplikasi),
PengetesanDatabase: Object.assign(PengetesanDatabase, PengetesanDatabase),
WilayahIndonesia: Object.assign(WilayahIndonesia, WilayahIndonesia),
}

export default Admin
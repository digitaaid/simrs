import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../wayfinder'
import diagnosa from './diagnosa'
import check4ef2d3 from './check'
import pendaftaran from './pendaftaran'
import keperawatan from './keperawatan'
import pemeriksaan from './pemeriksaan'
import unit from './unit'
import jadwaldokter from './jadwaldokter'
import wilayahIndonesia from './wilayah-indonesia'
import rajal from './rajal'
import bmhp from './bmhp'
import kamarBed from './kamar-bed'
import user from './user'
import role from './role'
import permission from './permission'
import pengaturanAplikasi from './pengaturan-aplikasi'
import ipAllowlist from './ip-allowlist'
import sbom from './sbom'
import logAktifitas from './log-aktifitas'
import logViewer from './log-viewer'
import monitoringPerforma from './monitoring-performa'
import healthCheck from './health-check'
import backupSistem from './backup-sistem'
import pengetesanAplikasi from './pengetesan-aplikasi'
import pengetesanDatabase from './pengetesan-database'
import pegawai from './pegawai'
import dokter from './dokter'
import perawat from './perawat'
import apoteker from './apoteker'
import absensi from './absensi'
import lokasi from './lokasi'
import shift from './shift'
import laporan from './laporan'
import lembur from './lembur'
import cuti from './cuti'
import pasien from './pasien'
import kunjunganPasien from './kunjungan-pasien'
import rekammedis from './rekammedis'
import casemix0884a5 from './casemix'
import pelayananKasir from './pelayanan-kasir'
import keuangan from './keuangan'
import tindakan from './tindakan'
import jaminan from './jaminan'
import penunjang from './penunjang'
import laboratorium from './laboratorium'
import radiologi from './radiologi'
import penunjangLainnya from './penunjang-lainnya'
import uploadBerkas from './upload-berkas'
import kemoterapi from './kemoterapi'
import farmasi from './farmasi'
import apotek from './apotek'
import igd from './igd'
import anjunganantrian4eae01 from './anjunganantrian'
/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::monitoringRajal
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:182
 * @route '/rilt/monitoring-rajal'
 */
export const monitoringRajal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringRajal.url(options),
    method: 'get',
})

monitoringRajal.definition = {
    methods: ["get","head"],
    url: '/rilt/monitoring-rajal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::monitoringRajal
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:182
 * @route '/rilt/monitoring-rajal'
 */
monitoringRajal.url = (options?: RouteQueryOptions) => {
    return monitoringRajal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::monitoringRajal
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:182
 * @route '/rilt/monitoring-rajal'
 */
monitoringRajal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringRajal.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::monitoringRajal
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:182
 * @route '/rilt/monitoring-rajal'
 */
monitoringRajal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: monitoringRajal.url(options),
    method: 'head',
})

/**
 * @see routes/web.php:335
 * @route '/rilt'
 */
export const welcome = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: welcome.url(options),
    method: 'get',
})

welcome.definition = {
    methods: ["get","head"],
    url: '/rilt',
} satisfies RouteDefinition<["get","head"]>

/**
 * @see routes/web.php:335
 * @route '/rilt'
 */
welcome.url = (options?: RouteQueryOptions) => {
    return welcome.definition.url + queryParams(options)
}

/**
 * @see routes/web.php:335
 * @route '/rilt'
 */
welcome.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: welcome.url(options),
    method: 'get',
})
/**
 * @see routes/web.php:335
 * @route '/rilt'
 */
welcome.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: welcome.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RiltCheckController::check
 * @see app/Http/Controllers/RiltCheckController.php:19
 * @route '/rilt/check'
 */
export const check = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: check.url(options),
    method: 'get',
})

check.definition = {
    methods: ["get","head"],
    url: '/rilt/check',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RiltCheckController::check
 * @see app/Http/Controllers/RiltCheckController.php:19
 * @route '/rilt/check'
 */
check.url = (options?: RouteQueryOptions) => {
    return check.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\RiltCheckController::check
 * @see app/Http/Controllers/RiltCheckController.php:19
 * @route '/rilt/check'
 */
check.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: check.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RiltCheckController::check
 * @see app/Http/Controllers/RiltCheckController.php:19
 * @route '/rilt/check'
 */
check.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: check.url(options),
    method: 'head',
})

/**
 * @see routes/web.php:343
 * @route '/rilt/adminlte-components'
 */
export const adminlteComponents = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: adminlteComponents.url(options),
    method: 'get',
})

adminlteComponents.definition = {
    methods: ["get","head"],
    url: '/rilt/adminlte-components',
} satisfies RouteDefinition<["get","head"]>

/**
 * @see routes/web.php:343
 * @route '/rilt/adminlte-components'
 */
adminlteComponents.url = (options?: RouteQueryOptions) => {
    return adminlteComponents.definition.url + queryParams(options)
}

/**
 * @see routes/web.php:343
 * @route '/rilt/adminlte-components'
 */
adminlteComponents.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: adminlteComponents.url(options),
    method: 'get',
})
/**
 * @see routes/web.php:343
 * @route '/rilt/adminlte-components'
 */
adminlteComponents.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: adminlteComponents.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::displayranap
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:63
 * @route '/rilt/displayranap'
 */
export const displayranap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayranap.url(options),
    method: 'get',
})

displayranap.definition = {
    methods: ["get","head"],
    url: '/rilt/displayranap',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::displayranap
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:63
 * @route '/rilt/displayranap'
 */
displayranap.url = (options?: RouteQueryOptions) => {
    return displayranap.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::displayranap
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:63
 * @route '/rilt/displayranap'
 */
displayranap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayranap.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::displayranap
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:63
 * @route '/rilt/displayranap'
 */
displayranap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: displayranap.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::casemix
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3055
 * @route '/casemix'
 */
export const casemix = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: casemix.url(options),
    method: 'get',
})

casemix.definition = {
    methods: ["get","head"],
    url: '/casemix',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::casemix
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3055
 * @route '/casemix'
 */
casemix.url = (options?: RouteQueryOptions) => {
    return casemix.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::casemix
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3055
 * @route '/casemix'
 */
casemix.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: casemix.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::casemix
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3055
 * @route '/casemix'
 */
casemix.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: casemix.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::bankDarah
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:255
 * @route '/rilt/bank-darah'
 */
export const bankDarah = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: bankDarah.url(options),
    method: 'get',
})

bankDarah.definition = {
    methods: ["get","head"],
    url: '/rilt/bank-darah',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::bankDarah
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:255
 * @route '/rilt/bank-darah'
 */
bankDarah.url = (options?: RouteQueryOptions) => {
    return bankDarah.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::bankDarah
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:255
 * @route '/rilt/bank-darah'
 */
bankDarah.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: bankDarah.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::bankDarah
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:255
 * @route '/rilt/bank-darah'
 */
bankDarah.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: bankDarah.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::home
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:26
 * @route '/rilt/home'
 */
export const home = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: home.url(options),
    method: 'get',
})

home.definition = {
    methods: ["get","head"],
    url: '/rilt/home',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::home
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:26
 * @route '/rilt/home'
 */
home.url = (options?: RouteQueryOptions) => {
    return home.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::home
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:26
 * @route '/rilt/home'
 */
home.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: home.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::home
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:26
 * @route '/rilt/home'
 */
home.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: home.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\DashboardKpiController::dashboardKpi
 * @see app/Http/Controllers/Rilt/DashboardKpiController.php:16
 * @route '/rilt/dashboard-kpi'
 */
export const dashboardKpi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboardKpi.url(options),
    method: 'get',
})

dashboardKpi.definition = {
    methods: ["get","head"],
    url: '/rilt/dashboard-kpi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\DashboardKpiController::dashboardKpi
 * @see app/Http/Controllers/Rilt/DashboardKpiController.php:16
 * @route '/rilt/dashboard-kpi'
 */
dashboardKpi.url = (options?: RouteQueryOptions) => {
    return dashboardKpi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\DashboardKpiController::dashboardKpi
 * @see app/Http/Controllers/Rilt/DashboardKpiController.php:16
 * @route '/rilt/dashboard-kpi'
 */
dashboardKpi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboardKpi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\DashboardKpiController::dashboardKpi
 * @see app/Http/Controllers/Rilt/DashboardKpiController.php:16
 * @route '/rilt/dashboard-kpi'
 */
dashboardKpi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboardKpi.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::anjunganantrian
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:44
 * @route '/rilt/anjunganantrian'
 */
export const anjunganantrian = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: anjunganantrian.url(options),
    method: 'get',
})

anjunganantrian.definition = {
    methods: ["get","head"],
    url: '/rilt/anjunganantrian',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::anjunganantrian
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:44
 * @route '/rilt/anjunganantrian'
 */
anjunganantrian.url = (options?: RouteQueryOptions) => {
    return anjunganantrian.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::anjunganantrian
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:44
 * @route '/rilt/anjunganantrian'
 */
anjunganantrian.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: anjunganantrian.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::anjunganantrian
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:44
 * @route '/rilt/anjunganantrian'
 */
anjunganantrian.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: anjunganantrian.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::displayantrian
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:79
 * @route '/rilt/displayantrian'
 */
export const displayantrian = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayantrian.url(options),
    method: 'get',
})

displayantrian.definition = {
    methods: ["get","head"],
    url: '/rilt/displayantrian',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::displayantrian
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:79
 * @route '/rilt/displayantrian'
 */
displayantrian.url = (options?: RouteQueryOptions) => {
    return displayantrian.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::displayantrian
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:79
 * @route '/rilt/displayantrian'
 */
displayantrian.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayantrian.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::displayantrian
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:79
 * @route '/rilt/displayantrian'
 */
displayantrian.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: displayantrian.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::displayantrianfarmasi
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:89
 * @route '/rilt/displayantrianfarmasi'
 */
export const displayantrianfarmasi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayantrianfarmasi.url(options),
    method: 'get',
})

displayantrianfarmasi.definition = {
    methods: ["get","head"],
    url: '/rilt/displayantrianfarmasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::displayantrianfarmasi
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:89
 * @route '/rilt/displayantrianfarmasi'
 */
displayantrianfarmasi.url = (options?: RouteQueryOptions) => {
    return displayantrianfarmasi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::displayantrianfarmasi
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:89
 * @route '/rilt/displayantrianfarmasi'
 */
displayantrianfarmasi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayantrianfarmasi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::displayantrianfarmasi
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:89
 * @route '/rilt/displayantrianfarmasi'
 */
displayantrianfarmasi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: displayantrianfarmasi.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::dashboard
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:121
 * @route '/rilt/dashboard'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})

dashboard.definition = {
    methods: ["get","head"],
    url: '/rilt/dashboard',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::dashboard
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:121
 * @route '/rilt/dashboard'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::dashboard
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:121
 * @route '/rilt/dashboard'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::dashboard
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:121
 * @route '/rilt/dashboard'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
})

/**
 * @see routes/web.php:478
 * @route '/rilt/{module}'
 */
export const fallback = (args: { module: string | number } | [module: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: fallback.url(args, options),
    method: 'get',
})

fallback.definition = {
    methods: ["get","head"],
    url: '/rilt/{module}',
} satisfies RouteDefinition<["get","head"]>

/**
 * @see routes/web.php:478
 * @route '/rilt/{module}'
 */
fallback.url = (args: { module: string | number } | [module: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { module: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    module: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        module: args.module,
                }

    return fallback.definition.url
            .replace('{module}', parsedArgs.module.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
 * @see routes/web.php:478
 * @route '/rilt/{module}'
 */
fallback.get = (args: { module: string | number } | [module: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: fallback.url(args, options),
    method: 'get',
})
/**
 * @see routes/web.php:478
 * @route '/rilt/{module}'
 */
fallback.head = (args: { module: string | number } | [module: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: fallback.url(args, options),
    method: 'head',
})
const rilt = {
    monitoringRajal: Object.assign(monitoringRajal, monitoringRajal),
diagnosa: Object.assign(diagnosa, diagnosa),
welcome: Object.assign(welcome, welcome),
check: Object.assign(check, check4ef2d3),
adminlteComponents: Object.assign(adminlteComponents, adminlteComponents),
pendaftaran: Object.assign(pendaftaran, pendaftaran),
keperawatan: Object.assign(keperawatan, keperawatan),
pemeriksaan: Object.assign(pemeriksaan, pemeriksaan),
unit: Object.assign(unit, unit),
jadwaldokter: Object.assign(jadwaldokter, jadwaldokter),
wilayahIndonesia: Object.assign(wilayahIndonesia, wilayahIndonesia),
rajal: Object.assign(rajal, rajal),
bmhp: Object.assign(bmhp, bmhp),
displayranap: Object.assign(displayranap, displayranap),
kamarBed: Object.assign(kamarBed, kamarBed),
user: Object.assign(user, user),
role: Object.assign(role, role),
permission: Object.assign(permission, permission),
pengaturanAplikasi: Object.assign(pengaturanAplikasi, pengaturanAplikasi),
ipAllowlist: Object.assign(ipAllowlist, ipAllowlist),
sbom: Object.assign(sbom, sbom),
logAktifitas: Object.assign(logAktifitas, logAktifitas),
logViewer: Object.assign(logViewer, logViewer),
monitoringPerforma: Object.assign(monitoringPerforma, monitoringPerforma),
healthCheck: Object.assign(healthCheck, healthCheck),
backupSistem: Object.assign(backupSistem, backupSistem),
pengetesanAplikasi: Object.assign(pengetesanAplikasi, pengetesanAplikasi),
pengetesanDatabase: Object.assign(pengetesanDatabase, pengetesanDatabase),
pegawai: Object.assign(pegawai, pegawai),
dokter: Object.assign(dokter, dokter),
perawat: Object.assign(perawat, perawat),
apoteker: Object.assign(apoteker, apoteker),
absensi: Object.assign(absensi, absensi),
lokasi: Object.assign(lokasi, lokasi),
shift: Object.assign(shift, shift),
laporan: Object.assign(laporan, laporan),
lembur: Object.assign(lembur, lembur),
cuti: Object.assign(cuti, cuti),
pasien: Object.assign(pasien, pasien),
kunjunganPasien: Object.assign(kunjunganPasien, kunjunganPasien),
rekammedis: Object.assign(rekammedis, rekammedis),
casemix: Object.assign(casemix, casemix0884a5),
pelayananKasir: Object.assign(pelayananKasir, pelayananKasir),
keuangan: Object.assign(keuangan, keuangan),
tindakan: Object.assign(tindakan, tindakan),
jaminan: Object.assign(jaminan, jaminan),
penunjang: Object.assign(penunjang, penunjang),
laboratorium: Object.assign(laboratorium, laboratorium),
radiologi: Object.assign(radiologi, radiologi),
penunjangLainnya: Object.assign(penunjangLainnya, penunjangLainnya),
uploadBerkas: Object.assign(uploadBerkas, uploadBerkas),
kemoterapi: Object.assign(kemoterapi, kemoterapi),
bankDarah: Object.assign(bankDarah, bankDarah),
farmasi: Object.assign(farmasi, farmasi),
apotek: Object.assign(apotek, apotek),
igd: Object.assign(igd, igd),
home: Object.assign(home, home),
dashboardKpi: Object.assign(dashboardKpi, dashboardKpi),
anjunganantrian: Object.assign(anjunganantrian, anjunganantrian4eae01),
displayantrian: Object.assign(displayantrian, displayantrian),
displayantrianfarmasi: Object.assign(displayantrianfarmasi, displayantrianfarmasi),
dashboard: Object.assign(dashboard, dashboard),
fallback: Object.assign(fallback, fallback),
}

export default rilt
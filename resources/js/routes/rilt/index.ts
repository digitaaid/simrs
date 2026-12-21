import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../wayfinder'
import check4ef2d3 from './check'
import pendaftaran from './pendaftaran'
import keperawatan from './keperawatan'
import pemeriksaan from './pemeriksaan'
import unit from './unit'
import jadwaldokter from './jadwaldokter'
import rajal from './rajal'
import bmhp from './bmhp'
import kamarBed from './kamar-bed'
import user from './user'
import pengaturanAplikasi from './pengaturan-aplikasi'
import logAktifitas from './log-aktifitas'
import logViewer from './log-viewer'
import monitoringPerforma from './monitoring-performa'
import healthCheck from './health-check'
import backupSistem from './backup-sistem'
import pengetesanAplikasi from './pengetesan-aplikasi'
import pengetesanDatabase from './pengetesan-database'
import profilE0c6b8 from './profil'
import terminologi from './terminologi'
import kodemedis from './kodemedis'
import inacbg from './inacbg'
import aplicare from './aplicare'
import antrian from './antrian'
import pengaturan from './pengaturan'
import vclaim from './vclaim'
import satusehat from './satusehat'
import pegawai from './pegawai'
import dokter from './dokter'
import perawat from './perawat'
import apoteker from './apoteker'
import absensi from './absensi'
import lokasi from './lokasi'
import shift from './shift'
import laporan from './laporan'
import print from './print'
/**
 * @see routes/web.php:466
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
 * @see routes/web.php:466
 * @route '/rilt'
 */
welcome.url = (options?: RouteQueryOptions) => {
    return welcome.definition.url + queryParams(options)
}

/**
 * @see routes/web.php:466
 * @route '/rilt'
 */
welcome.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: welcome.url(options),
    method: 'get',
})
/**
 * @see routes/web.php:466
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
 * @see routes/web.php:474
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
 * @see routes/web.php:474
 * @route '/rilt/adminlte-components'
 */
adminlteComponents.url = (options?: RouteQueryOptions) => {
    return adminlteComponents.definition.url + queryParams(options)
}

/**
 * @see routes/web.php:474
 * @route '/rilt/adminlte-components'
 */
adminlteComponents.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: adminlteComponents.url(options),
    method: 'get',
})
/**
 * @see routes/web.php:474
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
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::profil
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:21
 * @route '/rilt/profil'
 */
export const profil = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: profil.url(options),
    method: 'get',
})

profil.definition = {
    methods: ["get","head"],
    url: '/rilt/profil',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::profil
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:21
 * @route '/rilt/profil'
 */
profil.url = (options?: RouteQueryOptions) => {
    return profil.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::profil
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:21
 * @route '/rilt/profil'
 */
profil.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: profil.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::profil
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:21
 * @route '/rilt/profil'
 */
profil.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: profil.url(options),
    method: 'head',
})

/**
 * @see routes/web.php:582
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
 * @see routes/web.php:582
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
 * @see routes/web.php:582
 * @route '/rilt/{module}'
 */
fallback.get = (args: { module: string | number } | [module: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: fallback.url(args, options),
    method: 'get',
})
/**
 * @see routes/web.php:582
 * @route '/rilt/{module}'
 */
fallback.head = (args: { module: string | number } | [module: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: fallback.url(args, options),
    method: 'head',
})
const rilt = {
    welcome: Object.assign(welcome, welcome),
check: Object.assign(check, check4ef2d3),
adminlteComponents: Object.assign(adminlteComponents, adminlteComponents),
pendaftaran: Object.assign(pendaftaran, pendaftaran),
keperawatan: Object.assign(keperawatan, keperawatan),
pemeriksaan: Object.assign(pemeriksaan, pemeriksaan),
unit: Object.assign(unit, unit),
jadwaldokter: Object.assign(jadwaldokter, jadwaldokter),
rajal: Object.assign(rajal, rajal),
bmhp: Object.assign(bmhp, bmhp),
displayranap: Object.assign(displayranap, displayranap),
kamarBed: Object.assign(kamarBed, kamarBed),
user: Object.assign(user, user),
pengaturanAplikasi: Object.assign(pengaturanAplikasi, pengaturanAplikasi),
logAktifitas: Object.assign(logAktifitas, logAktifitas),
logViewer: Object.assign(logViewer, logViewer),
monitoringPerforma: Object.assign(monitoringPerforma, monitoringPerforma),
healthCheck: Object.assign(healthCheck, healthCheck),
backupSistem: Object.assign(backupSistem, backupSistem),
pengetesanAplikasi: Object.assign(pengetesanAplikasi, pengetesanAplikasi),
pengetesanDatabase: Object.assign(pengetesanDatabase, pengetesanDatabase),
profil: Object.assign(profil, profilE0c6b8),
terminologi: Object.assign(terminologi, terminologi),
kodemedis: Object.assign(kodemedis, kodemedis),
inacbg: Object.assign(inacbg, inacbg),
aplicare: Object.assign(aplicare, aplicare),
antrian: Object.assign(antrian, antrian),
pengaturan: Object.assign(pengaturan, pengaturan),
vclaim: Object.assign(vclaim, vclaim),
satusehat: Object.assign(satusehat, satusehat),
pegawai: Object.assign(pegawai, pegawai),
dokter: Object.assign(dokter, dokter),
perawat: Object.assign(perawat, perawat),
apoteker: Object.assign(apoteker, apoteker),
absensi: Object.assign(absensi, absensi),
lokasi: Object.assign(lokasi, lokasi),
shift: Object.assign(shift, shift),
laporan: Object.assign(laporan, laporan),
print: Object.assign(print, print),
fallback: Object.assign(fallback, fallback),
}

export default rilt
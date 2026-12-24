import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import absensi933943 from './absensi'
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saya
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:102
 * @route '/rilt/lokasi-saya'
 */
export const saya = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: saya.url(options),
    method: 'get',
})

saya.definition = {
    methods: ["get","head"],
    url: '/rilt/lokasi-saya',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saya
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:102
 * @route '/rilt/lokasi-saya'
 */
saya.url = (options?: RouteQueryOptions) => {
    return saya.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saya
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:102
 * @route '/rilt/lokasi-saya'
 */
saya.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: saya.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saya
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:102
 * @route '/rilt/lokasi-saya'
 */
saya.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: saya.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:118
 * @route '/rilt/lokasi-absensi'
 */
export const absensi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: absensi.url(options),
    method: 'get',
})

absensi.definition = {
    methods: ["get","head"],
    url: '/rilt/lokasi-absensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:118
 * @route '/rilt/lokasi-absensi'
 */
absensi.url = (options?: RouteQueryOptions) => {
    return absensi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:118
 * @route '/rilt/lokasi-absensi'
 */
absensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: absensi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:118
 * @route '/rilt/lokasi-absensi'
 */
absensi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: absensi.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::pegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:24
 * @route '/rilt/lokasi-pegawai'
 */
export const pegawai = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pegawai.url(options),
    method: 'get',
})

pegawai.definition = {
    methods: ["get","head"],
    url: '/rilt/lokasi-pegawai',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::pegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:24
 * @route '/rilt/lokasi-pegawai'
 */
pegawai.url = (options?: RouteQueryOptions) => {
    return pegawai.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::pegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:24
 * @route '/rilt/lokasi-pegawai'
 */
pegawai.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pegawai.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::pegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:24
 * @route '/rilt/lokasi-pegawai'
 */
pegawai.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pegawai.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::index
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:33
 * @route '/rilt/lokasi-index'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/lokasi-index',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::index
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:33
 * @route '/rilt/lokasi-index'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::index
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:33
 * @route '/rilt/lokasi-index'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::index
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:33
 * @route '/rilt/lokasi-index'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const lokasi = {
    saya: Object.assign(saya, saya),
absensi: Object.assign(absensi, absensi933943),
pegawai: Object.assign(pegawai, pegawai),
index: Object.assign(index, index),
}

export default lokasi
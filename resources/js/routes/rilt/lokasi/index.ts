import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import absensi933943 from './absensi'
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saya
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:102
 * @route '/lokasi-saya'
 */
export const saya = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: saya.url(options),
    method: 'get',
})

saya.definition = {
    methods: ["get","head"],
    url: '/lokasi-saya',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saya
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:102
 * @route '/lokasi-saya'
 */
saya.url = (options?: RouteQueryOptions) => {
    return saya.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saya
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:102
 * @route '/lokasi-saya'
 */
saya.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: saya.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saya
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:102
 * @route '/lokasi-saya'
 */
saya.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: saya.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:118
 * @route '/lokasi-absensi'
 */
export const absensi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: absensi.url(options),
    method: 'get',
})

absensi.definition = {
    methods: ["get","head"],
    url: '/lokasi-absensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:118
 * @route '/lokasi-absensi'
 */
absensi.url = (options?: RouteQueryOptions) => {
    return absensi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:118
 * @route '/lokasi-absensi'
 */
absensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: absensi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:118
 * @route '/lokasi-absensi'
 */
absensi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: absensi.url(options),
    method: 'head',
})
const lokasi = {
    saya: Object.assign(saya, saya),
absensi: Object.assign(absensi, absensi933943),
}

export default lokasi
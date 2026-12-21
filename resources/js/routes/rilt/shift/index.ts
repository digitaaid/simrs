import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import absensi933943 from './absensi'
import pegawai998d8c from './pegawai'
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:148
 * @route '/rilt/shift-absensi'
 */
export const absensi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: absensi.url(options),
    method: 'get',
})

absensi.definition = {
    methods: ["get","head"],
    url: '/rilt/shift-absensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:148
 * @route '/rilt/shift-absensi'
 */
absensi.url = (options?: RouteQueryOptions) => {
    return absensi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:148
 * @route '/rilt/shift-absensi'
 */
absensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: absensi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:148
 * @route '/rilt/shift-absensi'
 */
absensi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: absensi.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::pegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:226
 * @route '/rilt/shift-pegawai'
 */
export const pegawai = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pegawai.url(options),
    method: 'get',
})

pegawai.definition = {
    methods: ["get","head"],
    url: '/rilt/shift-pegawai',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::pegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:226
 * @route '/rilt/shift-pegawai'
 */
pegawai.url = (options?: RouteQueryOptions) => {
    return pegawai.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::pegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:226
 * @route '/rilt/shift-pegawai'
 */
pegawai.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pegawai.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::pegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:226
 * @route '/rilt/shift-pegawai'
 */
pegawai.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pegawai.url(options),
    method: 'head',
})
const shift = {
    absensi: Object.assign(absensi, absensi933943),
pegawai: Object.assign(pegawai, pegawai998d8c),
}

export default shift
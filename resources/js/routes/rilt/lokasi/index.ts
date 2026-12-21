import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import absensi933943 from './absensi'
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saya
 * @see [unknown]:0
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
 * @see [unknown]:0
 * @route '/rilt/lokasi-saya'
 */
saya.url = (options?: RouteQueryOptions) => {
    return saya.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saya
 * @see [unknown]:0
 * @route '/rilt/lokasi-saya'
 */
saya.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: saya.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saya
 * @see [unknown]:0
 * @route '/rilt/lokasi-saya'
 */
saya.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: saya.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absensi
 * @see [unknown]:0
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
 * @see [unknown]:0
 * @route '/rilt/lokasi-absensi'
 */
absensi.url = (options?: RouteQueryOptions) => {
    return absensi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absensi
 * @see [unknown]:0
 * @route '/rilt/lokasi-absensi'
 */
absensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: absensi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absensi
 * @see [unknown]:0
 * @route '/rilt/lokasi-absensi'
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
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::lokasiPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:24
 * @route '/rilt/lokasi-pegawai'
 */
export const lokasiPegawai = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lokasiPegawai.url(options),
    method: 'get',
})

lokasiPegawai.definition = {
    methods: ["get","head"],
    url: '/rilt/lokasi-pegawai',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::lokasiPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:24
 * @route '/rilt/lokasi-pegawai'
 */
lokasiPegawai.url = (options?: RouteQueryOptions) => {
    return lokasiPegawai.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::lokasiPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:24
 * @route '/rilt/lokasi-pegawai'
 */
lokasiPegawai.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lokasiPegawai.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::lokasiPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:24
 * @route '/rilt/lokasi-pegawai'
 */
lokasiPegawai.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: lokasiPegawai.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::lembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:15
 * @route '/rilt/lembur-index'
 */
export const lembur = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lembur.url(options),
    method: 'get',
})

lembur.definition = {
    methods: ["get","head"],
    url: '/rilt/lembur-index',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::lembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:15
 * @route '/rilt/lembur-index'
 */
lembur.url = (options?: RouteQueryOptions) => {
    return lembur.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::lembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:15
 * @route '/rilt/lembur-index'
 */
lembur.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lembur.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::lembur
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:15
 * @route '/rilt/lembur-index'
 */
lembur.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: lembur.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::cuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:33
 * @route '/rilt/lokasi-index'
 */
export const cuti = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cuti.url(options),
    method: 'get',
})

cuti.definition = {
    methods: ["get","head"],
    url: '/rilt/lokasi-index',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::cuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:33
 * @route '/rilt/lokasi-index'
 */
cuti.url = (options?: RouteQueryOptions) => {
    return cuti.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::cuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:33
 * @route '/rilt/lokasi-index'
 */
cuti.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cuti.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::cuti
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:33
 * @route '/rilt/lokasi-index'
 */
cuti.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cuti.url(options),
    method: 'head',
})
const AbsensiExtraRiltController = { lokasiPegawai, lembur, cuti }

export default AbsensiExtraRiltController
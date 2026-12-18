import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\JadwalOperasiController::jadwal_operasi_rs
 * @see app/Http/Controllers/JadwalOperasiController.php:11
 * @route '/api/antrian/jadwaloperasi'
 */
export const jadwal_operasi_rs = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: jadwal_operasi_rs.url(options),
    method: 'post',
})

jadwal_operasi_rs.definition = {
    methods: ["post"],
    url: '/api/antrian/jadwaloperasi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\JadwalOperasiController::jadwal_operasi_rs
 * @see app/Http/Controllers/JadwalOperasiController.php:11
 * @route '/api/antrian/jadwaloperasi'
 */
jadwal_operasi_rs.url = (options?: RouteQueryOptions) => {
    return jadwal_operasi_rs.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\JadwalOperasiController::jadwal_operasi_rs
 * @see app/Http/Controllers/JadwalOperasiController.php:11
 * @route '/api/antrian/jadwaloperasi'
 */
jadwal_operasi_rs.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: jadwal_operasi_rs.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\JadwalOperasiController::jadwal_operasi_pasien
 * @see app/Http/Controllers/JadwalOperasiController.php:51
 * @route '/api/antrian/jadwaloperasipasien'
 */
export const jadwal_operasi_pasien = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: jadwal_operasi_pasien.url(options),
    method: 'post',
})

jadwal_operasi_pasien.definition = {
    methods: ["post"],
    url: '/api/antrian/jadwaloperasipasien',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\JadwalOperasiController::jadwal_operasi_pasien
 * @see app/Http/Controllers/JadwalOperasiController.php:51
 * @route '/api/antrian/jadwaloperasipasien'
 */
jadwal_operasi_pasien.url = (options?: RouteQueryOptions) => {
    return jadwal_operasi_pasien.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\JadwalOperasiController::jadwal_operasi_pasien
 * @see app/Http/Controllers/JadwalOperasiController.php:51
 * @route '/api/antrian/jadwaloperasipasien'
 */
jadwal_operasi_pasien.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: jadwal_operasi_pasien.url(options),
    method: 'post',
})
const JadwalOperasiController = { jadwal_operasi_rs, jadwal_operasi_pasien }

export default JadwalOperasiController
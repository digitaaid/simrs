import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
import pasienF8cf54 from './pasien'
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::pasien
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:176
 * @route '/rilt/rajal/pendaftaran/api/pasien'
 */
export const pasien = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pasien.url(options),
    method: 'get',
})

pasien.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pendaftaran/api/pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::pasien
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:176
 * @route '/rilt/rajal/pendaftaran/api/pasien'
 */
pasien.url = (options?: RouteQueryOptions) => {
    return pasien.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::pasien
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:176
 * @route '/rilt/rajal/pendaftaran/api/pasien'
 */
pasien.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pasien.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::pasien
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:176
 * @route '/rilt/rajal/pendaftaran/api/pasien'
 */
pasien.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pasien.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::jadwalKuota
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:252
 * @route '/rilt/rajal/pendaftaran/api/jadwal-kuota'
 */
export const jadwalKuota = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: jadwalKuota.url(options),
    method: 'get',
})

jadwalKuota.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pendaftaran/api/jadwal-kuota',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::jadwalKuota
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:252
 * @route '/rilt/rajal/pendaftaran/api/jadwal-kuota'
 */
jadwalKuota.url = (options?: RouteQueryOptions) => {
    return jadwalKuota.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::jadwalKuota
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:252
 * @route '/rilt/rajal/pendaftaran/api/jadwal-kuota'
 */
jadwalKuota.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: jadwalKuota.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::jadwalKuota
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:252
 * @route '/rilt/rajal/pendaftaran/api/jadwal-kuota'
 */
jadwalKuota.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: jadwalKuota.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::diagnosa
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:271
 * @route '/rilt/rajal/pendaftaran/api/diagnosa'
 */
export const diagnosa = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: diagnosa.url(options),
    method: 'get',
})

diagnosa.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pendaftaran/api/diagnosa',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::diagnosa
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:271
 * @route '/rilt/rajal/pendaftaran/api/diagnosa'
 */
diagnosa.url = (options?: RouteQueryOptions) => {
    return diagnosa.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::diagnosa
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:271
 * @route '/rilt/rajal/pendaftaran/api/diagnosa'
 */
diagnosa.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: diagnosa.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::diagnosa
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:271
 * @route '/rilt/rajal/pendaftaran/api/diagnosa'
 */
diagnosa.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: diagnosa.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::rujukan
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:300
 * @route '/rilt/rajal/pendaftaran/api/rujukan'
 */
export const rujukan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rujukan.url(options),
    method: 'get',
})

rujukan.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pendaftaran/api/rujukan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::rujukan
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:300
 * @route '/rilt/rajal/pendaftaran/api/rujukan'
 */
rujukan.url = (options?: RouteQueryOptions) => {
    return rujukan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::rujukan
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:300
 * @route '/rilt/rajal/pendaftaran/api/rujukan'
 */
rujukan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rujukan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::rujukan
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:300
 * @route '/rilt/rajal/pendaftaran/api/rujukan'
 */
rujukan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rujukan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::suratKontrol
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:343
 * @route '/rilt/rajal/pendaftaran/api/surat-kontrol'
 */
export const suratKontrol = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: suratKontrol.url(options),
    method: 'get',
})

suratKontrol.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pendaftaran/api/surat-kontrol',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::suratKontrol
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:343
 * @route '/rilt/rajal/pendaftaran/api/surat-kontrol'
 */
suratKontrol.url = (options?: RouteQueryOptions) => {
    return suratKontrol.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::suratKontrol
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:343
 * @route '/rilt/rajal/pendaftaran/api/surat-kontrol'
 */
suratKontrol.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: suratKontrol.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::suratKontrol
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:343
 * @route '/rilt/rajal/pendaftaran/api/surat-kontrol'
 */
suratKontrol.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: suratKontrol.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::pesertaBpjs
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:389
 * @route '/rilt/rajal/pendaftaran/api/peserta-bpjs'
 */
export const pesertaBpjs = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pesertaBpjs.url(options),
    method: 'get',
})

pesertaBpjs.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pendaftaran/api/peserta-bpjs',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::pesertaBpjs
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:389
 * @route '/rilt/rajal/pendaftaran/api/peserta-bpjs'
 */
pesertaBpjs.url = (options?: RouteQueryOptions) => {
    return pesertaBpjs.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::pesertaBpjs
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:389
 * @route '/rilt/rajal/pendaftaran/api/peserta-bpjs'
 */
pesertaBpjs.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pesertaBpjs.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::pesertaBpjs
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:389
 * @route '/rilt/rajal/pendaftaran/api/peserta-bpjs'
 */
pesertaBpjs.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pesertaBpjs.url(options),
    method: 'head',
})
const api = {
    pasien: Object.assign(pasien, pasienF8cf54),
jadwalKuota: Object.assign(jadwalKuota, jadwalKuota),
diagnosa: Object.assign(diagnosa, diagnosa),
rujukan: Object.assign(rujukan, rujukan),
suratKontrol: Object.assign(suratKontrol, suratKontrol),
pesertaBpjs: Object.assign(pesertaBpjs, pesertaBpjs),
}

export default api
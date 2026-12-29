import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::cari
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:203
 * @route '/rilt/anjunganantrian/mandiri/cari'
 */
export const cari = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cari.url(options),
    method: 'post',
})

cari.definition = {
    methods: ["post"],
    url: '/rilt/anjunganantrian/mandiri/cari',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::cari
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:203
 * @route '/rilt/anjunganantrian/mandiri/cari'
 */
cari.url = (options?: RouteQueryOptions) => {
    return cari.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::cari
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:203
 * @route '/rilt/anjunganantrian/mandiri/cari'
 */
cari.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cari.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::jadwal
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:335
 * @route '/rilt/anjunganantrian/mandiri/jadwal'
 */
export const jadwal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: jadwal.url(options),
    method: 'get',
})

jadwal.definition = {
    methods: ["get","head"],
    url: '/rilt/anjunganantrian/mandiri/jadwal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::jadwal
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:335
 * @route '/rilt/anjunganantrian/mandiri/jadwal'
 */
jadwal.url = (options?: RouteQueryOptions) => {
    return jadwal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::jadwal
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:335
 * @route '/rilt/anjunganantrian/mandiri/jadwal'
 */
jadwal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: jadwal.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::jadwal
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:335
 * @route '/rilt/anjunganantrian/mandiri/jadwal'
 */
jadwal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: jadwal.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::daftar
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:353
 * @route '/rilt/anjunganantrian/mandiri/daftar'
 */
export const daftar = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: daftar.url(options),
    method: 'post',
})

daftar.definition = {
    methods: ["post"],
    url: '/rilt/anjunganantrian/mandiri/daftar',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::daftar
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:353
 * @route '/rilt/anjunganantrian/mandiri/daftar'
 */
daftar.url = (options?: RouteQueryOptions) => {
    return daftar.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::daftar
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:353
 * @route '/rilt/anjunganantrian/mandiri/daftar'
 */
daftar.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: daftar.url(options),
    method: 'post',
})
const mandiri = {
    cari: Object.assign(cari, cari),
jadwal: Object.assign(jadwal, jadwal),
daftar: Object.assign(daftar, daftar),
}

export default mandiri
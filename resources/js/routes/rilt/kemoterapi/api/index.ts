import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::kunjungan
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:233
 * @route '/rilt/kemoterapi/api/kunjungan'
 */
export const kunjungan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kunjungan.url(options),
    method: 'get',
})

kunjungan.definition = {
    methods: ["get","head"],
    url: '/rilt/kemoterapi/api/kunjungan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::kunjungan
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:233
 * @route '/rilt/kemoterapi/api/kunjungan'
 */
kunjungan.url = (options?: RouteQueryOptions) => {
    return kunjungan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::kunjungan
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:233
 * @route '/rilt/kemoterapi/api/kunjungan'
 */
kunjungan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kunjungan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::kunjungan
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:233
 * @route '/rilt/kemoterapi/api/kunjungan'
 */
kunjungan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: kunjungan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::pasien
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:263
 * @route '/rilt/kemoterapi/api/pasien'
 */
export const pasien = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pasien.url(options),
    method: 'get',
})

pasien.definition = {
    methods: ["get","head"],
    url: '/rilt/kemoterapi/api/pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::pasien
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:263
 * @route '/rilt/kemoterapi/api/pasien'
 */
pasien.url = (options?: RouteQueryOptions) => {
    return pasien.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::pasien
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:263
 * @route '/rilt/kemoterapi/api/pasien'
 */
pasien.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pasien.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::pasien
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:263
 * @route '/rilt/kemoterapi/api/pasien'
 */
pasien.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pasien.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::icd10
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:280
 * @route '/rilt/kemoterapi/api/icd10'
 */
export const icd10 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: icd10.url(options),
    method: 'get',
})

icd10.definition = {
    methods: ["get","head"],
    url: '/rilt/kemoterapi/api/icd10',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::icd10
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:280
 * @route '/rilt/kemoterapi/api/icd10'
 */
icd10.url = (options?: RouteQueryOptions) => {
    return icd10.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::icd10
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:280
 * @route '/rilt/kemoterapi/api/icd10'
 */
icd10.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: icd10.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::icd10
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:280
 * @route '/rilt/kemoterapi/api/icd10'
 */
icd10.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: icd10.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::obat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:306
 * @route '/rilt/kemoterapi/api/obat'
 */
export const obat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: obat.url(options),
    method: 'get',
})

obat.definition = {
    methods: ["get","head"],
    url: '/rilt/kemoterapi/api/obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::obat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:306
 * @route '/rilt/kemoterapi/api/obat'
 */
obat.url = (options?: RouteQueryOptions) => {
    return obat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::obat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:306
 * @route '/rilt/kemoterapi/api/obat'
 */
obat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: obat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::obat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:306
 * @route '/rilt/kemoterapi/api/obat'
 */
obat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: obat.url(options),
    method: 'head',
})
const api = {
    kunjungan: Object.assign(kunjungan, kunjungan),
pasien: Object.assign(pasien, pasien),
icd10: Object.assign(icd10, icd10),
obat: Object.assign(obat, obat),
}

export default api
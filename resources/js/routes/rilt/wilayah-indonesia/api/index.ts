import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kabupaten
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:28
 * @route '/rilt/wilayah-indonesia/api/kabupaten'
 */
export const kabupaten = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kabupaten.url(options),
    method: 'get',
})

kabupaten.definition = {
    methods: ["get","head"],
    url: '/rilt/wilayah-indonesia/api/kabupaten',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kabupaten
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:28
 * @route '/rilt/wilayah-indonesia/api/kabupaten'
 */
kabupaten.url = (options?: RouteQueryOptions) => {
    return kabupaten.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kabupaten
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:28
 * @route '/rilt/wilayah-indonesia/api/kabupaten'
 */
kabupaten.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kabupaten.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kabupaten
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:28
 * @route '/rilt/wilayah-indonesia/api/kabupaten'
 */
kabupaten.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: kabupaten.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kecamatan
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:42
 * @route '/rilt/wilayah-indonesia/api/kecamatan'
 */
export const kecamatan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kecamatan.url(options),
    method: 'get',
})

kecamatan.definition = {
    methods: ["get","head"],
    url: '/rilt/wilayah-indonesia/api/kecamatan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kecamatan
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:42
 * @route '/rilt/wilayah-indonesia/api/kecamatan'
 */
kecamatan.url = (options?: RouteQueryOptions) => {
    return kecamatan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kecamatan
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:42
 * @route '/rilt/wilayah-indonesia/api/kecamatan'
 */
kecamatan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kecamatan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kecamatan
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:42
 * @route '/rilt/wilayah-indonesia/api/kecamatan'
 */
kecamatan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: kecamatan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kelurahan
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:56
 * @route '/rilt/wilayah-indonesia/api/kelurahan'
 */
export const kelurahan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kelurahan.url(options),
    method: 'get',
})

kelurahan.definition = {
    methods: ["get","head"],
    url: '/rilt/wilayah-indonesia/api/kelurahan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kelurahan
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:56
 * @route '/rilt/wilayah-indonesia/api/kelurahan'
 */
kelurahan.url = (options?: RouteQueryOptions) => {
    return kelurahan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kelurahan
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:56
 * @route '/rilt/wilayah-indonesia/api/kelurahan'
 */
kelurahan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kelurahan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kelurahan
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:56
 * @route '/rilt/wilayah-indonesia/api/kelurahan'
 */
kelurahan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: kelurahan.url(options),
    method: 'head',
})
const api = {
    kabupaten: Object.assign(kabupaten, kabupaten),
kecamatan: Object.assign(kecamatan, kecamatan),
kelurahan: Object.assign(kelurahan, kelurahan),
}

export default api
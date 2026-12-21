import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::index
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:19
 * @route '/rilt/wilayah-indonesia'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/wilayah-indonesia',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::index
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:19
 * @route '/rilt/wilayah-indonesia'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::index
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:19
 * @route '/rilt/wilayah-indonesia'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::index
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:19
 * @route '/rilt/wilayah-indonesia'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kabupatens
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:28
 * @route '/rilt/wilayah-indonesia/api/kabupaten'
 */
export const kabupatens = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kabupatens.url(options),
    method: 'get',
})

kabupatens.definition = {
    methods: ["get","head"],
    url: '/rilt/wilayah-indonesia/api/kabupaten',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kabupatens
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:28
 * @route '/rilt/wilayah-indonesia/api/kabupaten'
 */
kabupatens.url = (options?: RouteQueryOptions) => {
    return kabupatens.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kabupatens
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:28
 * @route '/rilt/wilayah-indonesia/api/kabupaten'
 */
kabupatens.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kabupatens.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kabupatens
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:28
 * @route '/rilt/wilayah-indonesia/api/kabupaten'
 */
kabupatens.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: kabupatens.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kecamatans
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:42
 * @route '/rilt/wilayah-indonesia/api/kecamatan'
 */
export const kecamatans = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kecamatans.url(options),
    method: 'get',
})

kecamatans.definition = {
    methods: ["get","head"],
    url: '/rilt/wilayah-indonesia/api/kecamatan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kecamatans
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:42
 * @route '/rilt/wilayah-indonesia/api/kecamatan'
 */
kecamatans.url = (options?: RouteQueryOptions) => {
    return kecamatans.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kecamatans
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:42
 * @route '/rilt/wilayah-indonesia/api/kecamatan'
 */
kecamatans.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kecamatans.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kecamatans
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:42
 * @route '/rilt/wilayah-indonesia/api/kecamatan'
 */
kecamatans.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: kecamatans.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kelurahans
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:56
 * @route '/rilt/wilayah-indonesia/api/kelurahan'
 */
export const kelurahans = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kelurahans.url(options),
    method: 'get',
})

kelurahans.definition = {
    methods: ["get","head"],
    url: '/rilt/wilayah-indonesia/api/kelurahan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kelurahans
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:56
 * @route '/rilt/wilayah-indonesia/api/kelurahan'
 */
kelurahans.url = (options?: RouteQueryOptions) => {
    return kelurahans.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kelurahans
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:56
 * @route '/rilt/wilayah-indonesia/api/kelurahan'
 */
kelurahans.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kelurahans.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::kelurahans
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:56
 * @route '/rilt/wilayah-indonesia/api/kelurahan'
 */
kelurahans.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: kelurahans.url(options),
    method: 'head',
})
const WilayahIndonesiaRiltController = { index, kabupatens, kecamatans, kelurahans }

export default WilayahIndonesiaRiltController
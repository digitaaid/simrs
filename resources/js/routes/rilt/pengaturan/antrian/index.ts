import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::index
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:478
 * @route '/rilt/bpjs/antrian/pengaturan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/pengaturan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::index
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:478
 * @route '/rilt/bpjs/antrian/pengaturan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::index
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:478
 * @route '/rilt/bpjs/antrian/pengaturan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::index
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:478
 * @route '/rilt/bpjs/antrian/pengaturan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:497
 * @route '/rilt/bpjs/antrian/pengaturan'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/rilt/bpjs/antrian/pengaturan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:497
 * @route '/rilt/bpjs/antrian/pengaturan'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:497
 * @route '/rilt/bpjs/antrian/pengaturan'
 */
update.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:531
 * @route '/rilt/bpjs/antrian/pengaturan/test-koneksi'
 */
export const testKoneksi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

testKoneksi.definition = {
    methods: ["post"],
    url: '/rilt/bpjs/antrian/pengaturan/test-koneksi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:531
 * @route '/rilt/bpjs/antrian/pengaturan/test-koneksi'
 */
testKoneksi.url = (options?: RouteQueryOptions) => {
    return testKoneksi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:531
 * @route '/rilt/bpjs/antrian/pengaturan/test-koneksi'
 */
testKoneksi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})
const antrian = {
    index: Object.assign(index, index),
update: Object.assign(update, update),
testKoneksi: Object.assign(testKoneksi, testKoneksi),
}

export default antrian
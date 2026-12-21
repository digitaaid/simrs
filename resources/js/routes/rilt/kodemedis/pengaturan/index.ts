import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::index
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:266
 * @route '/rilt/kodemedis/pengaturan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/kodemedis/pengaturan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::index
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:266
 * @route '/rilt/kodemedis/pengaturan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::index
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:266
 * @route '/rilt/kodemedis/pengaturan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::index
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:266
 * @route '/rilt/kodemedis/pengaturan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::update
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:285
 * @route '/rilt/kodemedis/pengaturan'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/rilt/kodemedis/pengaturan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::update
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:285
 * @route '/rilt/kodemedis/pengaturan'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::update
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:285
 * @route '/rilt/kodemedis/pengaturan'
 */
update.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:320
 * @route '/rilt/kodemedis/pengaturan/test-koneksi'
 */
export const testKoneksi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

testKoneksi.definition = {
    methods: ["post"],
    url: '/rilt/kodemedis/pengaturan/test-koneksi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:320
 * @route '/rilt/kodemedis/pengaturan/test-koneksi'
 */
testKoneksi.url = (options?: RouteQueryOptions) => {
    return testKoneksi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:320
 * @route '/rilt/kodemedis/pengaturan/test-koneksi'
 */
testKoneksi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})
const pengaturan = {
    index: Object.assign(index, index),
update: Object.assign(update, update),
testKoneksi: Object.assign(testKoneksi, testKoneksi),
}

export default pengaturan
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\InacbgRiltController::store
 * @see app/Http/Controllers/Rilt/InacbgRiltController.php:40
 * @route '/rilt/inacbg/token'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/rilt/inacbg/token',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\InacbgRiltController::store
 * @see app/Http/Controllers/Rilt/InacbgRiltController.php:40
 * @route '/rilt/inacbg/token'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\InacbgRiltController::store
 * @see app/Http/Controllers/Rilt/InacbgRiltController.php:40
 * @route '/rilt/inacbg/token'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\InacbgRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/InacbgRiltController.php:69
 * @route '/rilt/inacbg/token/test-koneksi'
 */
export const testKoneksi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

testKoneksi.definition = {
    methods: ["post"],
    url: '/rilt/inacbg/token/test-koneksi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\InacbgRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/InacbgRiltController.php:69
 * @route '/rilt/inacbg/token/test-koneksi'
 */
testKoneksi.url = (options?: RouteQueryOptions) => {
    return testKoneksi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\InacbgRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/InacbgRiltController.php:69
 * @route '/rilt/inacbg/token/test-koneksi'
 */
testKoneksi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})
const token = {
    store: Object.assign(store, store),
testKoneksi: Object.assign(testKoneksi, testKoneksi),
}

export default token
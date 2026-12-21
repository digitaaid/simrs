import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\InacbgRiltController::token
 * @see app/Http/Controllers/Rilt/InacbgRiltController.php:19
 * @route '/rilt/inacbg/token'
 */
export const token = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: token.url(options),
    method: 'get',
})

token.definition = {
    methods: ["get","head"],
    url: '/rilt/inacbg/token',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\InacbgRiltController::token
 * @see app/Http/Controllers/Rilt/InacbgRiltController.php:19
 * @route '/rilt/inacbg/token'
 */
token.url = (options?: RouteQueryOptions) => {
    return token.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\InacbgRiltController::token
 * @see app/Http/Controllers/Rilt/InacbgRiltController.php:19
 * @route '/rilt/inacbg/token'
 */
token.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: token.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\InacbgRiltController::token
 * @see app/Http/Controllers/Rilt/InacbgRiltController.php:19
 * @route '/rilt/inacbg/token'
 */
token.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: token.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\InacbgRiltController::storePengaturan
 * @see app/Http/Controllers/Rilt/InacbgRiltController.php:40
 * @route '/rilt/inacbg/token'
 */
export const storePengaturan = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storePengaturan.url(options),
    method: 'post',
})

storePengaturan.definition = {
    methods: ["post"],
    url: '/rilt/inacbg/token',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\InacbgRiltController::storePengaturan
 * @see app/Http/Controllers/Rilt/InacbgRiltController.php:40
 * @route '/rilt/inacbg/token'
 */
storePengaturan.url = (options?: RouteQueryOptions) => {
    return storePengaturan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\InacbgRiltController::storePengaturan
 * @see app/Http/Controllers/Rilt/InacbgRiltController.php:40
 * @route '/rilt/inacbg/token'
 */
storePengaturan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storePengaturan.url(options),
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
const InacbgRiltController = { token, storePengaturan, testKoneksi }

export default InacbgRiltController
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\TerminologiController::index
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/terminologi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::index
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::index
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\TerminologiController::index
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::testKoneksi
 * @see app/Http/Controllers/Rilt/TerminologiController.php:26
 * @route '/rilt/terminologi/test-koneksi'
 */
export const testKoneksi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

testKoneksi.definition = {
    methods: ["post"],
    url: '/rilt/terminologi/test-koneksi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::testKoneksi
 * @see app/Http/Controllers/Rilt/TerminologiController.php:26
 * @route '/rilt/terminologi/test-koneksi'
 */
testKoneksi.url = (options?: RouteQueryOptions) => {
    return testKoneksi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::testKoneksi
 * @see app/Http/Controllers/Rilt/TerminologiController.php:26
 * @route '/rilt/terminologi/test-koneksi'
 */
testKoneksi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::search
 * @see app/Http/Controllers/Rilt/TerminologiController.php:44
 * @route '/rilt/terminologi/search'
 */
export const search = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: search.url(options),
    method: 'post',
})

search.definition = {
    methods: ["post"],
    url: '/rilt/terminologi/search',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::search
 * @see app/Http/Controllers/Rilt/TerminologiController.php:44
 * @route '/rilt/terminologi/search'
 */
search.url = (options?: RouteQueryOptions) => {
    return search.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::search
 * @see app/Http/Controllers/Rilt/TerminologiController.php:44
 * @route '/rilt/terminologi/search'
 */
search.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: search.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::lookup
 * @see app/Http/Controllers/Rilt/TerminologiController.php:92
 * @route '/rilt/terminologi/lookup'
 */
export const lookup = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookup.url(options),
    method: 'post',
})

lookup.definition = {
    methods: ["post"],
    url: '/rilt/terminologi/lookup',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::lookup
 * @see app/Http/Controllers/Rilt/TerminologiController.php:92
 * @route '/rilt/terminologi/lookup'
 */
lookup.url = (options?: RouteQueryOptions) => {
    return lookup.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::lookup
 * @see app/Http/Controllers/Rilt/TerminologiController.php:92
 * @route '/rilt/terminologi/lookup'
 */
lookup.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookup.url(options),
    method: 'post',
})
const terminologi = {
    index: Object.assign(index, index),
testKoneksi: Object.assign(testKoneksi, testKoneksi),
search: Object.assign(search, search),
lookup: Object.assign(lookup, lookup),
}

export default terminologi
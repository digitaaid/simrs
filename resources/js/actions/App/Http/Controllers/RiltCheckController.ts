import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\RiltCheckController::index
 * @see app/Http/Controllers/RiltCheckController.php:19
 * @route '/rilt/check'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/check',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RiltCheckController::index
 * @see app/Http/Controllers/RiltCheckController.php:19
 * @route '/rilt/check'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\RiltCheckController::index
 * @see app/Http/Controllers/RiltCheckController.php:19
 * @route '/rilt/check'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RiltCheckController::index
 * @see app/Http/Controllers/RiltCheckController.php:19
 * @route '/rilt/check'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RiltCheckController::store
 * @see app/Http/Controllers/RiltCheckController.php:61
 * @route '/rilt/check'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/rilt/check',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\RiltCheckController::store
 * @see app/Http/Controllers/RiltCheckController.php:61
 * @route '/rilt/check'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\RiltCheckController::store
 * @see app/Http/Controllers/RiltCheckController.php:61
 * @route '/rilt/check'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})
const RiltCheckController = { index, store }

export default RiltCheckController
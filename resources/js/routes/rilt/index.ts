import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
import check4ef2d3 from './check'
/**
 * @see routes/web.php:421
 * @route '/rilt'
 */
export const welcome = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: welcome.url(options),
    method: 'get',
})

welcome.definition = {
    methods: ["get","head"],
    url: '/rilt',
} satisfies RouteDefinition<["get","head"]>

/**
 * @see routes/web.php:421
 * @route '/rilt'
 */
welcome.url = (options?: RouteQueryOptions) => {
    return welcome.definition.url + queryParams(options)
}

/**
 * @see routes/web.php:421
 * @route '/rilt'
 */
welcome.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: welcome.url(options),
    method: 'get',
})
/**
 * @see routes/web.php:421
 * @route '/rilt'
 */
welcome.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: welcome.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RiltCheckController::check
 * @see app/Http/Controllers/RiltCheckController.php:19
 * @route '/rilt/check'
 */
export const check = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: check.url(options),
    method: 'get',
})

check.definition = {
    methods: ["get","head"],
    url: '/rilt/check',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RiltCheckController::check
 * @see app/Http/Controllers/RiltCheckController.php:19
 * @route '/rilt/check'
 */
check.url = (options?: RouteQueryOptions) => {
    return check.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\RiltCheckController::check
 * @see app/Http/Controllers/RiltCheckController.php:19
 * @route '/rilt/check'
 */
check.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: check.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RiltCheckController::check
 * @see app/Http/Controllers/RiltCheckController.php:19
 * @route '/rilt/check'
 */
check.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: check.url(options),
    method: 'head',
})
const rilt = {
    welcome: Object.assign(welcome, welcome),
check: Object.assign(check, check4ef2d3),
}

export default rilt
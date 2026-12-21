import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import token0f65b5 from './token'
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
const inacbg = {
    token: Object.assign(token, token0f65b5),
}

export default inacbg
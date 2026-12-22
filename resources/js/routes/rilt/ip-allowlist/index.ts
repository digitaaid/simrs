import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Admin\IpAllowlistController::index
 * @see app/Http/Controllers/Rilt/Admin/IpAllowlistController.php:16
 * @route '/ip-allowlist'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/ip-allowlist',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\IpAllowlistController::index
 * @see app/Http/Controllers/Rilt/Admin/IpAllowlistController.php:16
 * @route '/ip-allowlist'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\IpAllowlistController::index
 * @see app/Http/Controllers/Rilt/Admin/IpAllowlistController.php:16
 * @route '/ip-allowlist'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\IpAllowlistController::index
 * @see app/Http/Controllers/Rilt/Admin/IpAllowlistController.php:16
 * @route '/ip-allowlist'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const ipAllowlist = {
    index: Object.assign(index, index),
}

export default ipAllowlist
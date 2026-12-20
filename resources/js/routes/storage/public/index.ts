import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\PublicStorageController::__invoke
 * @see app/Http/Controllers/PublicStorageController.php:16
 * @route '/storage/{path}'
 */
export const fallback = (args: { path: string | number } | [path: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: fallback.url(args, options),
    method: 'get',
})

fallback.definition = {
    methods: ["get","head"],
    url: '/storage/{path}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\PublicStorageController::__invoke
 * @see app/Http/Controllers/PublicStorageController.php:16
 * @route '/storage/{path}'
 */
fallback.url = (args: { path: string | number } | [path: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { path: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    path: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        path: args.path,
                }

    return fallback.definition.url
            .replace('{path}', parsedArgs.path.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\PublicStorageController::__invoke
 * @see app/Http/Controllers/PublicStorageController.php:16
 * @route '/storage/{path}'
 */
fallback.get = (args: { path: string | number } | [path: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: fallback.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\PublicStorageController::__invoke
 * @see app/Http/Controllers/PublicStorageController.php:16
 * @route '/storage/{path}'
 */
fallback.head = (args: { path: string | number } | [path: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: fallback.url(args, options),
    method: 'head',
})
const publicMethod = {
    fallback: Object.assign(fallback, fallback),
}

export default publicMethod
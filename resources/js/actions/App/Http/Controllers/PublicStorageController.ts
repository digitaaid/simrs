import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\PublicStorageController::__invoke
 * @see app/Http/Controllers/PublicStorageController.php:16
 * @route '/storage/{path}'
 */
const PublicStorageController = (args: { path: string | number } | [path: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PublicStorageController.url(args, options),
    method: 'get',
})

PublicStorageController.definition = {
    methods: ["get","head"],
    url: '/storage/{path}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\PublicStorageController::__invoke
 * @see app/Http/Controllers/PublicStorageController.php:16
 * @route '/storage/{path}'
 */
PublicStorageController.url = (args: { path: string | number } | [path: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return PublicStorageController.definition.url
            .replace('{path}', parsedArgs.path.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\PublicStorageController::__invoke
 * @see app/Http/Controllers/PublicStorageController.php:16
 * @route '/storage/{path}'
 */
PublicStorageController.get = (args: { path: string | number } | [path: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PublicStorageController.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\PublicStorageController::__invoke
 * @see app/Http/Controllers/PublicStorageController.php:16
 * @route '/storage/{path}'
 */
PublicStorageController.head = (args: { path: string | number } | [path: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PublicStorageController.url(args, options),
    method: 'head',
})
export default PublicStorageController
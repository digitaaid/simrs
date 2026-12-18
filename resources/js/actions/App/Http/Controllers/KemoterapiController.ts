import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\KemoterapiController::print
 * @see app/Http/Controllers/KemoterapiController.php:10
 * @route '/kemoterapi/print/{kode}'
 */
export const print = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(args, options),
    method: 'get',
})

print.definition = {
    methods: ["get","head"],
    url: '/kemoterapi/print/{kode}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\KemoterapiController::print
 * @see app/Http/Controllers/KemoterapiController.php:10
 * @route '/kemoterapi/print/{kode}'
 */
print.url = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kode: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kode: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kode: args.kode,
                }

    return print.definition.url
            .replace('{kode}', parsedArgs.kode.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\KemoterapiController::print
 * @see app/Http/Controllers/KemoterapiController.php:10
 * @route '/kemoterapi/print/{kode}'
 */
print.get = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\KemoterapiController::print
 * @see app/Http/Controllers/KemoterapiController.php:10
 * @route '/kemoterapi/print/{kode}'
 */
print.head = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print.url(args, options),
    method: 'head',
})
const KemoterapiController = { print }

export default KemoterapiController
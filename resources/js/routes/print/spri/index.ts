import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\RekamMedisController::ranap
 * @see app/Http/Controllers/RekamMedisController.php:524
 * @route '/ranap/spri/print/{id}'
 */
export const ranap = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(args, options),
    method: 'get',
})

ranap.definition = {
    methods: ["get","head"],
    url: '/ranap/spri/print/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::ranap
 * @see app/Http/Controllers/RekamMedisController.php:524
 * @route '/ranap/spri/print/{id}'
 */
ranap.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return ranap.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::ranap
 * @see app/Http/Controllers/RekamMedisController.php:524
 * @route '/ranap/spri/print/{id}'
 */
ranap.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::ranap
 * @see app/Http/Controllers/RekamMedisController.php:524
 * @route '/ranap/spri/print/{id}'
 */
ranap.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ranap.url(args, options),
    method: 'head',
})
const spri = {
    ranap: Object.assign(ranap, ranap),
}

export default spri
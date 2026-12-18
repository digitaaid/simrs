import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\RekamMedisController::rajal
 * @see app/Http/Controllers/RekamMedisController.php:271
 * @route '/rajal/asesmen-medis/print/{kodebooking}'
 */
export const rajal = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(args, options),
    method: 'get',
})

rajal.definition = {
    methods: ["get","head"],
    url: '/rajal/asesmen-medis/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::rajal
 * @see app/Http/Controllers/RekamMedisController.php:271
 * @route '/rajal/asesmen-medis/print/{kodebooking}'
 */
rajal.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return rajal.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::rajal
 * @see app/Http/Controllers/RekamMedisController.php:271
 * @route '/rajal/asesmen-medis/print/{kodebooking}'
 */
rajal.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::rajal
 * @see app/Http/Controllers/RekamMedisController.php:271
 * @route '/rajal/asesmen-medis/print/{kodebooking}'
 */
rajal.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajal.url(args, options),
    method: 'head',
})
const medis = {
    rajal: Object.assign(rajal, rajal),
}

export default medis
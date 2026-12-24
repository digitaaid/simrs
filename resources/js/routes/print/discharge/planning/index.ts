import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\RekamMedisController::igd
 * @see app/Http/Controllers/RekamMedisController.php:436
 * @route '/igd/discharge-planning/print/{kodebooking}'
 */
export const igd = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(args, options),
    method: 'get',
})

igd.definition = {
    methods: ["get","head"],
    url: '/igd/discharge-planning/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::igd
 * @see app/Http/Controllers/RekamMedisController.php:436
 * @route '/igd/discharge-planning/print/{kodebooking}'
 */
igd.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return igd.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::igd
 * @see app/Http/Controllers/RekamMedisController.php:436
 * @route '/igd/discharge-planning/print/{kodebooking}'
 */
igd.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::igd
 * @see app/Http/Controllers/RekamMedisController.php:436
 * @route '/igd/discharge-planning/print/{kodebooking}'
 */
igd.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: igd.url(args, options),
    method: 'head',
})
const planning = {
    igd: Object.assign(igd, igd),
}

export default planning
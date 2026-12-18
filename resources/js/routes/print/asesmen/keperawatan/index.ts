import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\RekamMedisController::igd
 * @see app/Http/Controllers/RekamMedisController.php:231
 * @route '/igd/asesmen-keperawatan/print/{kodebooking}'
 */
export const igd = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(args, options),
    method: 'get',
})

igd.definition = {
    methods: ["get","head"],
    url: '/igd/asesmen-keperawatan/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::igd
 * @see app/Http/Controllers/RekamMedisController.php:231
 * @route '/igd/asesmen-keperawatan/print/{kodebooking}'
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
 * @see app/Http/Controllers/RekamMedisController.php:231
 * @route '/igd/asesmen-keperawatan/print/{kodebooking}'
 */
igd.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::igd
 * @see app/Http/Controllers/RekamMedisController.php:231
 * @route '/igd/asesmen-keperawatan/print/{kodebooking}'
 */
igd.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: igd.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::rajal
 * @see app/Http/Controllers/RekamMedisController.php:253
 * @route '/rajal/asesmen-keperawatan/print/{kodebooking}'
 */
export const rajal = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(args, options),
    method: 'get',
})

rajal.definition = {
    methods: ["get","head"],
    url: '/rajal/asesmen-keperawatan/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::rajal
 * @see app/Http/Controllers/RekamMedisController.php:253
 * @route '/rajal/asesmen-keperawatan/print/{kodebooking}'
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
 * @see app/Http/Controllers/RekamMedisController.php:253
 * @route '/rajal/asesmen-keperawatan/print/{kodebooking}'
 */
rajal.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::rajal
 * @see app/Http/Controllers/RekamMedisController.php:253
 * @route '/rajal/asesmen-keperawatan/print/{kodebooking}'
 */
rajal.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajal.url(args, options),
    method: 'head',
})
const keperawatan = {
    igd: Object.assign(igd, igd),
rajal: Object.assign(rajal, rajal),
}

export default keperawatan
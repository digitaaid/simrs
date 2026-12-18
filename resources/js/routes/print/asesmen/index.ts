import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
import keperawatan from './keperawatan'
import medis from './medis'
/**
* @see \App\Http\Controllers\RekamMedisController::igd
 * @see app/Http/Controllers/RekamMedisController.php:209
 * @route '/igd/asesmen/print/{kodebooking}'
 */
export const igd = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(args, options),
    method: 'get',
})

igd.definition = {
    methods: ["get","head"],
    url: '/igd/asesmen/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::igd
 * @see app/Http/Controllers/RekamMedisController.php:209
 * @route '/igd/asesmen/print/{kodebooking}'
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
 * @see app/Http/Controllers/RekamMedisController.php:209
 * @route '/igd/asesmen/print/{kodebooking}'
 */
igd.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::igd
 * @see app/Http/Controllers/RekamMedisController.php:209
 * @route '/igd/asesmen/print/{kodebooking}'
 */
igd.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: igd.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::ranap
 * @see app/Http/Controllers/RekamMedisController.php:402
 * @route '/ranap/asesmen/print/{kodebooking}'
 */
export const ranap = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(args, options),
    method: 'get',
})

ranap.definition = {
    methods: ["get","head"],
    url: '/ranap/asesmen/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::ranap
 * @see app/Http/Controllers/RekamMedisController.php:402
 * @route '/ranap/asesmen/print/{kodebooking}'
 */
ranap.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return ranap.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::ranap
 * @see app/Http/Controllers/RekamMedisController.php:402
 * @route '/ranap/asesmen/print/{kodebooking}'
 */
ranap.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::ranap
 * @see app/Http/Controllers/RekamMedisController.php:402
 * @route '/ranap/asesmen/print/{kodebooking}'
 */
ranap.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ranap.url(args, options),
    method: 'head',
})
const asesmen = {
    igd: Object.assign(igd, igd),
keperawatan: Object.assign(keperawatan, keperawatan),
medis: Object.assign(medis, medis),
ranap: Object.assign(ranap, ranap),
}

export default asesmen
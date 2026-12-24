import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\RekamMedisController::rajal
 * @see app/Http/Controllers/RekamMedisController.php:309
 * @route '/rajal/berkas/print/{kodebooking}'
 */
export const rajal = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(args, options),
    method: 'get',
})

rajal.definition = {
    methods: ["get","head"],
    url: '/rajal/berkas/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::rajal
 * @see app/Http/Controllers/RekamMedisController.php:309
 * @route '/rajal/berkas/print/{kodebooking}'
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
 * @see app/Http/Controllers/RekamMedisController.php:309
 * @route '/rajal/berkas/print/{kodebooking}'
 */
rajal.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::rajal
 * @see app/Http/Controllers/RekamMedisController.php:309
 * @route '/rajal/berkas/print/{kodebooking}'
 */
rajal.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajal.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::igd
 * @see app/Http/Controllers/RekamMedisController.php:463
 * @route '/igd/berkas/print/{kodebooking}'
 */
export const igd = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(args, options),
    method: 'get',
})

igd.definition = {
    methods: ["get","head"],
    url: '/igd/berkas/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::igd
 * @see app/Http/Controllers/RekamMedisController.php:463
 * @route '/igd/berkas/print/{kodebooking}'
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
 * @see app/Http/Controllers/RekamMedisController.php:463
 * @route '/igd/berkas/print/{kodebooking}'
 */
igd.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::igd
 * @see app/Http/Controllers/RekamMedisController.php:463
 * @route '/igd/berkas/print/{kodebooking}'
 */
igd.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: igd.url(args, options),
    method: 'head',
})
const berkas = {
    rajal: Object.assign(rajal, rajal),
igd: Object.assign(igd, igd),
}

export default berkas
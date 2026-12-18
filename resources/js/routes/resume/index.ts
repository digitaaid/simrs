import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\RekamMedisController::rajal
 * @see app/Http/Controllers/RekamMedisController.php:18
 * @route '/resumerajal/{kodebooking}'
 */
export const rajal = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(args, options),
    method: 'get',
})

rajal.definition = {
    methods: ["get","head"],
    url: '/resumerajal/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::rajal
 * @see app/Http/Controllers/RekamMedisController.php:18
 * @route '/resumerajal/{kodebooking}'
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
 * @see app/Http/Controllers/RekamMedisController.php:18
 * @route '/resumerajal/{kodebooking}'
 */
rajal.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::rajal
 * @see app/Http/Controllers/RekamMedisController.php:18
 * @route '/resumerajal/{kodebooking}'
 */
rajal.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajal.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::rajalf
 * @see app/Http/Controllers/RekamMedisController.php:37
 * @route '/resumerajalf/{kodebooking}'
 */
export const rajalf = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalf.url(args, options),
    method: 'get',
})

rajalf.definition = {
    methods: ["get","head"],
    url: '/resumerajalf/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::rajalf
 * @see app/Http/Controllers/RekamMedisController.php:37
 * @route '/resumerajalf/{kodebooking}'
 */
rajalf.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return rajalf.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::rajalf
 * @see app/Http/Controllers/RekamMedisController.php:37
 * @route '/resumerajalf/{kodebooking}'
 */
rajalf.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajalf.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::rajalf
 * @see app/Http/Controllers/RekamMedisController.php:37
 * @route '/resumerajalf/{kodebooking}'
 */
rajalf.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajalf.url(args, options),
    method: 'head',
})
const resume = {
    rajal: Object.assign(rajal, rajal),
rajalf: Object.assign(rajalf, rajalf),
}

export default resume
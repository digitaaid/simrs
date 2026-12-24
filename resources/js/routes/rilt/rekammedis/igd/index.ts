import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::detail
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:105
 * @route '/rilt/rekam-medis/igd/{kodebooking}'
 */
export const detail = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: detail.url(args, options),
    method: 'get',
})

detail.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/igd/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::detail
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:105
 * @route '/rilt/rekam-medis/igd/{kodebooking}'
 */
detail.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return detail.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::detail
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:105
 * @route '/rilt/rekam-medis/igd/{kodebooking}'
 */
detail.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: detail.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::detail
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:105
 * @route '/rilt/rekam-medis/igd/{kodebooking}'
 */
detail.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: detail.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::save
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:194
 * @route '/rilt/rekam-medis/igd/{kodebooking}'
 */
export const save = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(args, options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/igd/{kodebooking}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::save
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:194
 * @route '/rilt/rekam-medis/igd/{kodebooking}'
 */
save.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return save.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::save
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:194
 * @route '/rilt/rekam-medis/igd/{kodebooking}'
 */
save.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(args, options),
    method: 'post',
})
const igd = {
    detail: Object.assign(detail, detail),
save: Object.assign(save, save),
}

export default igd
import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
import proses30ac47 from './proses'
/**
* @see \App\Http\Controllers\Rilt\KeperawatanRajalController::index
 * @see app/Http/Controllers/Rilt/KeperawatanRajalController.php:23
 * @route '/rilt/rajal/keperawatan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/keperawatan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\KeperawatanRajalController::index
 * @see app/Http/Controllers/Rilt/KeperawatanRajalController.php:23
 * @route '/rilt/rajal/keperawatan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\KeperawatanRajalController::index
 * @see app/Http/Controllers/Rilt/KeperawatanRajalController.php:23
 * @route '/rilt/rajal/keperawatan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\KeperawatanRajalController::index
 * @see app/Http/Controllers/Rilt/KeperawatanRajalController.php:23
 * @route '/rilt/rajal/keperawatan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\KeperawatanRajalController::proses
 * @see app/Http/Controllers/Rilt/KeperawatanRajalController.php:37
 * @route '/rilt/rajal/keperawatan/proses/{kodebooking}'
 */
export const proses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(args, options),
    method: 'get',
})

proses.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/keperawatan/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\KeperawatanRajalController::proses
 * @see app/Http/Controllers/Rilt/KeperawatanRajalController.php:37
 * @route '/rilt/rajal/keperawatan/proses/{kodebooking}'
 */
proses.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return proses.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\KeperawatanRajalController::proses
 * @see app/Http/Controllers/Rilt/KeperawatanRajalController.php:37
 * @route '/rilt/rajal/keperawatan/proses/{kodebooking}'
 */
proses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\KeperawatanRajalController::proses
 * @see app/Http/Controllers/Rilt/KeperawatanRajalController.php:37
 * @route '/rilt/rajal/keperawatan/proses/{kodebooking}'
 */
proses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: proses.url(args, options),
    method: 'head',
})
const rajal = {
    index: Object.assign(index, index),
proses: Object.assign(proses, proses30ac47),
}

export default rajal
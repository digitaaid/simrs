import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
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

/**
* @see \App\Http\Controllers\Rilt\KeperawatanRajalController::selesaiPerawat
 * @see app/Http/Controllers/Rilt/KeperawatanRajalController.php:48
 * @route '/rilt/rajal/keperawatan/proses/{kodebooking}/selesai'
 */
export const selesaiPerawat = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: selesaiPerawat.url(args, options),
    method: 'post',
})

selesaiPerawat.definition = {
    methods: ["post"],
    url: '/rilt/rajal/keperawatan/proses/{kodebooking}/selesai',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\KeperawatanRajalController::selesaiPerawat
 * @see app/Http/Controllers/Rilt/KeperawatanRajalController.php:48
 * @route '/rilt/rajal/keperawatan/proses/{kodebooking}/selesai'
 */
selesaiPerawat.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return selesaiPerawat.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\KeperawatanRajalController::selesaiPerawat
 * @see app/Http/Controllers/Rilt/KeperawatanRajalController.php:48
 * @route '/rilt/rajal/keperawatan/proses/{kodebooking}/selesai'
 */
selesaiPerawat.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: selesaiPerawat.url(args, options),
    method: 'post',
})
const KeperawatanRajalController = { index, proses, selesaiPerawat }

export default KeperawatanRajalController
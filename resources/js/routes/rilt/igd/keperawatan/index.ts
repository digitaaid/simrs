import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::index
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:28
 * @route '/rilt/igd/keperawatan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/igd/keperawatan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::index
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:28
 * @route '/rilt/igd/keperawatan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::index
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:28
 * @route '/rilt/igd/keperawatan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::index
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:28
 * @route '/rilt/igd/keperawatan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::proses
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:64
 * @route '/rilt/igd/keperawatan/proses/{kodebooking}'
 */
export const proses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(args, options),
    method: 'get',
})

proses.definition = {
    methods: ["get","head"],
    url: '/rilt/igd/keperawatan/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::proses
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:64
 * @route '/rilt/igd/keperawatan/proses/{kodebooking}'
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
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::proses
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:64
 * @route '/rilt/igd/keperawatan/proses/{kodebooking}'
 */
proses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::proses
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:64
 * @route '/rilt/igd/keperawatan/proses/{kodebooking}'
 */
proses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: proses.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::save
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:89
 * @route '/rilt/igd/keperawatan/proses/{kodebooking}'
 */
export const save = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(args, options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/igd/keperawatan/proses/{kodebooking}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::save
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:89
 * @route '/rilt/igd/keperawatan/proses/{kodebooking}'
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
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::save
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:89
 * @route '/rilt/igd/keperawatan/proses/{kodebooking}'
 */
save.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(args, options),
    method: 'post',
})
const keperawatan = {
    index: Object.assign(index, index),
proses: Object.assign(proses, proses),
save: Object.assign(save, save),
}

export default keperawatan
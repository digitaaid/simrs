import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::index
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3253
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}'
 */
export const index = (args: { kodebooking: string | number, jenis: string | number } | [kodebooking: string | number, jenis: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::index
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3253
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}'
 */
index.url = (args: { kodebooking: string | number, jenis: string | number } | [kodebooking: string | number, jenis: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                    jenis: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                                jenis: args.jenis,
                }

    return index.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace('{jenis}', parsedArgs.jenis.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::index
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3253
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}'
 */
index.get = (args: { kodebooking: string | number, jenis: string | number } | [kodebooking: string | number, jenis: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::index
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3253
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}'
 */
index.head = (args: { kodebooking: string | number, jenis: string | number } | [kodebooking: string | number, jenis: string | number ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::store
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3339
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}'
 */
export const store = (args: { kodebooking: string | number, jenis: string | number } | [kodebooking: string | number, jenis: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::store
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3339
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}'
 */
store.url = (args: { kodebooking: string | number, jenis: string | number } | [kodebooking: string | number, jenis: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                    jenis: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                                jenis: args.jenis,
                }

    return store.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace('{jenis}', parsedArgs.jenis.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::store
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3339
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}'
 */
store.post = (args: { kodebooking: string | number, jenis: string | number } | [kodebooking: string | number, jenis: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::destroy
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3429
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}/{id}'
 */
export const destroy = (args: { kodebooking: string | number, jenis: string | number, id: string | number } | [kodebooking: string | number, jenis: string | number, id: string | number ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::destroy
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3429
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}/{id}'
 */
destroy.url = (args: { kodebooking: string | number, jenis: string | number, id: string | number } | [kodebooking: string | number, jenis: string | number, id: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                    jenis: args[1],
                    id: args[2],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                                jenis: args.jenis,
                                id: args.id,
                }

    return destroy.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace('{jenis}', parsedArgs.jenis.toString())
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::destroy
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3429
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/hasil/{jenis}/{id}'
 */
destroy.delete = (args: { kodebooking: string | number, jenis: string | number, id: string | number } | [kodebooking: string | number, jenis: string | number, id: string | number ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const hasil = {
    index: Object.assign(index, index),
store: Object.assign(store, store),
destroy: Object.assign(destroy, destroy),
}

export default hasil
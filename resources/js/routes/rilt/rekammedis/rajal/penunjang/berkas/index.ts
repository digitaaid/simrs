import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::store
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3178
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/berkas'
 */
export const store = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/rekam-medis/rajal/{kodebooking}/penunjang/berkas',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::store
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3178
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/berkas'
 */
store.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return store.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::store
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3178
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/berkas'
 */
store.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::destroy
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3226
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/berkas/{berkas}'
 */
export const destroy = (args: { kodebooking: string | number, berkas: string | number } | [kodebooking: string | number, berkas: string | number ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rekam-medis/rajal/{kodebooking}/penunjang/berkas/{berkas}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::destroy
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3226
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/berkas/{berkas}'
 */
destroy.url = (args: { kodebooking: string | number, berkas: string | number } | [kodebooking: string | number, berkas: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                    berkas: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                                berkas: args.berkas,
                }

    return destroy.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace('{berkas}', parsedArgs.berkas.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::destroy
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3226
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang/berkas/{berkas}'
 */
destroy.delete = (args: { kodebooking: string | number, berkas: string | number } | [kodebooking: string | number, berkas: string | number ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const berkas = {
    store: Object.assign(store, store),
destroy: Object.assign(destroy, destroy),
}

export default berkas
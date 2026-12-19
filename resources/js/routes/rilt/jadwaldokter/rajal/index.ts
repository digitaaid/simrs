import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::index
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:58
 * @route '/rilt/rajal/pendaftaran/jadwaldokter'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pendaftaran/jadwaldokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::index
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:58
 * @route '/rilt/rajal/pendaftaran/jadwaldokter'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::index
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:58
 * @route '/rilt/rajal/pendaftaran/jadwaldokter'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::index
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:58
 * @route '/rilt/rajal/pendaftaran/jadwaldokter'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::store
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:65
 * @route '/rilt/rajal/pendaftaran/jadwaldokter'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/rilt/rajal/pendaftaran/jadwaldokter',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::store
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:65
 * @route '/rilt/rajal/pendaftaran/jadwaldokter'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::store
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:65
 * @route '/rilt/rajal/pendaftaran/jadwaldokter'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::destroy
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:78
 * @route '/rilt/rajal/pendaftaran/jadwaldokter/{jadwal}'
 */
export const destroy = (args: { jadwal: number | { id: number } } | [jadwal: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/rajal/pendaftaran/jadwaldokter/{jadwal}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::destroy
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:78
 * @route '/rilt/rajal/pendaftaran/jadwaldokter/{jadwal}'
 */
destroy.url = (args: { jadwal: number | { id: number } } | [jadwal: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { jadwal: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { jadwal: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    jadwal: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        jadwal: typeof args.jadwal === 'object'
                ? args.jadwal.id
                : args.jadwal,
                }

    return destroy.definition.url
            .replace('{jadwal}', parsedArgs.jadwal.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::destroy
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:78
 * @route '/rilt/rajal/pendaftaran/jadwaldokter/{jadwal}'
 */
destroy.delete = (args: { jadwal: number | { id: number } } | [jadwal: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const rajal = {
    index: Object.assign(index, index),
store: Object.assign(store, store),
destroy: Object.assign(destroy, destroy),
}

export default rajal
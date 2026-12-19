import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRanapController::index
 * @see app/Http/Controllers/Rilt/PendaftaranRanapController.php:26
 * @route '/rilt/ranap/pendaftaran'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/ranap/pendaftaran',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRanapController::index
 * @see app/Http/Controllers/Rilt/PendaftaranRanapController.php:26
 * @route '/rilt/ranap/pendaftaran'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRanapController::index
 * @see app/Http/Controllers/Rilt/PendaftaranRanapController.php:26
 * @route '/rilt/ranap/pendaftaran'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRanapController::index
 * @see app/Http/Controllers/Rilt/PendaftaranRanapController.php:26
 * @route '/rilt/ranap/pendaftaran'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRanapController::proses
 * @see app/Http/Controllers/Rilt/PendaftaranRanapController.php:44
 * @route '/rilt/ranap/pendaftaran/proses/{kodebooking}'
 */
export const proses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(args, options),
    method: 'get',
})

proses.definition = {
    methods: ["get","head"],
    url: '/rilt/ranap/pendaftaran/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRanapController::proses
 * @see app/Http/Controllers/Rilt/PendaftaranRanapController.php:44
 * @route '/rilt/ranap/pendaftaran/proses/{kodebooking}'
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
* @see \App\Http\Controllers\Rilt\PendaftaranRanapController::proses
 * @see app/Http/Controllers/Rilt/PendaftaranRanapController.php:44
 * @route '/rilt/ranap/pendaftaran/proses/{kodebooking}'
 */
proses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRanapController::proses
 * @see app/Http/Controllers/Rilt/PendaftaranRanapController.php:44
 * @route '/rilt/ranap/pendaftaran/proses/{kodebooking}'
 */
proses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: proses.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRanapController::store
 * @see app/Http/Controllers/Rilt/PendaftaranRanapController.php:67
 * @route '/rilt/ranap/pendaftaran/proses/{kodebooking}'
 */
export const store = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/rilt/ranap/pendaftaran/proses/{kodebooking}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRanapController::store
 * @see app/Http/Controllers/Rilt/PendaftaranRanapController.php:67
 * @route '/rilt/ranap/pendaftaran/proses/{kodebooking}'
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
* @see \App\Http\Controllers\Rilt\PendaftaranRanapController::store
 * @see app/Http/Controllers/Rilt/PendaftaranRanapController.php:67
 * @route '/rilt/ranap/pendaftaran/proses/{kodebooking}'
 */
store.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRanapController::cancel
 * @see app/Http/Controllers/Rilt/PendaftaranRanapController.php:110
 * @route '/rilt/ranap/pendaftaran/proses/{kodebooking}/batal'
 */
export const cancel = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancel.url(args, options),
    method: 'post',
})

cancel.definition = {
    methods: ["post"],
    url: '/rilt/ranap/pendaftaran/proses/{kodebooking}/batal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRanapController::cancel
 * @see app/Http/Controllers/Rilt/PendaftaranRanapController.php:110
 * @route '/rilt/ranap/pendaftaran/proses/{kodebooking}/batal'
 */
cancel.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return cancel.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRanapController::cancel
 * @see app/Http/Controllers/Rilt/PendaftaranRanapController.php:110
 * @route '/rilt/ranap/pendaftaran/proses/{kodebooking}/batal'
 */
cancel.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancel.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRanapController::beds
 * @see app/Http/Controllers/Rilt/PendaftaranRanapController.php:57
 * @route '/rilt/ranap/pendaftaran/api/beds/{unit}'
 */
export const beds = (args: { unit: string | number } | [unit: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: beds.url(args, options),
    method: 'get',
})

beds.definition = {
    methods: ["get","head"],
    url: '/rilt/ranap/pendaftaran/api/beds/{unit}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRanapController::beds
 * @see app/Http/Controllers/Rilt/PendaftaranRanapController.php:57
 * @route '/rilt/ranap/pendaftaran/api/beds/{unit}'
 */
beds.url = (args: { unit: string | number } | [unit: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { unit: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    unit: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        unit: args.unit,
                }

    return beds.definition.url
            .replace('{unit}', parsedArgs.unit.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRanapController::beds
 * @see app/Http/Controllers/Rilt/PendaftaranRanapController.php:57
 * @route '/rilt/ranap/pendaftaran/api/beds/{unit}'
 */
beds.get = (args: { unit: string | number } | [unit: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: beds.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRanapController::beds
 * @see app/Http/Controllers/Rilt/PendaftaranRanapController.php:57
 * @route '/rilt/ranap/pendaftaran/api/beds/{unit}'
 */
beds.head = (args: { unit: string | number } | [unit: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: beds.url(args, options),
    method: 'head',
})
const ranap = {
    index: Object.assign(index, index),
proses: Object.assign(proses, proses),
store: Object.assign(store, store),
cancel: Object.assign(cancel, cancel),
beds: Object.assign(beds, beds),
}

export default ranap
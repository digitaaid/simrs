import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::index
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:23
 * @route '/rilt/igd/pendaftaran'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/igd/pendaftaran',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::index
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:23
 * @route '/rilt/igd/pendaftaran'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::index
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:23
 * @route '/rilt/igd/pendaftaran'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::index
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:23
 * @route '/rilt/igd/pendaftaran'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::proses
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:38
 * @route '/rilt/igd/pendaftaran/proses/{kodebooking}'
 */
export const proses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(args, options),
    method: 'get',
})

proses.definition = {
    methods: ["get","head"],
    url: '/rilt/igd/pendaftaran/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::proses
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:38
 * @route '/rilt/igd/pendaftaran/proses/{kodebooking}'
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
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:38
 * @route '/rilt/igd/pendaftaran/proses/{kodebooking}'
 */
proses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::proses
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:38
 * @route '/rilt/igd/pendaftaran/proses/{kodebooking}'
 */
proses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: proses.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::batal
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:55
 * @route '/rilt/igd/pendaftaran/proses/{kodebooking}/batal'
 */
export const batal = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batal.url(args, options),
    method: 'post',
})

batal.definition = {
    methods: ["post"],
    url: '/rilt/igd/pendaftaran/proses/{kodebooking}/batal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::batal
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:55
 * @route '/rilt/igd/pendaftaran/proses/{kodebooking}/batal'
 */
batal.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return batal.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::batal
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:55
 * @route '/rilt/igd/pendaftaran/proses/{kodebooking}/batal'
 */
batal.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batal.url(args, options),
    method: 'post',
})
const pendaftaran = {
    index: Object.assign(index, index),
proses: Object.assign(proses, proses),
batal: Object.assign(batal, batal),
}

export default pendaftaran
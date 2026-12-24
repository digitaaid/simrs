import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Keuangan\KasirRiltController::index
 * @see app/Http/Controllers/Rilt/Keuangan/KasirRiltController.php:34
 * @route '/rilt/pelayanan-kasir'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/pelayanan-kasir',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KasirRiltController::index
 * @see app/Http/Controllers/Rilt/Keuangan/KasirRiltController.php:34
 * @route '/rilt/pelayanan-kasir'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KasirRiltController::index
 * @see app/Http/Controllers/Rilt/Keuangan/KasirRiltController.php:34
 * @route '/rilt/pelayanan-kasir'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\KasirRiltController::index
 * @see app/Http/Controllers/Rilt/Keuangan/KasirRiltController.php:34
 * @route '/rilt/pelayanan-kasir'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KasirRiltController::open
 * @see app/Http/Controllers/Rilt/Keuangan/KasirRiltController.php:178
 * @route '/rilt/pelayanan-kasir/open'
 */
export const open = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: open.url(options),
    method: 'post',
})

open.definition = {
    methods: ["post"],
    url: '/rilt/pelayanan-kasir/open',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KasirRiltController::open
 * @see app/Http/Controllers/Rilt/Keuangan/KasirRiltController.php:178
 * @route '/rilt/pelayanan-kasir/open'
 */
open.url = (options?: RouteQueryOptions) => {
    return open.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KasirRiltController::open
 * @see app/Http/Controllers/Rilt/Keuangan/KasirRiltController.php:178
 * @route '/rilt/pelayanan-kasir/open'
 */
open.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: open.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KasirRiltController::close
 * @see app/Http/Controllers/Rilt/Keuangan/KasirRiltController.php:199
 * @route '/rilt/pelayanan-kasir/close'
 */
export const close = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: close.url(options),
    method: 'post',
})

close.definition = {
    methods: ["post"],
    url: '/rilt/pelayanan-kasir/close',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KasirRiltController::close
 * @see app/Http/Controllers/Rilt/Keuangan/KasirRiltController.php:199
 * @route '/rilt/pelayanan-kasir/close'
 */
close.url = (options?: RouteQueryOptions) => {
    return close.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KasirRiltController::close
 * @see app/Http/Controllers/Rilt/Keuangan/KasirRiltController.php:199
 * @route '/rilt/pelayanan-kasir/close'
 */
close.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: close.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KasirRiltController::proses
 * @see app/Http/Controllers/Rilt/Keuangan/KasirRiltController.php:225
 * @route '/rilt/pelayanan-kasir/proses/{kodebooking}'
 */
export const proses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(args, options),
    method: 'get',
})

proses.definition = {
    methods: ["get","head"],
    url: '/rilt/pelayanan-kasir/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KasirRiltController::proses
 * @see app/Http/Controllers/Rilt/Keuangan/KasirRiltController.php:225
 * @route '/rilt/pelayanan-kasir/proses/{kodebooking}'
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
* @see \App\Http\Controllers\Rilt\Keuangan\KasirRiltController::proses
 * @see app/Http/Controllers/Rilt/Keuangan/KasirRiltController.php:225
 * @route '/rilt/pelayanan-kasir/proses/{kodebooking}'
 */
proses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\KasirRiltController::proses
 * @see app/Http/Controllers/Rilt/Keuangan/KasirRiltController.php:225
 * @route '/rilt/pelayanan-kasir/proses/{kodebooking}'
 */
proses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: proses.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KasirRiltController::verifikasi
 * @see app/Http/Controllers/Rilt/Keuangan/KasirRiltController.php:296
 * @route '/rilt/pelayanan-kasir/proses/{kodebooking}/verifikasi'
 */
export const verifikasi = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verifikasi.url(args, options),
    method: 'post',
})

verifikasi.definition = {
    methods: ["post"],
    url: '/rilt/pelayanan-kasir/proses/{kodebooking}/verifikasi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KasirRiltController::verifikasi
 * @see app/Http/Controllers/Rilt/Keuangan/KasirRiltController.php:296
 * @route '/rilt/pelayanan-kasir/proses/{kodebooking}/verifikasi'
 */
verifikasi.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return verifikasi.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KasirRiltController::verifikasi
 * @see app/Http/Controllers/Rilt/Keuangan/KasirRiltController.php:296
 * @route '/rilt/pelayanan-kasir/proses/{kodebooking}/verifikasi'
 */
verifikasi.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verifikasi.url(args, options),
    method: 'post',
})
const pelayananKasir = {
    index: Object.assign(index, index),
open: Object.assign(open, open),
close: Object.assign(close, close),
proses: Object.assign(proses, proses),
verifikasi: Object.assign(verifikasi, verifikasi),
}

export default pelayananKasir
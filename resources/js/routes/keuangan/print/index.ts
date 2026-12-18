import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\KeuanganController::kwitansi
 * @see app/Http/Controllers/KeuanganController.php:15
 * @route '/keuangan/print/kwitansi/{id}'
 */
export const kwitansi = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kwitansi.url(args, options),
    method: 'get',
})

kwitansi.definition = {
    methods: ["get","head"],
    url: '/keuangan/print/kwitansi/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\KeuanganController::kwitansi
 * @see app/Http/Controllers/KeuanganController.php:15
 * @route '/keuangan/print/kwitansi/{id}'
 */
kwitansi.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return kwitansi.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\KeuanganController::kwitansi
 * @see app/Http/Controllers/KeuanganController.php:15
 * @route '/keuangan/print/kwitansi/{id}'
 */
kwitansi.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kwitansi.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\KeuanganController::kwitansi
 * @see app/Http/Controllers/KeuanganController.php:15
 * @route '/keuangan/print/kwitansi/{id}'
 */
kwitansi.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: kwitansi.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\KeuanganController::slip
 * @see app/Http/Controllers/KeuanganController.php:25
 * @route '/keuangan/print/slip-gaji/{id}'
 */
export const slip = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: slip.url(args, options),
    method: 'get',
})

slip.definition = {
    methods: ["get","head"],
    url: '/keuangan/print/slip-gaji/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\KeuanganController::slip
 * @see app/Http/Controllers/KeuanganController.php:25
 * @route '/keuangan/print/slip-gaji/{id}'
 */
slip.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return slip.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\KeuanganController::slip
 * @see app/Http/Controllers/KeuanganController.php:25
 * @route '/keuangan/print/slip-gaji/{id}'
 */
slip.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: slip.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\KeuanganController::slip
 * @see app/Http/Controllers/KeuanganController.php:25
 * @route '/keuangan/print/slip-gaji/{id}'
 */
slip.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: slip.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\KeuanganController::laporan
 * @see app/Http/Controllers/KeuanganController.php:35
 * @route '/keuangan/print/laporan'
 */
export const laporan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporan.url(options),
    method: 'get',
})

laporan.definition = {
    methods: ["get","head"],
    url: '/keuangan/print/laporan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\KeuanganController::laporan
 * @see app/Http/Controllers/KeuanganController.php:35
 * @route '/keuangan/print/laporan'
 */
laporan.url = (options?: RouteQueryOptions) => {
    return laporan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\KeuanganController::laporan
 * @see app/Http/Controllers/KeuanganController.php:35
 * @route '/keuangan/print/laporan'
 */
laporan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\KeuanganController::laporan
 * @see app/Http/Controllers/KeuanganController.php:35
 * @route '/keuangan/print/laporan'
 */
laporan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: laporan.url(options),
    method: 'head',
})
const print = {
    kwitansi: Object.assign(kwitansi, kwitansi),
slip: Object.assign(slip, slip),
laporan: Object.assign(laporan, laporan),
}

export default print
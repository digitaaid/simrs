import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\KeuanganController::printKwitansi
 * @see app/Http/Controllers/KeuanganController.php:15
 * @route '/keuangan/print/kwitansi/{id}'
 */
export const printKwitansi = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printKwitansi.url(args, options),
    method: 'get',
})

printKwitansi.definition = {
    methods: ["get","head"],
    url: '/keuangan/print/kwitansi/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\KeuanganController::printKwitansi
 * @see app/Http/Controllers/KeuanganController.php:15
 * @route '/keuangan/print/kwitansi/{id}'
 */
printKwitansi.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return printKwitansi.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\KeuanganController::printKwitansi
 * @see app/Http/Controllers/KeuanganController.php:15
 * @route '/keuangan/print/kwitansi/{id}'
 */
printKwitansi.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printKwitansi.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\KeuanganController::printKwitansi
 * @see app/Http/Controllers/KeuanganController.php:15
 * @route '/keuangan/print/kwitansi/{id}'
 */
printKwitansi.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: printKwitansi.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\KeuanganController::printSlipGaji
 * @see app/Http/Controllers/KeuanganController.php:26
 * @route '/keuangan/print/slip-gaji/{id}'
 */
export const printSlipGaji = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printSlipGaji.url(args, options),
    method: 'get',
})

printSlipGaji.definition = {
    methods: ["get","head"],
    url: '/keuangan/print/slip-gaji/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\KeuanganController::printSlipGaji
 * @see app/Http/Controllers/KeuanganController.php:26
 * @route '/keuangan/print/slip-gaji/{id}'
 */
printSlipGaji.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return printSlipGaji.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\KeuanganController::printSlipGaji
 * @see app/Http/Controllers/KeuanganController.php:26
 * @route '/keuangan/print/slip-gaji/{id}'
 */
printSlipGaji.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printSlipGaji.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\KeuanganController::printSlipGaji
 * @see app/Http/Controllers/KeuanganController.php:26
 * @route '/keuangan/print/slip-gaji/{id}'
 */
printSlipGaji.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: printSlipGaji.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\KeuanganController::printLaporan
 * @see app/Http/Controllers/KeuanganController.php:37
 * @route '/keuangan/print/laporan'
 */
export const printLaporan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printLaporan.url(options),
    method: 'get',
})

printLaporan.definition = {
    methods: ["get","head"],
    url: '/keuangan/print/laporan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\KeuanganController::printLaporan
 * @see app/Http/Controllers/KeuanganController.php:37
 * @route '/keuangan/print/laporan'
 */
printLaporan.url = (options?: RouteQueryOptions) => {
    return printLaporan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\KeuanganController::printLaporan
 * @see app/Http/Controllers/KeuanganController.php:37
 * @route '/keuangan/print/laporan'
 */
printLaporan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printLaporan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\KeuanganController::printLaporan
 * @see app/Http/Controllers/KeuanganController.php:37
 * @route '/keuangan/print/laporan'
 */
printLaporan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: printLaporan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\KeuanganController::exportCsv
 * @see app/Http/Controllers/KeuanganController.php:57
 * @route '/keuangan/export/csv'
 */
export const exportCsv = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportCsv.url(options),
    method: 'get',
})

exportCsv.definition = {
    methods: ["get","head"],
    url: '/keuangan/export/csv',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\KeuanganController::exportCsv
 * @see app/Http/Controllers/KeuanganController.php:57
 * @route '/keuangan/export/csv'
 */
exportCsv.url = (options?: RouteQueryOptions) => {
    return exportCsv.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\KeuanganController::exportCsv
 * @see app/Http/Controllers/KeuanganController.php:57
 * @route '/keuangan/export/csv'
 */
exportCsv.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportCsv.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\KeuanganController::exportCsv
 * @see app/Http/Controllers/KeuanganController.php:57
 * @route '/keuangan/export/csv'
 */
exportCsv.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportCsv.url(options),
    method: 'head',
})
const KeuanganController = { printKwitansi, printSlipGaji, printLaporan, exportCsv }

export default KeuanganController
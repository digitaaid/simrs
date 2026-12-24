import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::bayar
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:166
 * @route '/rilt/keuangan/transaksi-kasir/bayar'
 */
export const bayar = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bayar.url(options),
    method: 'post',
})

bayar.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/transaksi-kasir/bayar',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::bayar
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:166
 * @route '/rilt/keuangan/transaksi-kasir/bayar'
 */
bayar.url = (options?: RouteQueryOptions) => {
    return bayar.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::bayar
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:166
 * @route '/rilt/keuangan/transaksi-kasir/bayar'
 */
bayar.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bayar.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::pelunasan
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:248
 * @route '/rilt/keuangan/transaksi-kasir/{pembayaran}/pelunasan'
 */
export const pelunasan = (args: { pembayaran: number | { id: number } } | [pembayaran: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: pelunasan.url(args, options),
    method: 'post',
})

pelunasan.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/transaksi-kasir/{pembayaran}/pelunasan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::pelunasan
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:248
 * @route '/rilt/keuangan/transaksi-kasir/{pembayaran}/pelunasan'
 */
pelunasan.url = (args: { pembayaran: number | { id: number } } | [pembayaran: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { pembayaran: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { pembayaran: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    pembayaran: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        pembayaran: typeof args.pembayaran === 'object'
                ? args.pembayaran.id
                : args.pembayaran,
                }

    return pelunasan.definition.url
            .replace('{pembayaran}', parsedArgs.pembayaran.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::pelunasan
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:248
 * @route '/rilt/keuangan/transaksi-kasir/{pembayaran}/pelunasan'
 */
pelunasan.post = (args: { pembayaran: number | { id: number } } | [pembayaran: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: pelunasan.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::batal
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:271
 * @route '/rilt/keuangan/transaksi-kasir/{pembayaran}/batal'
 */
export const batal = (args: { pembayaran: number | { id: number } } | [pembayaran: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batal.url(args, options),
    method: 'post',
})

batal.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/transaksi-kasir/{pembayaran}/batal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::batal
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:271
 * @route '/rilt/keuangan/transaksi-kasir/{pembayaran}/batal'
 */
batal.url = (args: { pembayaran: number | { id: number } } | [pembayaran: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { pembayaran: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { pembayaran: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    pembayaran: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        pembayaran: typeof args.pembayaran === 'object'
                ? args.pembayaran.id
                : args.pembayaran,
                }

    return batal.definition.url
            .replace('{pembayaran}', parsedArgs.pembayaran.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::batal
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:271
 * @route '/rilt/keuangan/transaksi-kasir/{pembayaran}/batal'
 */
batal.post = (args: { pembayaran: number | { id: number } } | [pembayaran: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batal.url(args, options),
    method: 'post',
})
const transaksiKasir = {
    bayar: Object.assign(bayar, bayar),
pelunasan: Object.assign(pelunasan, pelunasan),
batal: Object.assign(batal, batal),
}

export default transaksiKasir
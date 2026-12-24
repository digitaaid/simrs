import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Keuangan\HutangSupplierController::store
 * @see app/Http/Controllers/Rilt/Keuangan/HutangSupplierController.php:136
 * @route '/rilt/keuangan/hutang-supplier'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/hutang-supplier',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\HutangSupplierController::store
 * @see app/Http/Controllers/Rilt/Keuangan/HutangSupplierController.php:136
 * @route '/rilt/keuangan/hutang-supplier'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\HutangSupplierController::store
 * @see app/Http/Controllers/Rilt/Keuangan/HutangSupplierController.php:136
 * @route '/rilt/keuangan/hutang-supplier'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\HutangSupplierController::bayar
 * @see app/Http/Controllers/Rilt/Keuangan/HutangSupplierController.php:210
 * @route '/rilt/keuangan/hutang-supplier/{hutang}/bayar'
 */
export const bayar = (args: { hutang: number | { id: number } } | [hutang: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bayar.url(args, options),
    method: 'post',
})

bayar.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/hutang-supplier/{hutang}/bayar',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\HutangSupplierController::bayar
 * @see app/Http/Controllers/Rilt/Keuangan/HutangSupplierController.php:210
 * @route '/rilt/keuangan/hutang-supplier/{hutang}/bayar'
 */
bayar.url = (args: { hutang: number | { id: number } } | [hutang: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { hutang: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { hutang: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    hutang: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        hutang: typeof args.hutang === 'object'
                ? args.hutang.id
                : args.hutang,
                }

    return bayar.definition.url
            .replace('{hutang}', parsedArgs.hutang.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\HutangSupplierController::bayar
 * @see app/Http/Controllers/Rilt/Keuangan/HutangSupplierController.php:210
 * @route '/rilt/keuangan/hutang-supplier/{hutang}/bayar'
 */
bayar.post = (args: { hutang: number | { id: number } } | [hutang: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bayar.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\HutangSupplierController::batal
 * @see app/Http/Controllers/Rilt/Keuangan/HutangSupplierController.php:317
 * @route '/rilt/keuangan/hutang-supplier/{hutang}/batal'
 */
export const batal = (args: { hutang: number | { id: number } } | [hutang: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batal.url(args, options),
    method: 'post',
})

batal.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/hutang-supplier/{hutang}/batal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\HutangSupplierController::batal
 * @see app/Http/Controllers/Rilt/Keuangan/HutangSupplierController.php:317
 * @route '/rilt/keuangan/hutang-supplier/{hutang}/batal'
 */
batal.url = (args: { hutang: number | { id: number } } | [hutang: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { hutang: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { hutang: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    hutang: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        hutang: typeof args.hutang === 'object'
                ? args.hutang.id
                : args.hutang,
                }

    return batal.definition.url
            .replace('{hutang}', parsedArgs.hutang.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\HutangSupplierController::batal
 * @see app/Http/Controllers/Rilt/Keuangan/HutangSupplierController.php:317
 * @route '/rilt/keuangan/hutang-supplier/{hutang}/batal'
 */
batal.post = (args: { hutang: number | { id: number } } | [hutang: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batal.url(args, options),
    method: 'post',
})
const hutangSupplier = {
    store: Object.assign(store, store),
bayar: Object.assign(bayar, bayar),
batal: Object.assign(batal, batal),
}

export default hutangSupplier
import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::batal
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:403
 * @route '/rilt/keuangan/manajemen/tx/{tx}/batal'
 */
export const batal = (args: { tx: number | { id: number } } | [tx: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batal.url(args, options),
    method: 'post',
})

batal.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/manajemen/tx/{tx}/batal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::batal
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:403
 * @route '/rilt/keuangan/manajemen/tx/{tx}/batal'
 */
batal.url = (args: { tx: number | { id: number } } | [tx: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { tx: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { tx: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    tx: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        tx: typeof args.tx === 'object'
                ? args.tx.id
                : args.tx,
                }

    return batal.definition.url
            .replace('{tx}', parsedArgs.tx.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::batal
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:403
 * @route '/rilt/keuangan/manajemen/tx/{tx}/batal'
 */
batal.post = (args: { tx: number | { id: number } } | [tx: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batal.url(args, options),
    method: 'post',
})
const tx = {
    batal: Object.assign(batal, batal),
}

export default tx
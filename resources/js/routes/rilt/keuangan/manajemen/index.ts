import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
import tx9df281 from './tx'
/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::tx
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:377
 * @route '/rilt/keuangan/manajemen/tx'
 */
export const tx = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: tx.url(options),
    method: 'post',
})

tx.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/manajemen/tx',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::tx
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:377
 * @route '/rilt/keuangan/manajemen/tx'
 */
tx.url = (options?: RouteQueryOptions) => {
    return tx.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::tx
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:377
 * @route '/rilt/keuangan/manajemen/tx'
 */
tx.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: tx.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::coa
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:436
 * @route '/rilt/keuangan/manajemen/coa'
 */
export const coa = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: coa.url(options),
    method: 'post',
})

coa.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/manajemen/coa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::coa
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:436
 * @route '/rilt/keuangan/manajemen/coa'
 */
coa.url = (options?: RouteQueryOptions) => {
    return coa.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::coa
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:436
 * @route '/rilt/keuangan/manajemen/coa'
 */
coa.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: coa.url(options),
    method: 'post',
})
const manajemen = {
    tx: Object.assign(tx, tx9df281),
coa: Object.assign(coa, coa),
}

export default manajemen
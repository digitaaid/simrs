import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Keuangan\AkuntansiRiltController::index
 * @see app/Http/Controllers/Rilt/Keuangan/AkuntansiRiltController.php:26
 * @route '/rilt/keuangan/akuntansi'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/keuangan/akuntansi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\AkuntansiRiltController::index
 * @see app/Http/Controllers/Rilt/Keuangan/AkuntansiRiltController.php:26
 * @route '/rilt/keuangan/akuntansi'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\AkuntansiRiltController::index
 * @see app/Http/Controllers/Rilt/Keuangan/AkuntansiRiltController.php:26
 * @route '/rilt/keuangan/akuntansi'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\AkuntansiRiltController::index
 * @see app/Http/Controllers/Rilt/Keuangan/AkuntansiRiltController.php:26
 * @route '/rilt/keuangan/akuntansi'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\AkuntansiRiltController::reverseJurnal
 * @see app/Http/Controllers/Rilt/Keuangan/AkuntansiRiltController.php:294
 * @route '/rilt/keuangan/akuntansi/jurnal/{jurnal}/reverse'
 */
export const reverseJurnal = (args: { jurnal: number | { id: number } } | [jurnal: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reverseJurnal.url(args, options),
    method: 'post',
})

reverseJurnal.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/akuntansi/jurnal/{jurnal}/reverse',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\AkuntansiRiltController::reverseJurnal
 * @see app/Http/Controllers/Rilt/Keuangan/AkuntansiRiltController.php:294
 * @route '/rilt/keuangan/akuntansi/jurnal/{jurnal}/reverse'
 */
reverseJurnal.url = (args: { jurnal: number | { id: number } } | [jurnal: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { jurnal: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { jurnal: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    jurnal: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        jurnal: typeof args.jurnal === 'object'
                ? args.jurnal.id
                : args.jurnal,
                }

    return reverseJurnal.definition.url
            .replace('{jurnal}', parsedArgs.jurnal.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\AkuntansiRiltController::reverseJurnal
 * @see app/Http/Controllers/Rilt/Keuangan/AkuntansiRiltController.php:294
 * @route '/rilt/keuangan/akuntansi/jurnal/{jurnal}/reverse'
 */
reverseJurnal.post = (args: { jurnal: number | { id: number } } | [jurnal: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reverseJurnal.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\AkuntansiRiltController::closePeriode
 * @see app/Http/Controllers/Rilt/Keuangan/AkuntansiRiltController.php:312
 * @route '/rilt/keuangan/akuntansi/tutup-buku'
 */
export const closePeriode = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: closePeriode.url(options),
    method: 'post',
})

closePeriode.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/akuntansi/tutup-buku',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\AkuntansiRiltController::closePeriode
 * @see app/Http/Controllers/Rilt/Keuangan/AkuntansiRiltController.php:312
 * @route '/rilt/keuangan/akuntansi/tutup-buku'
 */
closePeriode.url = (options?: RouteQueryOptions) => {
    return closePeriode.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\AkuntansiRiltController::closePeriode
 * @see app/Http/Controllers/Rilt/Keuangan/AkuntansiRiltController.php:312
 * @route '/rilt/keuangan/akuntansi/tutup-buku'
 */
closePeriode.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: closePeriode.url(options),
    method: 'post',
})
const AkuntansiRiltController = { index, reverseJurnal, closePeriode }

export default AkuntansiRiltController
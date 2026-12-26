import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Keuangan\AkuntansiRiltController::reverse
 * @see app/Http/Controllers/Rilt/Keuangan/AkuntansiRiltController.php:294
 * @route '/keuangan/akuntansi/jurnal/{jurnal}/reverse'
 */
export const reverse = (args: { jurnal: string | number | { id: string | number } } | [jurnal: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reverse.url(args, options),
    method: 'post',
})

reverse.definition = {
    methods: ["post"],
    url: '/keuangan/akuntansi/jurnal/{jurnal}/reverse',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\AkuntansiRiltController::reverse
 * @see app/Http/Controllers/Rilt/Keuangan/AkuntansiRiltController.php:294
 * @route '/keuangan/akuntansi/jurnal/{jurnal}/reverse'
 */
reverse.url = (args: { jurnal: string | number | { id: string | number } } | [jurnal: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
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

    return reverse.definition.url
            .replace('{jurnal}', parsedArgs.jurnal.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\AkuntansiRiltController::reverse
 * @see app/Http/Controllers/Rilt/Keuangan/AkuntansiRiltController.php:294
 * @route '/keuangan/akuntansi/jurnal/{jurnal}/reverse'
 */
reverse.post = (args: { jurnal: string | number | { id: string | number } } | [jurnal: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reverse.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\AkuntansiRiltController::tutupBuku
 * @see app/Http/Controllers/Rilt/Keuangan/AkuntansiRiltController.php:312
 * @route '/keuangan/akuntansi/tutup-buku'
 */
export const tutupBuku = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: tutupBuku.url(options),
    method: 'post',
})

tutupBuku.definition = {
    methods: ["post"],
    url: '/keuangan/akuntansi/tutup-buku',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\AkuntansiRiltController::tutupBuku
 * @see app/Http/Controllers/Rilt/Keuangan/AkuntansiRiltController.php:312
 * @route '/keuangan/akuntansi/tutup-buku'
 */
tutupBuku.url = (options?: RouteQueryOptions) => {
    return tutupBuku.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\AkuntansiRiltController::tutupBuku
 * @see app/Http/Controllers/Rilt/Keuangan/AkuntansiRiltController.php:312
 * @route '/keuangan/akuntansi/tutup-buku'
 */
tutupBuku.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: tutupBuku.url(options),
    method: 'post',
})
const akuntansi = {
    reverse: Object.assign(reverse, reverse),
tutupBuku: Object.assign(tutupBuku, tutupBuku),
}

export default akuntansi
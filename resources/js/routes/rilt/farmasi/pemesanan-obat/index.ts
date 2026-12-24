import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::terima
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:388
 * @route '/rilt/farmasi/pemesanan-obat/{pemesanan}/terima'
 */
export const terima = (args: { pemesanan: number | { id: number } } | [pemesanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: terima.url(args, options),
    method: 'post',
})

terima.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/pemesanan-obat/{pemesanan}/terima',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::terima
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:388
 * @route '/rilt/farmasi/pemesanan-obat/{pemesanan}/terima'
 */
terima.url = (args: { pemesanan: number | { id: number } } | [pemesanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { pemesanan: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { pemesanan: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    pemesanan: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        pemesanan: typeof args.pemesanan === 'object'
                ? args.pemesanan.id
                : args.pemesanan,
                }

    return terima.definition.url
            .replace('{pemesanan}', parsedArgs.pemesanan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::terima
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:388
 * @route '/rilt/farmasi/pemesanan-obat/{pemesanan}/terima'
 */
terima.post = (args: { pemesanan: number | { id: number } } | [pemesanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: terima.url(args, options),
    method: 'post',
})
const pemesananObat = {
    terima: Object.assign(terima, terima),
}

export default pemesananObat
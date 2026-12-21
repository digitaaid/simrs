import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::proses
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:189
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/proses'
 */
export const proses = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: proses.url(args, options),
    method: 'post',
})

proses.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/{resep}/proses',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::proses
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:189
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/proses'
 */
proses.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { resep: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { resep: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    resep: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        resep: typeof args.resep === 'object'
                ? args.resep.id
                : args.resep,
                }

    return proses.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::proses
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:189
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/proses'
 */
proses.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: proses.url(args, options),
    method: 'post',
})
const penerimaanResep = {
    proses: Object.assign(proses, proses),
}

export default penerimaanResep
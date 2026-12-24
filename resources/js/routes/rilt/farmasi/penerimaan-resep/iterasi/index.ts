import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::proses
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1060
 * @route '/rilt/farmasi/penerimaan-resep/iterasi/{resep}'
 */
export const proses = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: proses.url(args, options),
    method: 'post',
})

proses.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/iterasi/{resep}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::proses
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1060
 * @route '/rilt/farmasi/penerimaan-resep/iterasi/{resep}'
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
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1060
 * @route '/rilt/farmasi/penerimaan-resep/iterasi/{resep}'
 */
proses.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: proses.url(args, options),
    method: 'post',
})
const iterasi = {
    proses: Object.assign(proses, proses),
}

export default iterasi
import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:62
 * @route '/rilt/apotek/penjualan_obat'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/apotek/penjualan_obat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:62
 * @route '/rilt/apotek/penjualan_obat'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:62
 * @route '/rilt/apotek/penjualan_obat'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::status
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:139
 * @route '/rilt/apotek/penjualan_obat/{resep}/status'
 */
export const status = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: status.url(args, options),
    method: 'post',
})

status.definition = {
    methods: ["post"],
    url: '/rilt/apotek/penjualan_obat/{resep}/status',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::status
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:139
 * @route '/rilt/apotek/penjualan_obat/{resep}/status'
 */
status.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return status.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::status
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:139
 * @route '/rilt/apotek/penjualan_obat/{resep}/status'
 */
status.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: status.url(args, options),
    method: 'post',
})
const penjualanObat = {
    save: Object.assign(save, save),
status: Object.assign(status, status),
}

export default penjualanObat
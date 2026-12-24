import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::telaah
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1202
 * @route '/rilt/farmasi/penerimaan-resep/bmhp/{layanan}/telaah'
 */
export const telaah = (args: { layanan: number | { id: number } } | [layanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: telaah.url(args, options),
    method: 'post',
})

telaah.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/bmhp/{layanan}/telaah',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::telaah
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1202
 * @route '/rilt/farmasi/penerimaan-resep/bmhp/{layanan}/telaah'
 */
telaah.url = (args: { layanan: number | { id: number } } | [layanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { layanan: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { layanan: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    layanan: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        layanan: typeof args.layanan === 'object'
                ? args.layanan.id
                : args.layanan,
                }

    return telaah.definition.url
            .replace('{layanan}', parsedArgs.layanan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::telaah
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1202
 * @route '/rilt/farmasi/penerimaan-resep/bmhp/{layanan}/telaah'
 */
telaah.post = (args: { layanan: number | { id: number } } | [layanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: telaah.url(args, options),
    method: 'post',
})
const bmhp = {
    telaah: Object.assign(telaah, telaah),
}

export default bmhp
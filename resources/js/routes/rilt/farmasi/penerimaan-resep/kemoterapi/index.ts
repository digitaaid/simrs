import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::aksi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1166
 * @route '/rilt/farmasi/penerimaan-resep/kemoterapi/{kemoterapi}/aksi'
 */
export const aksi = (args: { kemoterapi: number | { id: number } } | [kemoterapi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: aksi.url(args, options),
    method: 'post',
})

aksi.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/kemoterapi/{kemoterapi}/aksi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::aksi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1166
 * @route '/rilt/farmasi/penerimaan-resep/kemoterapi/{kemoterapi}/aksi'
 */
aksi.url = (args: { kemoterapi: number | { id: number } } | [kemoterapi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kemoterapi: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { kemoterapi: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    kemoterapi: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kemoterapi: typeof args.kemoterapi === 'object'
                ? args.kemoterapi.id
                : args.kemoterapi,
                }

    return aksi.definition.url
            .replace('{kemoterapi}', parsedArgs.kemoterapi.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::aksi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1166
 * @route '/rilt/farmasi/penerimaan-resep/kemoterapi/{kemoterapi}/aksi'
 */
aksi.post = (args: { kemoterapi: number | { id: number } } | [kemoterapi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: aksi.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::syncSatusehat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:921
 * @route '/rilt/farmasi/penerimaan-resep/kemoterapi/{kemoterapi}/sync-satusehat'
 */
export const syncSatusehat = (args: { kemoterapi: number | { id: number } } | [kemoterapi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncSatusehat.url(args, options),
    method: 'post',
})

syncSatusehat.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/kemoterapi/{kemoterapi}/sync-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::syncSatusehat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:921
 * @route '/rilt/farmasi/penerimaan-resep/kemoterapi/{kemoterapi}/sync-satusehat'
 */
syncSatusehat.url = (args: { kemoterapi: number | { id: number } } | [kemoterapi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kemoterapi: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { kemoterapi: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    kemoterapi: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kemoterapi: typeof args.kemoterapi === 'object'
                ? args.kemoterapi.id
                : args.kemoterapi,
                }

    return syncSatusehat.definition.url
            .replace('{kemoterapi}', parsedArgs.kemoterapi.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::syncSatusehat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:921
 * @route '/rilt/farmasi/penerimaan-resep/kemoterapi/{kemoterapi}/sync-satusehat'
 */
syncSatusehat.post = (args: { kemoterapi: number | { id: number } } | [kemoterapi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncSatusehat.url(args, options),
    method: 'post',
})
const kemoterapi = {
    aksi: Object.assign(aksi, aksi),
syncSatusehat: Object.assign(syncSatusehat, syncSatusehat),
}

export default kemoterapi
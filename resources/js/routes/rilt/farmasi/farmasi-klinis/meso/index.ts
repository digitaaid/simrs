import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1356
 * @route '/rilt/farmasi/farmasi-klinis/meso'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/farmasi-klinis/meso',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1356
 * @route '/rilt/farmasi/farmasi-klinis/meso'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1356
 * @route '/rilt/farmasi/farmasi-klinis/meso'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::destroy
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1383
 * @route '/rilt/farmasi/farmasi-klinis/meso/{meso}'
 */
export const destroy = (args: { meso: string | number | { id: string | number } } | [meso: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/farmasi/farmasi-klinis/meso/{meso}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::destroy
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1383
 * @route '/rilt/farmasi/farmasi-klinis/meso/{meso}'
 */
destroy.url = (args: { meso: string | number | { id: string | number } } | [meso: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { meso: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { meso: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    meso: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        meso: typeof args.meso === 'object'
                ? args.meso.id
                : args.meso,
                }

    return destroy.definition.url
            .replace('{meso}', parsedArgs.meso.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::destroy
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1383
 * @route '/rilt/farmasi/farmasi-klinis/meso/{meso}'
 */
destroy.delete = (args: { meso: string | number | { id: string | number } } | [meso: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const meso = {
    save: Object.assign(save, save),
destroy: Object.assign(destroy, destroy),
}

export default meso
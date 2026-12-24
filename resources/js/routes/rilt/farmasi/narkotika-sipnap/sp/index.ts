import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:423
 * @route '/rilt/farmasi/narkotika-sipnap/sp'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/narkotika-sipnap/sp',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:423
 * @route '/rilt/farmasi/narkotika-sipnap/sp'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:423
 * @route '/rilt/farmasi/narkotika-sipnap/sp'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::print
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:491
 * @route '/rilt/farmasi/narkotika-sipnap/sp/{pemesanan}/print'
 */
export const print = (args: { pemesanan: number | { id: number } } | [pemesanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(args, options),
    method: 'get',
})

print.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/narkotika-sipnap/sp/{pemesanan}/print',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::print
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:491
 * @route '/rilt/farmasi/narkotika-sipnap/sp/{pemesanan}/print'
 */
print.url = (args: { pemesanan: number | { id: number } } | [pemesanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return print.definition.url
            .replace('{pemesanan}', parsedArgs.pemesanan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::print
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:491
 * @route '/rilt/farmasi/narkotika-sipnap/sp/{pemesanan}/print'
 */
print.get = (args: { pemesanan: number | { id: number } } | [pemesanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::print
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:491
 * @route '/rilt/farmasi/narkotika-sipnap/sp/{pemesanan}/print'
 */
print.head = (args: { pemesanan: number | { id: number } } | [pemesanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print.url(args, options),
    method: 'head',
})
const sp = {
    save: Object.assign(save, save),
print: Object.assign(print, print),
}

export default sp
import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::request
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:576
 * @route '/rilt/farmasi/mutasi-depo'
 */
export const request = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: request.url(options),
    method: 'post',
})

request.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/mutasi-depo',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::request
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:576
 * @route '/rilt/farmasi/mutasi-depo'
 */
request.url = (options?: RouteQueryOptions) => {
    return request.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::request
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:576
 * @route '/rilt/farmasi/mutasi-depo'
 */
request.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: request.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::approve
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:592
 * @route '/rilt/farmasi/mutasi-depo/{mutasi}/approve'
 */
export const approve = (args: { mutasi: number | { id: number } } | [mutasi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approve.url(args, options),
    method: 'post',
})

approve.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/mutasi-depo/{mutasi}/approve',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::approve
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:592
 * @route '/rilt/farmasi/mutasi-depo/{mutasi}/approve'
 */
approve.url = (args: { mutasi: number | { id: number } } | [mutasi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { mutasi: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { mutasi: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    mutasi: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        mutasi: typeof args.mutasi === 'object'
                ? args.mutasi.id
                : args.mutasi,
                }

    return approve.definition.url
            .replace('{mutasi}', parsedArgs.mutasi.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::approve
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:592
 * @route '/rilt/farmasi/mutasi-depo/{mutasi}/approve'
 */
approve.post = (args: { mutasi: number | { id: number } } | [mutasi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approve.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::tolak
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:604
 * @route '/rilt/farmasi/mutasi-depo/{mutasi}/tolak'
 */
export const tolak = (args: { mutasi: number | { id: number } } | [mutasi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: tolak.url(args, options),
    method: 'post',
})

tolak.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/mutasi-depo/{mutasi}/tolak',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::tolak
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:604
 * @route '/rilt/farmasi/mutasi-depo/{mutasi}/tolak'
 */
tolak.url = (args: { mutasi: number | { id: number } } | [mutasi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { mutasi: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { mutasi: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    mutasi: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        mutasi: typeof args.mutasi === 'object'
                ? args.mutasi.id
                : args.mutasi,
                }

    return tolak.definition.url
            .replace('{mutasi}', parsedArgs.mutasi.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::tolak
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:604
 * @route '/rilt/farmasi/mutasi-depo/{mutasi}/tolak'
 */
tolak.post = (args: { mutasi: number | { id: number } } | [mutasi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: tolak.url(args, options),
    method: 'post',
})
const mutasiDepo = {
    request: Object.assign(request, request),
approve: Object.assign(approve, approve),
tolak: Object.assign(tolak, tolak),
}

export default mutasiDepo
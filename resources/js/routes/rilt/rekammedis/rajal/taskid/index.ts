import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cekBpjs
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:757
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/taskid/cek-bpjs'
 */
export const cekBpjs = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cekBpjs.url(args, options),
    method: 'post',
})

cekBpjs.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/taskid/cek-bpjs',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cekBpjs
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:757
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/taskid/cek-bpjs'
 */
cekBpjs.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return cekBpjs.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cekBpjs
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:757
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/taskid/cek-bpjs'
 */
cekBpjs.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cekBpjs.url(args, options),
    method: 'post',
})
const taskid = {
    cekBpjs: Object.assign(cekBpjs, cekBpjs),
}

export default taskid
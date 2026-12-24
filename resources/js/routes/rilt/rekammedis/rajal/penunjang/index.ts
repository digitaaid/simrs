import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
import expertise from './expertise'
import berkas from './berkas'
import hasil from './hasil'
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::show
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3117
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang'
 */
export const show = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/rekam-medis/rajal/{kodebooking}/penunjang',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::show
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3117
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang'
 */
show.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return show.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::show
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3117
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang'
 */
show.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::show
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:3117
 * @route '/rekam-medis/rajal/{kodebooking}/penunjang'
 */
show.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})
const penunjang = {
    show: Object.assign(show, show),
expertise: Object.assign(expertise, expertise),
berkas: Object.assign(berkas, berkas),
hasil: Object.assign(hasil, hasil),
}

export default penunjang
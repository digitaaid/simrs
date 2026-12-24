import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::destroy
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2669
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs/sep'
 */
export const destroy = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs/sep',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::destroy
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2669
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs/sep'
 */
destroy.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroy.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::destroy
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2669
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/berkas-bpjs/sep'
 */
destroy.delete = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const sep = {
    destroy: Object.assign(destroy, destroy),
}

export default sep
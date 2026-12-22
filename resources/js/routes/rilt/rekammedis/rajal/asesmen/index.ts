import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::save
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1198
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/asesmen'
 */
export const save = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(args, options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/asesmen',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::save
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1198
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/asesmen'
 */
save.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return save.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::save
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:1198
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/asesmen'
 */
save.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(args, options),
    method: 'post',
})
const asesmen = {
    save: Object.assign(save, save),
}

export default asesmen
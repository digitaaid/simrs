import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\KeperawatanRajalController::selesai
 * @see app/Http/Controllers/Rilt/KeperawatanRajalController.php:48
 * @route '/rilt/rajal/keperawatan/proses/{kodebooking}/selesai'
 */
export const selesai = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: selesai.url(args, options),
    method: 'post',
})

selesai.definition = {
    methods: ["post"],
    url: '/rilt/rajal/keperawatan/proses/{kodebooking}/selesai',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\KeperawatanRajalController::selesai
 * @see app/Http/Controllers/Rilt/KeperawatanRajalController.php:48
 * @route '/rilt/rajal/keperawatan/proses/{kodebooking}/selesai'
 */
selesai.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return selesai.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\KeperawatanRajalController::selesai
 * @see app/Http/Controllers/Rilt/KeperawatanRajalController.php:48
 * @route '/rilt/rajal/keperawatan/proses/{kodebooking}/selesai'
 */
selesai.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: selesai.url(args, options),
    method: 'post',
})
const proses = {
    selesai: Object.assign(selesai, selesai),
}

export default proses
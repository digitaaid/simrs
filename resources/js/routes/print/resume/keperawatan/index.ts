import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\RekamMedisController::ranap
 * @see app/Http/Controllers/RekamMedisController.php:595
 * @route '/ranap/resume-keperawatan/print/{kodebooking}'
 */
export const ranap = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(args, options),
    method: 'get',
})

ranap.definition = {
    methods: ["get","head"],
    url: '/ranap/resume-keperawatan/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::ranap
 * @see app/Http/Controllers/RekamMedisController.php:595
 * @route '/ranap/resume-keperawatan/print/{kodebooking}'
 */
ranap.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return ranap.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::ranap
 * @see app/Http/Controllers/RekamMedisController.php:595
 * @route '/ranap/resume-keperawatan/print/{kodebooking}'
 */
ranap.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::ranap
 * @see app/Http/Controllers/RekamMedisController.php:595
 * @route '/ranap/resume-keperawatan/print/{kodebooking}'
 */
ranap.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ranap.url(args, options),
    method: 'head',
})
const keperawatan = {
    ranap: Object.assign(ranap, ranap),
}

export default keperawatan
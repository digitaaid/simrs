import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Livewire\Rekammedis\RekamMedisIgdDetail::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisIgdDetail.php:7
 * @route '/livewire/rekam-medis/igd/{kodebooking}'
 */
export const detail = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: detail.url(args, options),
    method: 'get',
})

detail.definition = {
    methods: ["get","head"],
    url: '/livewire/rekam-medis/igd/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rekammedis\RekamMedisIgdDetail::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisIgdDetail.php:7
 * @route '/livewire/rekam-medis/igd/{kodebooking}'
 */
detail.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return detail.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Rekammedis\RekamMedisIgdDetail::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisIgdDetail.php:7
 * @route '/livewire/rekam-medis/igd/{kodebooking}'
 */
detail.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: detail.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Rekammedis\RekamMedisIgdDetail::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisIgdDetail.php:7
 * @route '/livewire/rekam-medis/igd/{kodebooking}'
 */
detail.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: detail.url(args, options),
    method: 'head',
})
const igd = {
    detail: Object.assign(detail, detail),
}

export default igd
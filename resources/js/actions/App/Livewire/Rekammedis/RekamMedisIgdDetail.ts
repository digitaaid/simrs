import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Livewire\Rekammedis\RekamMedisIgdDetail::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisIgdDetail.php:7
 * @route '/livewire/rekam-medis/igd/{kodebooking}'
 */
const RekamMedisIgdDetail = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RekamMedisIgdDetail.url(args, options),
    method: 'get',
})

RekamMedisIgdDetail.definition = {
    methods: ["get","head"],
    url: '/livewire/rekam-medis/igd/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rekammedis\RekamMedisIgdDetail::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisIgdDetail.php:7
 * @route '/livewire/rekam-medis/igd/{kodebooking}'
 */
RekamMedisIgdDetail.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return RekamMedisIgdDetail.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Rekammedis\RekamMedisIgdDetail::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisIgdDetail.php:7
 * @route '/livewire/rekam-medis/igd/{kodebooking}'
 */
RekamMedisIgdDetail.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RekamMedisIgdDetail.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Rekammedis\RekamMedisIgdDetail::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisIgdDetail.php:7
 * @route '/livewire/rekam-medis/igd/{kodebooking}'
 */
RekamMedisIgdDetail.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: RekamMedisIgdDetail.url(args, options),
    method: 'head',
})
export default RekamMedisIgdDetail
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Rekammedis\RekamMedisIgd::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisIgd.php:7
 * @route '/livewire/rekam-medis/igd'
 */
const RekamMedisIgd = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RekamMedisIgd.url(options),
    method: 'get',
})

RekamMedisIgd.definition = {
    methods: ["get","head"],
    url: '/livewire/rekam-medis/igd',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rekammedis\RekamMedisIgd::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisIgd.php:7
 * @route '/livewire/rekam-medis/igd'
 */
RekamMedisIgd.url = (options?: RouteQueryOptions) => {
    return RekamMedisIgd.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Rekammedis\RekamMedisIgd::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisIgd.php:7
 * @route '/livewire/rekam-medis/igd'
 */
RekamMedisIgd.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RekamMedisIgd.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Rekammedis\RekamMedisIgd::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisIgd.php:7
 * @route '/livewire/rekam-medis/igd'
 */
RekamMedisIgd.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: RekamMedisIgd.url(options),
    method: 'head',
})
export default RekamMedisIgd
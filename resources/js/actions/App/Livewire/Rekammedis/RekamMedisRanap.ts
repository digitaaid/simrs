import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Rekammedis\RekamMedisRanap::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRanap.php:7
 * @route '/livewire/rekam-medis/ranap'
 */
const RekamMedisRanap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RekamMedisRanap.url(options),
    method: 'get',
})

RekamMedisRanap.definition = {
    methods: ["get","head"],
    url: '/livewire/rekam-medis/ranap',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rekammedis\RekamMedisRanap::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRanap.php:7
 * @route '/livewire/rekam-medis/ranap'
 */
RekamMedisRanap.url = (options?: RouteQueryOptions) => {
    return RekamMedisRanap.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Rekammedis\RekamMedisRanap::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRanap.php:7
 * @route '/livewire/rekam-medis/ranap'
 */
RekamMedisRanap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RekamMedisRanap.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Rekammedis\RekamMedisRanap::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRanap.php:7
 * @route '/livewire/rekam-medis/ranap'
 */
RekamMedisRanap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: RekamMedisRanap.url(options),
    method: 'head',
})
export default RekamMedisRanap
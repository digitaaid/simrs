import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Rekammedis\RekamMedisRajal::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRajal.php:7
 * @route '/livewire/rekam-medis/rajal'
 */
const RekamMedisRajal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RekamMedisRajal.url(options),
    method: 'get',
})

RekamMedisRajal.definition = {
    methods: ["get","head"],
    url: '/livewire/rekam-medis/rajal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rekammedis\RekamMedisRajal::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRajal.php:7
 * @route '/livewire/rekam-medis/rajal'
 */
RekamMedisRajal.url = (options?: RouteQueryOptions) => {
    return RekamMedisRajal.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Rekammedis\RekamMedisRajal::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRajal.php:7
 * @route '/livewire/rekam-medis/rajal'
 */
RekamMedisRajal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RekamMedisRajal.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Rekammedis\RekamMedisRajal::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRajal.php:7
 * @route '/livewire/rekam-medis/rajal'
 */
RekamMedisRajal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: RekamMedisRajal.url(options),
    method: 'head',
})
export default RekamMedisRajal
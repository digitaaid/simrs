import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Igd\PendaftaranIgd::__invoke
 * @see app/Livewire/Igd/PendaftaranIgd.php:7
 * @route '/igd/pendaftaran'
 */
const PendaftaranIgd = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PendaftaranIgd.url(options),
    method: 'get',
})

PendaftaranIgd.definition = {
    methods: ["get","head"],
    url: '/igd/pendaftaran',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Igd\PendaftaranIgd::__invoke
 * @see app/Livewire/Igd/PendaftaranIgd.php:7
 * @route '/igd/pendaftaran'
 */
PendaftaranIgd.url = (options?: RouteQueryOptions) => {
    return PendaftaranIgd.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Igd\PendaftaranIgd::__invoke
 * @see app/Livewire/Igd/PendaftaranIgd.php:7
 * @route '/igd/pendaftaran'
 */
PendaftaranIgd.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PendaftaranIgd.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Igd\PendaftaranIgd::__invoke
 * @see app/Livewire/Igd/PendaftaranIgd.php:7
 * @route '/igd/pendaftaran'
 */
PendaftaranIgd.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PendaftaranIgd.url(options),
    method: 'head',
})
export default PendaftaranIgd
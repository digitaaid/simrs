import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Antrian\AnjunganAntrianMandiri::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianMandiri.php:7
 * @route '/livewire/anjunganantrian/mandiri'
 */
const AnjunganAntrianMandiri = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AnjunganAntrianMandiri.url(options),
    method: 'get',
})

AnjunganAntrianMandiri.definition = {
    methods: ["get","head"],
    url: '/livewire/anjunganantrian/mandiri',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Antrian\AnjunganAntrianMandiri::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianMandiri.php:7
 * @route '/livewire/anjunganantrian/mandiri'
 */
AnjunganAntrianMandiri.url = (options?: RouteQueryOptions) => {
    return AnjunganAntrianMandiri.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Antrian\AnjunganAntrianMandiri::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianMandiri.php:7
 * @route '/livewire/anjunganantrian/mandiri'
 */
AnjunganAntrianMandiri.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AnjunganAntrianMandiri.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Antrian\AnjunganAntrianMandiri::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianMandiri.php:7
 * @route '/livewire/anjunganantrian/mandiri'
 */
AnjunganAntrianMandiri.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: AnjunganAntrianMandiri.url(options),
    method: 'head',
})
export default AnjunganAntrianMandiri
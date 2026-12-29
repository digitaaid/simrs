import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Antrian\AnjunganAntrianCreate::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianCreate.php:7
 * @route '/livewire/anjunganantrian/create'
 */
const AnjunganAntrianCreate = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AnjunganAntrianCreate.url(options),
    method: 'get',
})

AnjunganAntrianCreate.definition = {
    methods: ["get","head"],
    url: '/livewire/anjunganantrian/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Antrian\AnjunganAntrianCreate::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianCreate.php:7
 * @route '/livewire/anjunganantrian/create'
 */
AnjunganAntrianCreate.url = (options?: RouteQueryOptions) => {
    return AnjunganAntrianCreate.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Antrian\AnjunganAntrianCreate::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianCreate.php:7
 * @route '/livewire/anjunganantrian/create'
 */
AnjunganAntrianCreate.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AnjunganAntrianCreate.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Antrian\AnjunganAntrianCreate::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianCreate.php:7
 * @route '/livewire/anjunganantrian/create'
 */
AnjunganAntrianCreate.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: AnjunganAntrianCreate.url(options),
    method: 'head',
})
export default AnjunganAntrianCreate
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Antrian\AnjunganAntrianBpjs::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianBpjs.php:7
 * @route '/anjunganantrian/bpjs'
 */
const AnjunganAntrianBpjs = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AnjunganAntrianBpjs.url(options),
    method: 'get',
})

AnjunganAntrianBpjs.definition = {
    methods: ["get","head"],
    url: '/anjunganantrian/bpjs',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Antrian\AnjunganAntrianBpjs::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianBpjs.php:7
 * @route '/anjunganantrian/bpjs'
 */
AnjunganAntrianBpjs.url = (options?: RouteQueryOptions) => {
    return AnjunganAntrianBpjs.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Antrian\AnjunganAntrianBpjs::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianBpjs.php:7
 * @route '/anjunganantrian/bpjs'
 */
AnjunganAntrianBpjs.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AnjunganAntrianBpjs.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Antrian\AnjunganAntrianBpjs::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianBpjs.php:7
 * @route '/anjunganantrian/bpjs'
 */
AnjunganAntrianBpjs.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: AnjunganAntrianBpjs.url(options),
    method: 'head',
})
export default AnjunganAntrianBpjs
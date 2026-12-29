import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Antrian\AnjunganAntrianUmum::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianUmum.php:7
 * @route '/livewire/anjunganantrian/umum'
 */
const AnjunganAntrianUmum = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AnjunganAntrianUmum.url(options),
    method: 'get',
})

AnjunganAntrianUmum.definition = {
    methods: ["get","head"],
    url: '/livewire/anjunganantrian/umum',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Antrian\AnjunganAntrianUmum::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianUmum.php:7
 * @route '/livewire/anjunganantrian/umum'
 */
AnjunganAntrianUmum.url = (options?: RouteQueryOptions) => {
    return AnjunganAntrianUmum.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Antrian\AnjunganAntrianUmum::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianUmum.php:7
 * @route '/livewire/anjunganantrian/umum'
 */
AnjunganAntrianUmum.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AnjunganAntrianUmum.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Antrian\AnjunganAntrianUmum::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianUmum.php:7
 * @route '/livewire/anjunganantrian/umum'
 */
AnjunganAntrianUmum.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: AnjunganAntrianUmum.url(options),
    method: 'head',
})
export default AnjunganAntrianUmum
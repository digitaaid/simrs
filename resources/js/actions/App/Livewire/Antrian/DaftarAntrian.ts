import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Antrian\DaftarAntrian::__invoke
 * @see app/Livewire/Antrian/DaftarAntrian.php:7
 * @route '/daftarantrian'
 */
const DaftarAntrian = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: DaftarAntrian.url(options),
    method: 'get',
})

DaftarAntrian.definition = {
    methods: ["get","head"],
    url: '/daftarantrian',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Antrian\DaftarAntrian::__invoke
 * @see app/Livewire/Antrian/DaftarAntrian.php:7
 * @route '/daftarantrian'
 */
DaftarAntrian.url = (options?: RouteQueryOptions) => {
    return DaftarAntrian.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Antrian\DaftarAntrian::__invoke
 * @see app/Livewire/Antrian/DaftarAntrian.php:7
 * @route '/daftarantrian'
 */
DaftarAntrian.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: DaftarAntrian.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Antrian\DaftarAntrian::__invoke
 * @see app/Livewire/Antrian/DaftarAntrian.php:7
 * @route '/daftarantrian'
 */
DaftarAntrian.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: DaftarAntrian.url(options),
    method: 'head',
})
export default DaftarAntrian
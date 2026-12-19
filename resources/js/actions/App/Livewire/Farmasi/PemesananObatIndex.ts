import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Farmasi\PemesananObatIndex::__invoke
 * @see app/Livewire/Farmasi/PemesananObatIndex.php:7
 * @route '/farmasi/pemesanan-obat'
 */
const PemesananObatIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PemesananObatIndex.url(options),
    method: 'get',
})

PemesananObatIndex.definition = {
    methods: ["get","head"],
    url: '/farmasi/pemesanan-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\PemesananObatIndex::__invoke
 * @see app/Livewire/Farmasi/PemesananObatIndex.php:7
 * @route '/farmasi/pemesanan-obat'
 */
PemesananObatIndex.url = (options?: RouteQueryOptions) => {
    return PemesananObatIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\PemesananObatIndex::__invoke
 * @see app/Livewire/Farmasi/PemesananObatIndex.php:7
 * @route '/farmasi/pemesanan-obat'
 */
PemesananObatIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PemesananObatIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\PemesananObatIndex::__invoke
 * @see app/Livewire/Farmasi/PemesananObatIndex.php:7
 * @route '/farmasi/pemesanan-obat'
 */
PemesananObatIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PemesananObatIndex.url(options),
    method: 'head',
})
export default PemesananObatIndex
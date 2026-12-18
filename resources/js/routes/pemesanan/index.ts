import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Farmasi\PemesananObatIndex::__invoke
 * @see app/Livewire/Farmasi/PemesananObatIndex.php:7
 * @route '/farmasi/pemesanan-obat'
 */
export const obat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: obat.url(options),
    method: 'get',
})

obat.definition = {
    methods: ["get","head"],
    url: '/farmasi/pemesanan-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\PemesananObatIndex::__invoke
 * @see app/Livewire/Farmasi/PemesananObatIndex.php:7
 * @route '/farmasi/pemesanan-obat'
 */
obat.url = (options?: RouteQueryOptions) => {
    return obat.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\PemesananObatIndex::__invoke
 * @see app/Livewire/Farmasi/PemesananObatIndex.php:7
 * @route '/farmasi/pemesanan-obat'
 */
obat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: obat.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\PemesananObatIndex::__invoke
 * @see app/Livewire/Farmasi/PemesananObatIndex.php:7
 * @route '/farmasi/pemesanan-obat'
 */
obat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: obat.url(options),
    method: 'head',
})
const pemesanan = {
    obat: Object.assign(obat, obat),
}

export default pemesanan
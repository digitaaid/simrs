import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Apotek\PenjualanObat::__invoke
 * @see app/Livewire/Apotek/PenjualanObat.php:7
 * @route '/apotek/penjualan_obat'
 */
export const obat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: obat.url(options),
    method: 'get',
})

obat.definition = {
    methods: ["get","head"],
    url: '/apotek/penjualan_obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Apotek\PenjualanObat::__invoke
 * @see app/Livewire/Apotek/PenjualanObat.php:7
 * @route '/apotek/penjualan_obat'
 */
obat.url = (options?: RouteQueryOptions) => {
    return obat.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Apotek\PenjualanObat::__invoke
 * @see app/Livewire/Apotek/PenjualanObat.php:7
 * @route '/apotek/penjualan_obat'
 */
obat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: obat.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Apotek\PenjualanObat::__invoke
 * @see app/Livewire/Apotek/PenjualanObat.php:7
 * @route '/apotek/penjualan_obat'
 */
obat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: obat.url(options),
    method: 'head',
})
const penjualan = {
    obat: Object.assign(obat, obat),
}

export default penjualan
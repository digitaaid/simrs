import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Keuangan\TransaksiKasirIndex::__invoke
 * @see app/Livewire/Keuangan/TransaksiKasirIndex.php:7
 * @route '/keuangan/transaksi-kasir'
 */
export const kasir = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kasir.url(options),
    method: 'get',
})

kasir.definition = {
    methods: ["get","head"],
    url: '/keuangan/transaksi-kasir',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Keuangan\TransaksiKasirIndex::__invoke
 * @see app/Livewire/Keuangan/TransaksiKasirIndex.php:7
 * @route '/keuangan/transaksi-kasir'
 */
kasir.url = (options?: RouteQueryOptions) => {
    return kasir.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Keuangan\TransaksiKasirIndex::__invoke
 * @see app/Livewire/Keuangan/TransaksiKasirIndex.php:7
 * @route '/keuangan/transaksi-kasir'
 */
kasir.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kasir.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Keuangan\TransaksiKasirIndex::__invoke
 * @see app/Livewire/Keuangan/TransaksiKasirIndex.php:7
 * @route '/keuangan/transaksi-kasir'
 */
kasir.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: kasir.url(options),
    method: 'head',
})
const transaksi = {
    kasir: Object.assign(kasir, kasir),
}

export default transaksi
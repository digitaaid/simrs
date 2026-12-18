import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Keuangan\TransaksiKasirIndex::__invoke
 * @see app/Livewire/Keuangan/TransaksiKasirIndex.php:7
 * @route '/keuangan/transaksi-kasir'
 */
const TransaksiKasirIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: TransaksiKasirIndex.url(options),
    method: 'get',
})

TransaksiKasirIndex.definition = {
    methods: ["get","head"],
    url: '/keuangan/transaksi-kasir',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Keuangan\TransaksiKasirIndex::__invoke
 * @see app/Livewire/Keuangan/TransaksiKasirIndex.php:7
 * @route '/keuangan/transaksi-kasir'
 */
TransaksiKasirIndex.url = (options?: RouteQueryOptions) => {
    return TransaksiKasirIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Keuangan\TransaksiKasirIndex::__invoke
 * @see app/Livewire/Keuangan/TransaksiKasirIndex.php:7
 * @route '/keuangan/transaksi-kasir'
 */
TransaksiKasirIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: TransaksiKasirIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Keuangan\TransaksiKasirIndex::__invoke
 * @see app/Livewire/Keuangan/TransaksiKasirIndex.php:7
 * @route '/keuangan/transaksi-kasir'
 */
TransaksiKasirIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: TransaksiKasirIndex.url(options),
    method: 'head',
})
export default TransaksiKasirIndex
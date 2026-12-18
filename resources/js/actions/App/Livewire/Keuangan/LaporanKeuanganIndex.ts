import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Keuangan\LaporanKeuanganIndex::__invoke
 * @see app/Livewire/Keuangan/LaporanKeuanganIndex.php:7
 * @route '/keuangan/laporan'
 */
const LaporanKeuanganIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LaporanKeuanganIndex.url(options),
    method: 'get',
})

LaporanKeuanganIndex.definition = {
    methods: ["get","head"],
    url: '/keuangan/laporan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Keuangan\LaporanKeuanganIndex::__invoke
 * @see app/Livewire/Keuangan/LaporanKeuanganIndex.php:7
 * @route '/keuangan/laporan'
 */
LaporanKeuanganIndex.url = (options?: RouteQueryOptions) => {
    return LaporanKeuanganIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Keuangan\LaporanKeuanganIndex::__invoke
 * @see app/Livewire/Keuangan/LaporanKeuanganIndex.php:7
 * @route '/keuangan/laporan'
 */
LaporanKeuanganIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LaporanKeuanganIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Keuangan\LaporanKeuanganIndex::__invoke
 * @see app/Livewire/Keuangan/LaporanKeuanganIndex.php:7
 * @route '/keuangan/laporan'
 */
LaporanKeuanganIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: LaporanKeuanganIndex.url(options),
    method: 'head',
})
export default LaporanKeuanganIndex
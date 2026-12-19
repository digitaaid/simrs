import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Farmasi\LaporanPengeluaranObatIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanPengeluaranObatIndex.php:7
 * @route '/farmasi/laporan-pengeluaran-obat'
 */
const LaporanPengeluaranObatIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LaporanPengeluaranObatIndex.url(options),
    method: 'get',
})

LaporanPengeluaranObatIndex.definition = {
    methods: ["get","head"],
    url: '/farmasi/laporan-pengeluaran-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\LaporanPengeluaranObatIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanPengeluaranObatIndex.php:7
 * @route '/farmasi/laporan-pengeluaran-obat'
 */
LaporanPengeluaranObatIndex.url = (options?: RouteQueryOptions) => {
    return LaporanPengeluaranObatIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\LaporanPengeluaranObatIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanPengeluaranObatIndex.php:7
 * @route '/farmasi/laporan-pengeluaran-obat'
 */
LaporanPengeluaranObatIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LaporanPengeluaranObatIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\LaporanPengeluaranObatIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanPengeluaranObatIndex.php:7
 * @route '/farmasi/laporan-pengeluaran-obat'
 */
LaporanPengeluaranObatIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: LaporanPengeluaranObatIndex.url(options),
    method: 'head',
})
export default LaporanPengeluaranObatIndex
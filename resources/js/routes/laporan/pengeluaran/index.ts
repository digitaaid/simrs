import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Farmasi\LaporanPengeluaranObatIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanPengeluaranObatIndex.php:7
 * @route '/farmasi/laporan-pengeluaran-obat'
 */
export const obat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: obat.url(options),
    method: 'get',
})

obat.definition = {
    methods: ["get","head"],
    url: '/farmasi/laporan-pengeluaran-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\LaporanPengeluaranObatIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanPengeluaranObatIndex.php:7
 * @route '/farmasi/laporan-pengeluaran-obat'
 */
obat.url = (options?: RouteQueryOptions) => {
    return obat.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\LaporanPengeluaranObatIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanPengeluaranObatIndex.php:7
 * @route '/farmasi/laporan-pengeluaran-obat'
 */
obat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: obat.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\LaporanPengeluaranObatIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanPengeluaranObatIndex.php:7
 * @route '/farmasi/laporan-pengeluaran-obat'
 */
obat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: obat.url(options),
    method: 'head',
})
const pengeluaran = {
    obat: Object.assign(obat, obat),
}

export default pengeluaran
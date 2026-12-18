import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Farmasi\RiwayatPengeluaranObatIndex::__invoke
 * @see app/Livewire/Farmasi/RiwayatPengeluaranObatIndex.php:7
 * @route '/farmasi/riwayat-pengeluaran-obat'
 */
const RiwayatPengeluaranObatIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RiwayatPengeluaranObatIndex.url(options),
    method: 'get',
})

RiwayatPengeluaranObatIndex.definition = {
    methods: ["get","head"],
    url: '/farmasi/riwayat-pengeluaran-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\RiwayatPengeluaranObatIndex::__invoke
 * @see app/Livewire/Farmasi/RiwayatPengeluaranObatIndex.php:7
 * @route '/farmasi/riwayat-pengeluaran-obat'
 */
RiwayatPengeluaranObatIndex.url = (options?: RouteQueryOptions) => {
    return RiwayatPengeluaranObatIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\RiwayatPengeluaranObatIndex::__invoke
 * @see app/Livewire/Farmasi/RiwayatPengeluaranObatIndex.php:7
 * @route '/farmasi/riwayat-pengeluaran-obat'
 */
RiwayatPengeluaranObatIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RiwayatPengeluaranObatIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\RiwayatPengeluaranObatIndex::__invoke
 * @see app/Livewire/Farmasi/RiwayatPengeluaranObatIndex.php:7
 * @route '/farmasi/riwayat-pengeluaran-obat'
 */
RiwayatPengeluaranObatIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: RiwayatPengeluaranObatIndex.url(options),
    method: 'head',
})
export default RiwayatPengeluaranObatIndex
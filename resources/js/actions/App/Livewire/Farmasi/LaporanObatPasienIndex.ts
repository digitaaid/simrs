import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Farmasi\LaporanObatPasienIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanObatPasienIndex.php:7
 * @route '/farmasi/laporan-obat-pasien'
 */
const LaporanObatPasienIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LaporanObatPasienIndex.url(options),
    method: 'get',
})

LaporanObatPasienIndex.definition = {
    methods: ["get","head"],
    url: '/farmasi/laporan-obat-pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\LaporanObatPasienIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanObatPasienIndex.php:7
 * @route '/farmasi/laporan-obat-pasien'
 */
LaporanObatPasienIndex.url = (options?: RouteQueryOptions) => {
    return LaporanObatPasienIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\LaporanObatPasienIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanObatPasienIndex.php:7
 * @route '/farmasi/laporan-obat-pasien'
 */
LaporanObatPasienIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LaporanObatPasienIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\LaporanObatPasienIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanObatPasienIndex.php:7
 * @route '/farmasi/laporan-obat-pasien'
 */
LaporanObatPasienIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: LaporanObatPasienIndex.url(options),
    method: 'head',
})
export default LaporanObatPasienIndex
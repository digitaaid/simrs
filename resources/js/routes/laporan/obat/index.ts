import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Farmasi\LaporanObatPasienIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanObatPasienIndex.php:7
 * @route '/farmasi/laporan-obat-pasien'
 */
export const pasien = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pasien.url(options),
    method: 'get',
})

pasien.definition = {
    methods: ["get","head"],
    url: '/farmasi/laporan-obat-pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\LaporanObatPasienIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanObatPasienIndex.php:7
 * @route '/farmasi/laporan-obat-pasien'
 */
pasien.url = (options?: RouteQueryOptions) => {
    return pasien.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\LaporanObatPasienIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanObatPasienIndex.php:7
 * @route '/farmasi/laporan-obat-pasien'
 */
pasien.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pasien.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\LaporanObatPasienIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanObatPasienIndex.php:7
 * @route '/farmasi/laporan-obat-pasien'
 */
pasien.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pasien.url(options),
    method: 'head',
})
const obat = {
    pasien: Object.assign(pasien, pasien),
}

export default obat
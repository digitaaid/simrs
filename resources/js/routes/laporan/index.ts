import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
import pengeluaran from './pengeluaran'
import obat from './obat'
/**
* @see \App\Livewire\Absensi\LaporanAbsensi::__invoke
 * @see app/Livewire/Absensi/LaporanAbsensi.php:7
 * @route '/laporan-absensi'
 */
export const absensi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: absensi.url(options),
    method: 'get',
})

absensi.definition = {
    methods: ["get","head"],
    url: '/laporan-absensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Absensi\LaporanAbsensi::__invoke
 * @see app/Livewire/Absensi/LaporanAbsensi.php:7
 * @route '/laporan-absensi'
 */
absensi.url = (options?: RouteQueryOptions) => {
    return absensi.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Absensi\LaporanAbsensi::__invoke
 * @see app/Livewire/Absensi/LaporanAbsensi.php:7
 * @route '/laporan-absensi'
 */
absensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: absensi.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Absensi\LaporanAbsensi::__invoke
 * @see app/Livewire/Absensi/LaporanAbsensi.php:7
 * @route '/laporan-absensi'
 */
absensi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: absensi.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Farmasi\LaporanResepIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanResepIndex.php:7
 * @route '/farmasi/laporan-resep'
 */
export const resep = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: resep.url(options),
    method: 'get',
})

resep.definition = {
    methods: ["get","head"],
    url: '/farmasi/laporan-resep',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\LaporanResepIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanResepIndex.php:7
 * @route '/farmasi/laporan-resep'
 */
resep.url = (options?: RouteQueryOptions) => {
    return resep.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\LaporanResepIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanResepIndex.php:7
 * @route '/farmasi/laporan-resep'
 */
resep.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: resep.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\LaporanResepIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanResepIndex.php:7
 * @route '/farmasi/laporan-resep'
 */
resep.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: resep.url(options),
    method: 'head',
})
const laporan = {
    absensi: Object.assign(absensi, absensi),
pengeluaran: Object.assign(pengeluaran, pengeluaran),
obat: Object.assign(obat, obat),
resep: Object.assign(resep, resep),
}

export default laporan
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Farmasi\LaporanResepIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanResepIndex.php:7
 * @route '/farmasi/laporan-resep'
 */
const LaporanResepIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LaporanResepIndex.url(options),
    method: 'get',
})

LaporanResepIndex.definition = {
    methods: ["get","head"],
    url: '/farmasi/laporan-resep',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\LaporanResepIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanResepIndex.php:7
 * @route '/farmasi/laporan-resep'
 */
LaporanResepIndex.url = (options?: RouteQueryOptions) => {
    return LaporanResepIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\LaporanResepIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanResepIndex.php:7
 * @route '/farmasi/laporan-resep'
 */
LaporanResepIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LaporanResepIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\LaporanResepIndex::__invoke
 * @see app/Livewire/Farmasi/LaporanResepIndex.php:7
 * @route '/farmasi/laporan-resep'
 */
LaporanResepIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: LaporanResepIndex.url(options),
    method: 'head',
})
export default LaporanResepIndex
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Farmasi\MutasiObatIndex::__invoke
 * @see app/Livewire/Farmasi/MutasiObatIndex.php:7
 * @route '/farmasi/mutasi-depo'
 */
const MutasiObatIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MutasiObatIndex.url(options),
    method: 'get',
})

MutasiObatIndex.definition = {
    methods: ["get","head"],
    url: '/farmasi/mutasi-depo',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\MutasiObatIndex::__invoke
 * @see app/Livewire/Farmasi/MutasiObatIndex.php:7
 * @route '/farmasi/mutasi-depo'
 */
MutasiObatIndex.url = (options?: RouteQueryOptions) => {
    return MutasiObatIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\MutasiObatIndex::__invoke
 * @see app/Livewire/Farmasi/MutasiObatIndex.php:7
 * @route '/farmasi/mutasi-depo'
 */
MutasiObatIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MutasiObatIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\MutasiObatIndex::__invoke
 * @see app/Livewire/Farmasi/MutasiObatIndex.php:7
 * @route '/farmasi/mutasi-depo'
 */
MutasiObatIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: MutasiObatIndex.url(options),
    method: 'head',
})
export default MutasiObatIndex
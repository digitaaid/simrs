import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Farmasi\MutasiObatIndex::__invoke
 * @see app/Livewire/Farmasi/MutasiObatIndex.php:7
 * @route '/farmasi/mutasi-depo'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/farmasi/mutasi-depo',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\MutasiObatIndex::__invoke
 * @see app/Livewire/Farmasi/MutasiObatIndex.php:7
 * @route '/farmasi/mutasi-depo'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\MutasiObatIndex::__invoke
 * @see app/Livewire/Farmasi/MutasiObatIndex.php:7
 * @route '/farmasi/mutasi-depo'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\MutasiObatIndex::__invoke
 * @see app/Livewire/Farmasi/MutasiObatIndex.php:7
 * @route '/farmasi/mutasi-depo'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const obat = {
    index: Object.assign(index, index),
}

export default obat
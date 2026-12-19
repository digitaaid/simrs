import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Farmasi\StokObatIndex::__invoke
 * @see app/Livewire/Farmasi/StokObatIndex.php:7
 * @route '/stokobat'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/stokobat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\StokObatIndex::__invoke
 * @see app/Livewire/Farmasi/StokObatIndex.php:7
 * @route '/stokobat'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\StokObatIndex::__invoke
 * @see app/Livewire/Farmasi/StokObatIndex.php:7
 * @route '/stokobat'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\StokObatIndex::__invoke
 * @see app/Livewire/Farmasi/StokObatIndex.php:7
 * @route '/stokobat'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const stokobat = {
    index: Object.assign(index, index),
}

export default stokobat
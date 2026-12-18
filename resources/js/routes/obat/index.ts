import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Farmasi\ObatIndex::__invoke
 * @see app/Livewire/Farmasi/ObatIndex.php:7
 * @route '/farmasi/obat'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/farmasi/obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\ObatIndex::__invoke
 * @see app/Livewire/Farmasi/ObatIndex.php:7
 * @route '/farmasi/obat'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\ObatIndex::__invoke
 * @see app/Livewire/Farmasi/ObatIndex.php:7
 * @route '/farmasi/obat'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\ObatIndex::__invoke
 * @see app/Livewire/Farmasi/ObatIndex.php:7
 * @route '/farmasi/obat'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const obat = {
    index: Object.assign(index, index),
}

export default obat
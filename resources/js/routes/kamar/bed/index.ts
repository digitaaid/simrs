import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Kamarbed\KamarBedIndex::__invoke
 * @see app/Livewire/Kamarbed/KamarBedIndex.php:7
 * @route '/kamar-bed'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/kamar-bed',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Kamarbed\KamarBedIndex::__invoke
 * @see app/Livewire/Kamarbed/KamarBedIndex.php:7
 * @route '/kamar-bed'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Kamarbed\KamarBedIndex::__invoke
 * @see app/Livewire/Kamarbed/KamarBedIndex.php:7
 * @route '/kamar-bed'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Kamarbed\KamarBedIndex::__invoke
 * @see app/Livewire/Kamarbed/KamarBedIndex.php:7
 * @route '/kamar-bed'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const bed = {
    index: Object.assign(index, index),
}

export default bed
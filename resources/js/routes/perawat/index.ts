import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Perawat\PerawatIndex::__invoke
 * @see app/Livewire/Perawat/PerawatIndex.php:7
 * @route '/perawat'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/perawat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Perawat\PerawatIndex::__invoke
 * @see app/Livewire/Perawat/PerawatIndex.php:7
 * @route '/perawat'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Perawat\PerawatIndex::__invoke
 * @see app/Livewire/Perawat/PerawatIndex.php:7
 * @route '/perawat'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Perawat\PerawatIndex::__invoke
 * @see app/Livewire/Perawat/PerawatIndex.php:7
 * @route '/perawat'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const perawat = {
    index: Object.assign(index, index),
}

export default perawat
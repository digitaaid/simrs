import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Dokter\DokterIndex::__invoke
 * @see app/Livewire/Dokter/DokterIndex.php:7
 * @route '/dokter'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/dokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Dokter\DokterIndex::__invoke
 * @see app/Livewire/Dokter/DokterIndex.php:7
 * @route '/dokter'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Dokter\DokterIndex::__invoke
 * @see app/Livewire/Dokter/DokterIndex.php:7
 * @route '/dokter'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Dokter\DokterIndex::__invoke
 * @see app/Livewire/Dokter/DokterIndex.php:7
 * @route '/dokter'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const dokter = {
    index: Object.assign(index, index),
}

export default dokter
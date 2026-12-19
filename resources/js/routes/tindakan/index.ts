import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Perawat\TindakanIndex::__invoke
 * @see app/Livewire/Perawat/TindakanIndex.php:7
 * @route '/tindakan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/tindakan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Perawat\TindakanIndex::__invoke
 * @see app/Livewire/Perawat/TindakanIndex.php:7
 * @route '/tindakan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Perawat\TindakanIndex::__invoke
 * @see app/Livewire/Perawat/TindakanIndex.php:7
 * @route '/tindakan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Perawat\TindakanIndex::__invoke
 * @see app/Livewire/Perawat/TindakanIndex.php:7
 * @route '/tindakan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const tindakan = {
    index: Object.assign(index, index),
}

export default tindakan
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Jaminan\JaminanIndex::__invoke
 * @see app/Livewire/Jaminan/JaminanIndex.php:7
 * @route '/jaminan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/jaminan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Jaminan\JaminanIndex::__invoke
 * @see app/Livewire/Jaminan/JaminanIndex.php:7
 * @route '/jaminan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Jaminan\JaminanIndex::__invoke
 * @see app/Livewire/Jaminan/JaminanIndex.php:7
 * @route '/jaminan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Jaminan\JaminanIndex::__invoke
 * @see app/Livewire/Jaminan/JaminanIndex.php:7
 * @route '/jaminan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const jaminan = {
    index: Object.assign(index, index),
}

export default jaminan
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Apoteker\ApotekerIndex::__invoke
 * @see app/Livewire/Apoteker/ApotekerIndex.php:7
 * @route '/apoteker'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/apoteker',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Apoteker\ApotekerIndex::__invoke
 * @see app/Livewire/Apoteker/ApotekerIndex.php:7
 * @route '/apoteker'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Apoteker\ApotekerIndex::__invoke
 * @see app/Livewire/Apoteker/ApotekerIndex.php:7
 * @route '/apoteker'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Apoteker\ApotekerIndex::__invoke
 * @see app/Livewire/Apoteker/ApotekerIndex.php:7
 * @route '/apoteker'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const apoteker = {
    index: Object.assign(index, index),
}

export default apoteker
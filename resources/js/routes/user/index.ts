import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\User\UserIndex::__invoke
 * @see app/Livewire/User/UserIndex.php:7
 * @route '/user'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/user',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\User\UserIndex::__invoke
 * @see app/Livewire/User/UserIndex.php:7
 * @route '/user'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\User\UserIndex::__invoke
 * @see app/Livewire/User/UserIndex.php:7
 * @route '/user'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\User\UserIndex::__invoke
 * @see app/Livewire/User/UserIndex.php:7
 * @route '/user'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const user = {
    index: Object.assign(index, index),
}

export default user
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\User\UserIndex::__invoke
 * @see app/Livewire/User/UserIndex.php:7
 * @route '/user'
 */
const UserIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: UserIndex.url(options),
    method: 'get',
})

UserIndex.definition = {
    methods: ["get","head"],
    url: '/user',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\User\UserIndex::__invoke
 * @see app/Livewire/User/UserIndex.php:7
 * @route '/user'
 */
UserIndex.url = (options?: RouteQueryOptions) => {
    return UserIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\User\UserIndex::__invoke
 * @see app/Livewire/User/UserIndex.php:7
 * @route '/user'
 */
UserIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: UserIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\User\UserIndex::__invoke
 * @see app/Livewire/User/UserIndex.php:7
 * @route '/user'
 */
UserIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: UserIndex.url(options),
    method: 'head',
})
export default UserIndex
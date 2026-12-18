import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\User\HomeIndex::__invoke
 * @see app/Livewire/User/HomeIndex.php:7
 * @route '/home'
 */
const HomeIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: HomeIndex.url(options),
    method: 'get',
})

HomeIndex.definition = {
    methods: ["get","head"],
    url: '/home',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\User\HomeIndex::__invoke
 * @see app/Livewire/User/HomeIndex.php:7
 * @route '/home'
 */
HomeIndex.url = (options?: RouteQueryOptions) => {
    return HomeIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\User\HomeIndex::__invoke
 * @see app/Livewire/User/HomeIndex.php:7
 * @route '/home'
 */
HomeIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: HomeIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\User\HomeIndex::__invoke
 * @see app/Livewire/User/HomeIndex.php:7
 * @route '/home'
 */
HomeIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: HomeIndex.url(options),
    method: 'head',
})
export default HomeIndex
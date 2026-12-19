import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Kemoterapi\KemoterapiIndex::__invoke
 * @see app/Livewire/Kemoterapi/KemoterapiIndex.php:7
 * @route '/kemoterapi'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/kemoterapi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Kemoterapi\KemoterapiIndex::__invoke
 * @see app/Livewire/Kemoterapi/KemoterapiIndex.php:7
 * @route '/kemoterapi'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Kemoterapi\KemoterapiIndex::__invoke
 * @see app/Livewire/Kemoterapi/KemoterapiIndex.php:7
 * @route '/kemoterapi'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Kemoterapi\KemoterapiIndex::__invoke
 * @see app/Livewire/Kemoterapi/KemoterapiIndex.php:7
 * @route '/kemoterapi'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const kemoterapi = {
    index: Object.assign(index, index),
}

export default kemoterapi
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Terminologi\TerminologiIndex::__invoke
 * @see app/Livewire/Terminologi/TerminologiIndex.php:7
 * @route '/terminologi'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/terminologi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Terminologi\TerminologiIndex::__invoke
 * @see app/Livewire/Terminologi/TerminologiIndex.php:7
 * @route '/terminologi'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Terminologi\TerminologiIndex::__invoke
 * @see app/Livewire/Terminologi/TerminologiIndex.php:7
 * @route '/terminologi'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Terminologi\TerminologiIndex::__invoke
 * @see app/Livewire/Terminologi/TerminologiIndex.php:7
 * @route '/terminologi'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const terminologi = {
    index: Object.assign(index, index),
}

export default terminologi
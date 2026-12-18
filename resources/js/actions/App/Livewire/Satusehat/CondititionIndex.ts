import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Satusehat\CondititionIndex::__invoke
 * @see app/Livewire/Satusehat/CondititionIndex.php:7
 * @route '/satusehat/condition'
 */
const CondititionIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: CondititionIndex.url(options),
    method: 'get',
})

CondititionIndex.definition = {
    methods: ["get","head"],
    url: '/satusehat/condition',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\CondititionIndex::__invoke
 * @see app/Livewire/Satusehat/CondititionIndex.php:7
 * @route '/satusehat/condition'
 */
CondititionIndex.url = (options?: RouteQueryOptions) => {
    return CondititionIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\CondititionIndex::__invoke
 * @see app/Livewire/Satusehat/CondititionIndex.php:7
 * @route '/satusehat/condition'
 */
CondititionIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: CondititionIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\CondititionIndex::__invoke
 * @see app/Livewire/Satusehat/CondititionIndex.php:7
 * @route '/satusehat/condition'
 */
CondititionIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: CondititionIndex.url(options),
    method: 'head',
})
export default CondititionIndex
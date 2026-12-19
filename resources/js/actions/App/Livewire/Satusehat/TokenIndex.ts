import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Satusehat\TokenIndex::__invoke
 * @see app/Livewire/Satusehat/TokenIndex.php:7
 * @route '/satusehat/token'
 */
const TokenIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: TokenIndex.url(options),
    method: 'get',
})

TokenIndex.definition = {
    methods: ["get","head"],
    url: '/satusehat/token',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\TokenIndex::__invoke
 * @see app/Livewire/Satusehat/TokenIndex.php:7
 * @route '/satusehat/token'
 */
TokenIndex.url = (options?: RouteQueryOptions) => {
    return TokenIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\TokenIndex::__invoke
 * @see app/Livewire/Satusehat/TokenIndex.php:7
 * @route '/satusehat/token'
 */
TokenIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: TokenIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\TokenIndex::__invoke
 * @see app/Livewire/Satusehat/TokenIndex.php:7
 * @route '/satusehat/token'
 */
TokenIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: TokenIndex.url(options),
    method: 'head',
})
export default TokenIndex
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Apoteker\ApotekerIndex::__invoke
 * @see app/Livewire/Apoteker/ApotekerIndex.php:7
 * @route '/apoteker'
 */
const ApotekerIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ApotekerIndex.url(options),
    method: 'get',
})

ApotekerIndex.definition = {
    methods: ["get","head"],
    url: '/apoteker',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Apoteker\ApotekerIndex::__invoke
 * @see app/Livewire/Apoteker/ApotekerIndex.php:7
 * @route '/apoteker'
 */
ApotekerIndex.url = (options?: RouteQueryOptions) => {
    return ApotekerIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Apoteker\ApotekerIndex::__invoke
 * @see app/Livewire/Apoteker/ApotekerIndex.php:7
 * @route '/apoteker'
 */
ApotekerIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ApotekerIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Apoteker\ApotekerIndex::__invoke
 * @see app/Livewire/Apoteker/ApotekerIndex.php:7
 * @route '/apoteker'
 */
ApotekerIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ApotekerIndex.url(options),
    method: 'head',
})
export default ApotekerIndex
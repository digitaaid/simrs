import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Terminologi\TerminologiIndex::__invoke
 * @see app/Livewire/Terminologi/TerminologiIndex.php:7
 * @route '/terminologi'
 */
const TerminologiIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: TerminologiIndex.url(options),
    method: 'get',
})

TerminologiIndex.definition = {
    methods: ["get","head"],
    url: '/terminologi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Terminologi\TerminologiIndex::__invoke
 * @see app/Livewire/Terminologi/TerminologiIndex.php:7
 * @route '/terminologi'
 */
TerminologiIndex.url = (options?: RouteQueryOptions) => {
    return TerminologiIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Terminologi\TerminologiIndex::__invoke
 * @see app/Livewire/Terminologi/TerminologiIndex.php:7
 * @route '/terminologi'
 */
TerminologiIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: TerminologiIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Terminologi\TerminologiIndex::__invoke
 * @see app/Livewire/Terminologi/TerminologiIndex.php:7
 * @route '/terminologi'
 */
TerminologiIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: TerminologiIndex.url(options),
    method: 'head',
})
export default TerminologiIndex
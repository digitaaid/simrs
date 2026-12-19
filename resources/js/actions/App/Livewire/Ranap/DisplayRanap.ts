import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Ranap\DisplayRanap::__invoke
 * @see app/Livewire/Ranap/DisplayRanap.php:7
 * @route '/displayranap'
 */
const DisplayRanap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: DisplayRanap.url(options),
    method: 'get',
})

DisplayRanap.definition = {
    methods: ["get","head"],
    url: '/displayranap',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Ranap\DisplayRanap::__invoke
 * @see app/Livewire/Ranap/DisplayRanap.php:7
 * @route '/displayranap'
 */
DisplayRanap.url = (options?: RouteQueryOptions) => {
    return DisplayRanap.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Ranap\DisplayRanap::__invoke
 * @see app/Livewire/Ranap/DisplayRanap.php:7
 * @route '/displayranap'
 */
DisplayRanap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: DisplayRanap.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Ranap\DisplayRanap::__invoke
 * @see app/Livewire/Ranap/DisplayRanap.php:7
 * @route '/displayranap'
 */
DisplayRanap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: DisplayRanap.url(options),
    method: 'head',
})
export default DisplayRanap
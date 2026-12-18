import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Jaminan\JaminanIndex::__invoke
 * @see app/Livewire/Jaminan/JaminanIndex.php:7
 * @route '/jaminan'
 */
const JaminanIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: JaminanIndex.url(options),
    method: 'get',
})

JaminanIndex.definition = {
    methods: ["get","head"],
    url: '/jaminan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Jaminan\JaminanIndex::__invoke
 * @see app/Livewire/Jaminan/JaminanIndex.php:7
 * @route '/jaminan'
 */
JaminanIndex.url = (options?: RouteQueryOptions) => {
    return JaminanIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Jaminan\JaminanIndex::__invoke
 * @see app/Livewire/Jaminan/JaminanIndex.php:7
 * @route '/jaminan'
 */
JaminanIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: JaminanIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Jaminan\JaminanIndex::__invoke
 * @see app/Livewire/Jaminan/JaminanIndex.php:7
 * @route '/jaminan'
 */
JaminanIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: JaminanIndex.url(options),
    method: 'head',
})
export default JaminanIndex
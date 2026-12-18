import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Kemoterapi\KemoterapiIndex::__invoke
 * @see app/Livewire/Kemoterapi/KemoterapiIndex.php:7
 * @route '/kemoterapi'
 */
const KemoterapiIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KemoterapiIndex.url(options),
    method: 'get',
})

KemoterapiIndex.definition = {
    methods: ["get","head"],
    url: '/kemoterapi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Kemoterapi\KemoterapiIndex::__invoke
 * @see app/Livewire/Kemoterapi/KemoterapiIndex.php:7
 * @route '/kemoterapi'
 */
KemoterapiIndex.url = (options?: RouteQueryOptions) => {
    return KemoterapiIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Kemoterapi\KemoterapiIndex::__invoke
 * @see app/Livewire/Kemoterapi/KemoterapiIndex.php:7
 * @route '/kemoterapi'
 */
KemoterapiIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KemoterapiIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Kemoterapi\KemoterapiIndex::__invoke
 * @see app/Livewire/Kemoterapi/KemoterapiIndex.php:7
 * @route '/kemoterapi'
 */
KemoterapiIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: KemoterapiIndex.url(options),
    method: 'head',
})
export default KemoterapiIndex
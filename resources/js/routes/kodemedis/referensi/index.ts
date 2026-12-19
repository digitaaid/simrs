import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Kodemedis\ReferensiKodemedisIndex::__invoke
 * @see app/Livewire/Kodemedis/ReferensiKodemedisIndex.php:7
 * @route '/kodemedis/referensi'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/kodemedis/referensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Kodemedis\ReferensiKodemedisIndex::__invoke
 * @see app/Livewire/Kodemedis/ReferensiKodemedisIndex.php:7
 * @route '/kodemedis/referensi'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Kodemedis\ReferensiKodemedisIndex::__invoke
 * @see app/Livewire/Kodemedis/ReferensiKodemedisIndex.php:7
 * @route '/kodemedis/referensi'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Kodemedis\ReferensiKodemedisIndex::__invoke
 * @see app/Livewire/Kodemedis/ReferensiKodemedisIndex.php:7
 * @route '/kodemedis/referensi'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const referensi = {
    index: Object.assign(index, index),
}

export default referensi
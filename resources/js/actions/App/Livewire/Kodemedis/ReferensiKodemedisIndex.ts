import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Kodemedis\ReferensiKodemedisIndex::__invoke
 * @see app/Livewire/Kodemedis/ReferensiKodemedisIndex.php:7
 * @route '/kodemedis/referensi'
 */
const ReferensiKodemedisIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ReferensiKodemedisIndex.url(options),
    method: 'get',
})

ReferensiKodemedisIndex.definition = {
    methods: ["get","head"],
    url: '/kodemedis/referensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Kodemedis\ReferensiKodemedisIndex::__invoke
 * @see app/Livewire/Kodemedis/ReferensiKodemedisIndex.php:7
 * @route '/kodemedis/referensi'
 */
ReferensiKodemedisIndex.url = (options?: RouteQueryOptions) => {
    return ReferensiKodemedisIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Kodemedis\ReferensiKodemedisIndex::__invoke
 * @see app/Livewire/Kodemedis/ReferensiKodemedisIndex.php:7
 * @route '/kodemedis/referensi'
 */
ReferensiKodemedisIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ReferensiKodemedisIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Kodemedis\ReferensiKodemedisIndex::__invoke
 * @see app/Livewire/Kodemedis/ReferensiKodemedisIndex.php:7
 * @route '/kodemedis/referensi'
 */
ReferensiKodemedisIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ReferensiKodemedisIndex.url(options),
    method: 'head',
})
export default ReferensiKodemedisIndex
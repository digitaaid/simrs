import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Aplicares\ReferensiKamarIndex::__invoke
 * @see app/Livewire/Bpjs/Aplicares/ReferensiKamarIndex.php:7
 * @route '/bpjs/aplicare/refkelas'
 */
const ReferensiKamarIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ReferensiKamarIndex.url(options),
    method: 'get',
})

ReferensiKamarIndex.definition = {
    methods: ["get","head"],
    url: '/bpjs/aplicare/refkelas',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Aplicares\ReferensiKamarIndex::__invoke
 * @see app/Livewire/Bpjs/Aplicares/ReferensiKamarIndex.php:7
 * @route '/bpjs/aplicare/refkelas'
 */
ReferensiKamarIndex.url = (options?: RouteQueryOptions) => {
    return ReferensiKamarIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Aplicares\ReferensiKamarIndex::__invoke
 * @see app/Livewire/Bpjs/Aplicares/ReferensiKamarIndex.php:7
 * @route '/bpjs/aplicare/refkelas'
 */
ReferensiKamarIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ReferensiKamarIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Aplicares\ReferensiKamarIndex::__invoke
 * @see app/Livewire/Bpjs/Aplicares/ReferensiKamarIndex.php:7
 * @route '/bpjs/aplicare/refkelas'
 */
ReferensiKamarIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ReferensiKamarIndex.url(options),
    method: 'head',
})
export default ReferensiKamarIndex
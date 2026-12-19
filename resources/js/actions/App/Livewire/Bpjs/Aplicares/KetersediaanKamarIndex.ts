import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Aplicares\KetersediaanKamarIndex::__invoke
 * @see app/Livewire/Bpjs/Aplicares/KetersediaanKamarIndex.php:7
 * @route '/bpjs/aplicare/ketersediaankamar'
 */
const KetersediaanKamarIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KetersediaanKamarIndex.url(options),
    method: 'get',
})

KetersediaanKamarIndex.definition = {
    methods: ["get","head"],
    url: '/bpjs/aplicare/ketersediaankamar',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Aplicares\KetersediaanKamarIndex::__invoke
 * @see app/Livewire/Bpjs/Aplicares/KetersediaanKamarIndex.php:7
 * @route '/bpjs/aplicare/ketersediaankamar'
 */
KetersediaanKamarIndex.url = (options?: RouteQueryOptions) => {
    return KetersediaanKamarIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Aplicares\KetersediaanKamarIndex::__invoke
 * @see app/Livewire/Bpjs/Aplicares/KetersediaanKamarIndex.php:7
 * @route '/bpjs/aplicare/ketersediaankamar'
 */
KetersediaanKamarIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KetersediaanKamarIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Aplicares\KetersediaanKamarIndex::__invoke
 * @see app/Livewire/Bpjs/Aplicares/KetersediaanKamarIndex.php:7
 * @route '/bpjs/aplicare/ketersediaankamar'
 */
KetersediaanKamarIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: KetersediaanKamarIndex.url(options),
    method: 'head',
})
export default KetersediaanKamarIndex
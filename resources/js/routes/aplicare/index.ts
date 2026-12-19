import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Aplicares\ReferensiKamarIndex::__invoke
 * @see app/Livewire/Bpjs/Aplicares/ReferensiKamarIndex.php:7
 * @route '/bpjs/aplicare/refkelas'
 */
export const refkelas = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refkelas.url(options),
    method: 'get',
})

refkelas.definition = {
    methods: ["get","head"],
    url: '/bpjs/aplicare/refkelas',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Aplicares\ReferensiKamarIndex::__invoke
 * @see app/Livewire/Bpjs/Aplicares/ReferensiKamarIndex.php:7
 * @route '/bpjs/aplicare/refkelas'
 */
refkelas.url = (options?: RouteQueryOptions) => {
    return refkelas.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Aplicares\ReferensiKamarIndex::__invoke
 * @see app/Livewire/Bpjs/Aplicares/ReferensiKamarIndex.php:7
 * @route '/bpjs/aplicare/refkelas'
 */
refkelas.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refkelas.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Aplicares\ReferensiKamarIndex::__invoke
 * @see app/Livewire/Bpjs/Aplicares/ReferensiKamarIndex.php:7
 * @route '/bpjs/aplicare/refkelas'
 */
refkelas.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refkelas.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Bpjs\Aplicares\KetersediaanKamarIndex::__invoke
 * @see app/Livewire/Bpjs/Aplicares/KetersediaanKamarIndex.php:7
 * @route '/bpjs/aplicare/ketersediaankamar'
 */
export const ketersediaankamar = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ketersediaankamar.url(options),
    method: 'get',
})

ketersediaankamar.definition = {
    methods: ["get","head"],
    url: '/bpjs/aplicare/ketersediaankamar',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Aplicares\KetersediaanKamarIndex::__invoke
 * @see app/Livewire/Bpjs/Aplicares/KetersediaanKamarIndex.php:7
 * @route '/bpjs/aplicare/ketersediaankamar'
 */
ketersediaankamar.url = (options?: RouteQueryOptions) => {
    return ketersediaankamar.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Aplicares\KetersediaanKamarIndex::__invoke
 * @see app/Livewire/Bpjs/Aplicares/KetersediaanKamarIndex.php:7
 * @route '/bpjs/aplicare/ketersediaankamar'
 */
ketersediaankamar.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ketersediaankamar.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Aplicares\KetersediaanKamarIndex::__invoke
 * @see app/Livewire/Bpjs/Aplicares/KetersediaanKamarIndex.php:7
 * @route '/bpjs/aplicare/ketersediaankamar'
 */
ketersediaankamar.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ketersediaankamar.url(options),
    method: 'head',
})
const aplicare = {
    refkelas: Object.assign(refkelas, refkelas),
ketersediaankamar: Object.assign(ketersediaankamar, ketersediaankamar),
}

export default aplicare
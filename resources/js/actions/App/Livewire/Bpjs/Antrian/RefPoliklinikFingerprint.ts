import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Antrian\RefPoliklinikFingerprint::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefPoliklinikFingerprint.php:7
 * @route '/bpjs/antrian/refpoliklinik-fingerprint'
 */
const RefPoliklinikFingerprint = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RefPoliklinikFingerprint.url(options),
    method: 'get',
})

RefPoliklinikFingerprint.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/refpoliklinik-fingerprint',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Antrian\RefPoliklinikFingerprint::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefPoliklinikFingerprint.php:7
 * @route '/bpjs/antrian/refpoliklinik-fingerprint'
 */
RefPoliklinikFingerprint.url = (options?: RouteQueryOptions) => {
    return RefPoliklinikFingerprint.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Antrian\RefPoliklinikFingerprint::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefPoliklinikFingerprint.php:7
 * @route '/bpjs/antrian/refpoliklinik-fingerprint'
 */
RefPoliklinikFingerprint.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RefPoliklinikFingerprint.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Antrian\RefPoliklinikFingerprint::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefPoliklinikFingerprint.php:7
 * @route '/bpjs/antrian/refpoliklinik-fingerprint'
 */
RefPoliklinikFingerprint.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: RefPoliklinikFingerprint.url(options),
    method: 'head',
})
export default RefPoliklinikFingerprint
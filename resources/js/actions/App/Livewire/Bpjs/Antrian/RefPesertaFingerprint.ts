import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Antrian\RefPesertaFingerprint::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefPesertaFingerprint.php:7
 * @route '/bpjs/antrian/refpeserta-fingerprint'
 */
const RefPesertaFingerprint = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RefPesertaFingerprint.url(options),
    method: 'get',
})

RefPesertaFingerprint.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/refpeserta-fingerprint',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Antrian\RefPesertaFingerprint::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefPesertaFingerprint.php:7
 * @route '/bpjs/antrian/refpeserta-fingerprint'
 */
RefPesertaFingerprint.url = (options?: RouteQueryOptions) => {
    return RefPesertaFingerprint.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Antrian\RefPesertaFingerprint::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefPesertaFingerprint.php:7
 * @route '/bpjs/antrian/refpeserta-fingerprint'
 */
RefPesertaFingerprint.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RefPesertaFingerprint.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Antrian\RefPesertaFingerprint::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefPesertaFingerprint.php:7
 * @route '/bpjs/antrian/refpeserta-fingerprint'
 */
RefPesertaFingerprint.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: RefPesertaFingerprint.url(options),
    method: 'head',
})
export default RefPesertaFingerprint
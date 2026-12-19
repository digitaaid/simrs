import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Antrian\RefPesertaFingerprint::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefPesertaFingerprint.php:7
 * @route '/bpjs/antrian/refpeserta-fingerprint'
 */
export const fingerprint = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: fingerprint.url(options),
    method: 'get',
})

fingerprint.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/refpeserta-fingerprint',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Antrian\RefPesertaFingerprint::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefPesertaFingerprint.php:7
 * @route '/bpjs/antrian/refpeserta-fingerprint'
 */
fingerprint.url = (options?: RouteQueryOptions) => {
    return fingerprint.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Antrian\RefPesertaFingerprint::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefPesertaFingerprint.php:7
 * @route '/bpjs/antrian/refpeserta-fingerprint'
 */
fingerprint.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: fingerprint.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Antrian\RefPesertaFingerprint::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefPesertaFingerprint.php:7
 * @route '/bpjs/antrian/refpeserta-fingerprint'
 */
fingerprint.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: fingerprint.url(options),
    method: 'head',
})
const refpeserta = {
    fingerprint: Object.assign(fingerprint, fingerprint),
}

export default refpeserta
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Vclaim\SuratKontrol::__invoke
 * @see app/Livewire/Bpjs/Vclaim/SuratKontrol.php:7
 * @route '/bpjs/vclaim/surat-kontrol'
 */
const SuratKontrol = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: SuratKontrol.url(options),
    method: 'get',
})

SuratKontrol.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/surat-kontrol',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Vclaim\SuratKontrol::__invoke
 * @see app/Livewire/Bpjs/Vclaim/SuratKontrol.php:7
 * @route '/bpjs/vclaim/surat-kontrol'
 */
SuratKontrol.url = (options?: RouteQueryOptions) => {
    return SuratKontrol.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\SuratKontrol::__invoke
 * @see app/Livewire/Bpjs/Vclaim/SuratKontrol.php:7
 * @route '/bpjs/vclaim/surat-kontrol'
 */
SuratKontrol.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: SuratKontrol.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\SuratKontrol::__invoke
 * @see app/Livewire/Bpjs/Vclaim/SuratKontrol.php:7
 * @route '/bpjs/vclaim/surat-kontrol'
 */
SuratKontrol.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: SuratKontrol.url(options),
    method: 'head',
})
export default SuratKontrol
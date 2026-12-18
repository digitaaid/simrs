import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Vclaim\Referensi::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Referensi.php:7
 * @route '/bpjs/vclaim/referensi'
 */
const Referensi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: Referensi.url(options),
    method: 'get',
})

Referensi.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/referensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Vclaim\Referensi::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Referensi.php:7
 * @route '/bpjs/vclaim/referensi'
 */
Referensi.url = (options?: RouteQueryOptions) => {
    return Referensi.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\Referensi::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Referensi.php:7
 * @route '/bpjs/vclaim/referensi'
 */
Referensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: Referensi.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\Referensi::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Referensi.php:7
 * @route '/bpjs/vclaim/referensi'
 */
Referensi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: Referensi.url(options),
    method: 'head',
})
export default Referensi
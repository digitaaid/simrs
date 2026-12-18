import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Vclaim\Peserta::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Peserta.php:7
 * @route '/bpjs/vclaim/peserta-bpjs'
 */
const Peserta = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: Peserta.url(options),
    method: 'get',
})

Peserta.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/peserta-bpjs',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Vclaim\Peserta::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Peserta.php:7
 * @route '/bpjs/vclaim/peserta-bpjs'
 */
Peserta.url = (options?: RouteQueryOptions) => {
    return Peserta.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\Peserta::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Peserta.php:7
 * @route '/bpjs/vclaim/peserta-bpjs'
 */
Peserta.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: Peserta.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\Peserta::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Peserta.php:7
 * @route '/bpjs/vclaim/peserta-bpjs'
 */
Peserta.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: Peserta.url(options),
    method: 'head',
})
export default Peserta
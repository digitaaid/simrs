import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Vclaim\Rujukan::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Rujukan.php:7
 * @route '/bpjs/vclaim/rujukan'
 */
const Rujukan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: Rujukan.url(options),
    method: 'get',
})

Rujukan.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/rujukan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Vclaim\Rujukan::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Rujukan.php:7
 * @route '/bpjs/vclaim/rujukan'
 */
Rujukan.url = (options?: RouteQueryOptions) => {
    return Rujukan.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\Rujukan::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Rujukan.php:7
 * @route '/bpjs/vclaim/rujukan'
 */
Rujukan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: Rujukan.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\Rujukan::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Rujukan.php:7
 * @route '/bpjs/vclaim/rujukan'
 */
Rujukan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: Rujukan.url(options),
    method: 'head',
})
export default Rujukan
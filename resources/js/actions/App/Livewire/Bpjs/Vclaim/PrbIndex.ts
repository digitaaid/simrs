import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Vclaim\PrbIndex::__invoke
 * @see app/Livewire/Bpjs/Vclaim/PrbIndex.php:7
 * @route '/vclaim/prb'
 */
const PrbIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PrbIndex.url(options),
    method: 'get',
})

PrbIndex.definition = {
    methods: ["get","head"],
    url: '/vclaim/prb',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Vclaim\PrbIndex::__invoke
 * @see app/Livewire/Bpjs/Vclaim/PrbIndex.php:7
 * @route '/vclaim/prb'
 */
PrbIndex.url = (options?: RouteQueryOptions) => {
    return PrbIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\PrbIndex::__invoke
 * @see app/Livewire/Bpjs/Vclaim/PrbIndex.php:7
 * @route '/vclaim/prb'
 */
PrbIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PrbIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\PrbIndex::__invoke
 * @see app/Livewire/Bpjs/Vclaim/PrbIndex.php:7
 * @route '/vclaim/prb'
 */
PrbIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PrbIndex.url(options),
    method: 'head',
})
export default PrbIndex
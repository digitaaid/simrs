import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Vclaim\Sep::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Sep.php:7
 * @route '/bpjs/vclaim/sep'
 */
const Sep = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: Sep.url(options),
    method: 'get',
})

Sep.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/sep',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Vclaim\Sep::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Sep.php:7
 * @route '/bpjs/vclaim/sep'
 */
Sep.url = (options?: RouteQueryOptions) => {
    return Sep.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\Sep::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Sep.php:7
 * @route '/bpjs/vclaim/sep'
 */
Sep.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: Sep.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\Sep::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Sep.php:7
 * @route '/bpjs/vclaim/sep'
 */
Sep.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: Sep.url(options),
    method: 'head',
})
export default Sep
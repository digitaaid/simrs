import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Vclaim\LembarPengajuanKlaim::__invoke
 * @see app/Livewire/Bpjs/Vclaim/LembarPengajuanKlaim.php:7
 * @route '/lpk'
 */
const LembarPengajuanKlaim = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LembarPengajuanKlaim.url(options),
    method: 'get',
})

LembarPengajuanKlaim.definition = {
    methods: ["get","head"],
    url: '/lpk',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Vclaim\LembarPengajuanKlaim::__invoke
 * @see app/Livewire/Bpjs/Vclaim/LembarPengajuanKlaim.php:7
 * @route '/lpk'
 */
LembarPengajuanKlaim.url = (options?: RouteQueryOptions) => {
    return LembarPengajuanKlaim.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\LembarPengajuanKlaim::__invoke
 * @see app/Livewire/Bpjs/Vclaim/LembarPengajuanKlaim.php:7
 * @route '/lpk'
 */
LembarPengajuanKlaim.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LembarPengajuanKlaim.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\LembarPengajuanKlaim::__invoke
 * @see app/Livewire/Bpjs/Vclaim/LembarPengajuanKlaim.php:7
 * @route '/lpk'
 */
LembarPengajuanKlaim.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: LembarPengajuanKlaim.url(options),
    method: 'head',
})
export default LembarPengajuanKlaim
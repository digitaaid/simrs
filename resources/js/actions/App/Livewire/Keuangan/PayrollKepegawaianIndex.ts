import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Keuangan\PayrollKepegawaianIndex::__invoke
 * @see app/Livewire/Keuangan/PayrollKepegawaianIndex.php:7
 * @route '/keuangan/kepegawaian'
 */
const PayrollKepegawaianIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PayrollKepegawaianIndex.url(options),
    method: 'get',
})

PayrollKepegawaianIndex.definition = {
    methods: ["get","head"],
    url: '/keuangan/kepegawaian',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Keuangan\PayrollKepegawaianIndex::__invoke
 * @see app/Livewire/Keuangan/PayrollKepegawaianIndex.php:7
 * @route '/keuangan/kepegawaian'
 */
PayrollKepegawaianIndex.url = (options?: RouteQueryOptions) => {
    return PayrollKepegawaianIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Keuangan\PayrollKepegawaianIndex::__invoke
 * @see app/Livewire/Keuangan/PayrollKepegawaianIndex.php:7
 * @route '/keuangan/kepegawaian'
 */
PayrollKepegawaianIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PayrollKepegawaianIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Keuangan\PayrollKepegawaianIndex::__invoke
 * @see app/Livewire/Keuangan/PayrollKepegawaianIndex.php:7
 * @route '/keuangan/kepegawaian'
 */
PayrollKepegawaianIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PayrollKepegawaianIndex.url(options),
    method: 'head',
})
export default PayrollKepegawaianIndex
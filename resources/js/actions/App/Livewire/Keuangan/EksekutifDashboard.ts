import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Keuangan\EksekutifDashboard::__invoke
 * @see app/Livewire/Keuangan/EksekutifDashboard.php:7
 * @route '/keuangan/dashboard'
 */
const EksekutifDashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: EksekutifDashboard.url(options),
    method: 'get',
})

EksekutifDashboard.definition = {
    methods: ["get","head"],
    url: '/keuangan/dashboard',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Keuangan\EksekutifDashboard::__invoke
 * @see app/Livewire/Keuangan/EksekutifDashboard.php:7
 * @route '/keuangan/dashboard'
 */
EksekutifDashboard.url = (options?: RouteQueryOptions) => {
    return EksekutifDashboard.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Keuangan\EksekutifDashboard::__invoke
 * @see app/Livewire/Keuangan/EksekutifDashboard.php:7
 * @route '/keuangan/dashboard'
 */
EksekutifDashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: EksekutifDashboard.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Keuangan\EksekutifDashboard::__invoke
 * @see app/Livewire/Keuangan/EksekutifDashboard.php:7
 * @route '/keuangan/dashboard'
 */
EksekutifDashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: EksekutifDashboard.url(options),
    method: 'head',
})
export default EksekutifDashboard
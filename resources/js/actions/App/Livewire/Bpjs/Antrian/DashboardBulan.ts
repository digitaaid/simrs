import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Antrian\DashboardBulan::__invoke
 * @see app/Livewire/Bpjs/Antrian/DashboardBulan.php:7
 * @route '/bpjs/antrian/dashboardbulan'
 */
const DashboardBulan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: DashboardBulan.url(options),
    method: 'get',
})

DashboardBulan.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/dashboardbulan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Antrian\DashboardBulan::__invoke
 * @see app/Livewire/Bpjs/Antrian/DashboardBulan.php:7
 * @route '/bpjs/antrian/dashboardbulan'
 */
DashboardBulan.url = (options?: RouteQueryOptions) => {
    return DashboardBulan.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Antrian\DashboardBulan::__invoke
 * @see app/Livewire/Bpjs/Antrian/DashboardBulan.php:7
 * @route '/bpjs/antrian/dashboardbulan'
 */
DashboardBulan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: DashboardBulan.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Antrian\DashboardBulan::__invoke
 * @see app/Livewire/Bpjs/Antrian/DashboardBulan.php:7
 * @route '/bpjs/antrian/dashboardbulan'
 */
DashboardBulan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: DashboardBulan.url(options),
    method: 'head',
})
export default DashboardBulan
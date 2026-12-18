import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Antrian\DashboardTanggal::__invoke
 * @see app/Livewire/Bpjs/Antrian/DashboardTanggal.php:7
 * @route '/bpjs/antrian/dashboardtanggal'
 */
const DashboardTanggal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: DashboardTanggal.url(options),
    method: 'get',
})

DashboardTanggal.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/dashboardtanggal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Antrian\DashboardTanggal::__invoke
 * @see app/Livewire/Bpjs/Antrian/DashboardTanggal.php:7
 * @route '/bpjs/antrian/dashboardtanggal'
 */
DashboardTanggal.url = (options?: RouteQueryOptions) => {
    return DashboardTanggal.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Antrian\DashboardTanggal::__invoke
 * @see app/Livewire/Bpjs/Antrian/DashboardTanggal.php:7
 * @route '/bpjs/antrian/dashboardtanggal'
 */
DashboardTanggal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: DashboardTanggal.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Antrian\DashboardTanggal::__invoke
 * @see app/Livewire/Bpjs/Antrian/DashboardTanggal.php:7
 * @route '/bpjs/antrian/dashboardtanggal'
 */
DashboardTanggal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: DashboardTanggal.url(options),
    method: 'head',
})
export default DashboardTanggal
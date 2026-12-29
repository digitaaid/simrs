import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Pendaftaran\DashboardPendaftaran::__invoke
 * @see app/Livewire/Pendaftaran/DashboardPendaftaran.php:7
 * @route '/livewire/dashboard'
 */
const DashboardPendaftaran = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: DashboardPendaftaran.url(options),
    method: 'get',
})

DashboardPendaftaran.definition = {
    methods: ["get","head"],
    url: '/livewire/dashboard',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Pendaftaran\DashboardPendaftaran::__invoke
 * @see app/Livewire/Pendaftaran/DashboardPendaftaran.php:7
 * @route '/livewire/dashboard'
 */
DashboardPendaftaran.url = (options?: RouteQueryOptions) => {
    return DashboardPendaftaran.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Pendaftaran\DashboardPendaftaran::__invoke
 * @see app/Livewire/Pendaftaran/DashboardPendaftaran.php:7
 * @route '/livewire/dashboard'
 */
DashboardPendaftaran.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: DashboardPendaftaran.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Pendaftaran\DashboardPendaftaran::__invoke
 * @see app/Livewire/Pendaftaran/DashboardPendaftaran.php:7
 * @route '/livewire/dashboard'
 */
DashboardPendaftaran.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: DashboardPendaftaran.url(options),
    method: 'head',
})
export default DashboardPendaftaran
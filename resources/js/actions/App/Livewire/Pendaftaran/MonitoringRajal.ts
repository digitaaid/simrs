import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Pendaftaran\MonitoringRajal::__invoke
 * @see app/Livewire/Pendaftaran/MonitoringRajal.php:7
 * @route '/livewire/monitoring-rajal'
 */
const MonitoringRajal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MonitoringRajal.url(options),
    method: 'get',
})

MonitoringRajal.definition = {
    methods: ["get","head"],
    url: '/livewire/monitoring-rajal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Pendaftaran\MonitoringRajal::__invoke
 * @see app/Livewire/Pendaftaran/MonitoringRajal.php:7
 * @route '/livewire/monitoring-rajal'
 */
MonitoringRajal.url = (options?: RouteQueryOptions) => {
    return MonitoringRajal.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Pendaftaran\MonitoringRajal::__invoke
 * @see app/Livewire/Pendaftaran/MonitoringRajal.php:7
 * @route '/livewire/monitoring-rajal'
 */
MonitoringRajal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MonitoringRajal.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Pendaftaran\MonitoringRajal::__invoke
 * @see app/Livewire/Pendaftaran/MonitoringRajal.php:7
 * @route '/livewire/monitoring-rajal'
 */
MonitoringRajal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: MonitoringRajal.url(options),
    method: 'head',
})
export default MonitoringRajal
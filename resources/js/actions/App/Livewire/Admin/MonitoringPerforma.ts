import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Admin\MonitoringPerforma::__invoke
 * @see app/Livewire/Admin/MonitoringPerforma.php:7
 * @route '/monitoring-performa'
 */
const MonitoringPerforma = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MonitoringPerforma.url(options),
    method: 'get',
})

MonitoringPerforma.definition = {
    methods: ["get","head"],
    url: '/monitoring-performa',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Admin\MonitoringPerforma::__invoke
 * @see app/Livewire/Admin/MonitoringPerforma.php:7
 * @route '/monitoring-performa'
 */
MonitoringPerforma.url = (options?: RouteQueryOptions) => {
    return MonitoringPerforma.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Admin\MonitoringPerforma::__invoke
 * @see app/Livewire/Admin/MonitoringPerforma.php:7
 * @route '/monitoring-performa'
 */
MonitoringPerforma.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MonitoringPerforma.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Admin\MonitoringPerforma::__invoke
 * @see app/Livewire/Admin/MonitoringPerforma.php:7
 * @route '/monitoring-performa'
 */
MonitoringPerforma.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: MonitoringPerforma.url(options),
    method: 'head',
})
export default MonitoringPerforma
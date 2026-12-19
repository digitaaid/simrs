import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringDataKlaim::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringDataKlaim.php:7
 * @route '/bpjs/vclaim/monitoring-data-klaim'
 */
const MonitoringDataKlaim = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MonitoringDataKlaim.url(options),
    method: 'get',
})

MonitoringDataKlaim.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/monitoring-data-klaim',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringDataKlaim::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringDataKlaim.php:7
 * @route '/bpjs/vclaim/monitoring-data-klaim'
 */
MonitoringDataKlaim.url = (options?: RouteQueryOptions) => {
    return MonitoringDataKlaim.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringDataKlaim::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringDataKlaim.php:7
 * @route '/bpjs/vclaim/monitoring-data-klaim'
 */
MonitoringDataKlaim.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MonitoringDataKlaim.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringDataKlaim::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringDataKlaim.php:7
 * @route '/bpjs/vclaim/monitoring-data-klaim'
 */
MonitoringDataKlaim.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: MonitoringDataKlaim.url(options),
    method: 'head',
})
export default MonitoringDataKlaim
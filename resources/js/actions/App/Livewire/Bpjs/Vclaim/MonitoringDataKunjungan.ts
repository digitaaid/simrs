import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringDataKunjungan::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringDataKunjungan.php:7
 * @route '/bpjs/vclaim/monitoring-data-kunjungan'
 */
const MonitoringDataKunjungan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MonitoringDataKunjungan.url(options),
    method: 'get',
})

MonitoringDataKunjungan.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/monitoring-data-kunjungan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringDataKunjungan::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringDataKunjungan.php:7
 * @route '/bpjs/vclaim/monitoring-data-kunjungan'
 */
MonitoringDataKunjungan.url = (options?: RouteQueryOptions) => {
    return MonitoringDataKunjungan.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringDataKunjungan::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringDataKunjungan.php:7
 * @route '/bpjs/vclaim/monitoring-data-kunjungan'
 */
MonitoringDataKunjungan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MonitoringDataKunjungan.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringDataKunjungan::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringDataKunjungan.php:7
 * @route '/bpjs/vclaim/monitoring-data-kunjungan'
 */
MonitoringDataKunjungan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: MonitoringDataKunjungan.url(options),
    method: 'head',
})
export default MonitoringDataKunjungan
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringPelayananPeserta::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringPelayananPeserta.php:7
 * @route '/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
const MonitoringPelayananPeserta = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MonitoringPelayananPeserta.url(options),
    method: 'get',
})

MonitoringPelayananPeserta.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/monitoring-pelayanan-peserta',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringPelayananPeserta::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringPelayananPeserta.php:7
 * @route '/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
MonitoringPelayananPeserta.url = (options?: RouteQueryOptions) => {
    return MonitoringPelayananPeserta.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringPelayananPeserta::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringPelayananPeserta.php:7
 * @route '/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
MonitoringPelayananPeserta.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MonitoringPelayananPeserta.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringPelayananPeserta::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringPelayananPeserta.php:7
 * @route '/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
MonitoringPelayananPeserta.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: MonitoringPelayananPeserta.url(options),
    method: 'head',
})
export default MonitoringPelayananPeserta
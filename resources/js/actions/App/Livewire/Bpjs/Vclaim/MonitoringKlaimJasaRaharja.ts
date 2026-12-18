import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringKlaimJasaRaharja::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringKlaimJasaRaharja.php:7
 * @route '/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
const MonitoringKlaimJasaRaharja = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MonitoringKlaimJasaRaharja.url(options),
    method: 'get',
})

MonitoringKlaimJasaRaharja.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/monitoring-klaim-jasa-raharja',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringKlaimJasaRaharja::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringKlaimJasaRaharja.php:7
 * @route '/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
MonitoringKlaimJasaRaharja.url = (options?: RouteQueryOptions) => {
    return MonitoringKlaimJasaRaharja.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringKlaimJasaRaharja::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringKlaimJasaRaharja.php:7
 * @route '/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
MonitoringKlaimJasaRaharja.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MonitoringKlaimJasaRaharja.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringKlaimJasaRaharja::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringKlaimJasaRaharja.php:7
 * @route '/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
MonitoringKlaimJasaRaharja.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: MonitoringKlaimJasaRaharja.url(options),
    method: 'head',
})
export default MonitoringKlaimJasaRaharja
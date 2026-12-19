import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringDataKunjungan::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringDataKunjungan.php:7
 * @route '/bpjs/vclaim/monitoring-data-kunjungan'
 */
export const datakunjungan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: datakunjungan.url(options),
    method: 'get',
})

datakunjungan.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/monitoring-data-kunjungan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringDataKunjungan::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringDataKunjungan.php:7
 * @route '/bpjs/vclaim/monitoring-data-kunjungan'
 */
datakunjungan.url = (options?: RouteQueryOptions) => {
    return datakunjungan.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringDataKunjungan::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringDataKunjungan.php:7
 * @route '/bpjs/vclaim/monitoring-data-kunjungan'
 */
datakunjungan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: datakunjungan.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringDataKunjungan::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringDataKunjungan.php:7
 * @route '/bpjs/vclaim/monitoring-data-kunjungan'
 */
datakunjungan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: datakunjungan.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringDataKlaim::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringDataKlaim.php:7
 * @route '/bpjs/vclaim/monitoring-data-klaim'
 */
export const dataklaim = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dataklaim.url(options),
    method: 'get',
})

dataklaim.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/monitoring-data-klaim',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringDataKlaim::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringDataKlaim.php:7
 * @route '/bpjs/vclaim/monitoring-data-klaim'
 */
dataklaim.url = (options?: RouteQueryOptions) => {
    return dataklaim.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringDataKlaim::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringDataKlaim.php:7
 * @route '/bpjs/vclaim/monitoring-data-klaim'
 */
dataklaim.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dataklaim.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringDataKlaim::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringDataKlaim.php:7
 * @route '/bpjs/vclaim/monitoring-data-klaim'
 */
dataklaim.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dataklaim.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringPelayananPeserta::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringPelayananPeserta.php:7
 * @route '/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
export const pelayananpeserta = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pelayananpeserta.url(options),
    method: 'get',
})

pelayananpeserta.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/monitoring-pelayanan-peserta',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringPelayananPeserta::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringPelayananPeserta.php:7
 * @route '/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
pelayananpeserta.url = (options?: RouteQueryOptions) => {
    return pelayananpeserta.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringPelayananPeserta::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringPelayananPeserta.php:7
 * @route '/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
pelayananpeserta.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pelayananpeserta.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringPelayananPeserta::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringPelayananPeserta.php:7
 * @route '/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
pelayananpeserta.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pelayananpeserta.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringKlaimJasaRaharja::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringKlaimJasaRaharja.php:7
 * @route '/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
export const klaimjasaraharja = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: klaimjasaraharja.url(options),
    method: 'get',
})

klaimjasaraharja.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/monitoring-klaim-jasa-raharja',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringKlaimJasaRaharja::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringKlaimJasaRaharja.php:7
 * @route '/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
klaimjasaraharja.url = (options?: RouteQueryOptions) => {
    return klaimjasaraharja.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringKlaimJasaRaharja::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringKlaimJasaRaharja.php:7
 * @route '/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
klaimjasaraharja.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: klaimjasaraharja.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\MonitoringKlaimJasaRaharja::__invoke
 * @see app/Livewire/Bpjs/Vclaim/MonitoringKlaimJasaRaharja.php:7
 * @route '/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
klaimjasaraharja.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: klaimjasaraharja.url(options),
    method: 'head',
})
const monitoring = {
    datakunjungan: Object.assign(datakunjungan, datakunjungan),
dataklaim: Object.assign(dataklaim, dataklaim),
pelayananpeserta: Object.assign(pelayananpeserta, pelayananpeserta),
klaimjasaraharja: Object.assign(klaimjasaraharja, klaimjasaraharja),
}

export default monitoring
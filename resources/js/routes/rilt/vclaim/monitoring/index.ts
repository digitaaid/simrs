import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::kunjungan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:48
 * @route '/rilt/bpjs/vclaim/monitoring-data-kunjungan'
 */
export const kunjungan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kunjungan.url(options),
    method: 'get',
})

kunjungan.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/vclaim/monitoring-data-kunjungan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::kunjungan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:48
 * @route '/rilt/bpjs/vclaim/monitoring-data-kunjungan'
 */
kunjungan.url = (options?: RouteQueryOptions) => {
    return kunjungan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::kunjungan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:48
 * @route '/rilt/bpjs/vclaim/monitoring-data-kunjungan'
 */
kunjungan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kunjungan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::kunjungan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:48
 * @route '/rilt/bpjs/vclaim/monitoring-data-kunjungan'
 */
kunjungan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: kunjungan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::klaim
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:77
 * @route '/rilt/bpjs/vclaim/monitoring-data-klaim'
 */
export const klaim = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: klaim.url(options),
    method: 'get',
})

klaim.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/vclaim/monitoring-data-klaim',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::klaim
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:77
 * @route '/rilt/bpjs/vclaim/monitoring-data-klaim'
 */
klaim.url = (options?: RouteQueryOptions) => {
    return klaim.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::klaim
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:77
 * @route '/rilt/bpjs/vclaim/monitoring-data-klaim'
 */
klaim.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: klaim.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::klaim
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:77
 * @route '/rilt/bpjs/vclaim/monitoring-data-klaim'
 */
klaim.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: klaim.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::peserta
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:114
 * @route '/rilt/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
export const peserta = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: peserta.url(options),
    method: 'get',
})

peserta.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/vclaim/monitoring-pelayanan-peserta',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::peserta
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:114
 * @route '/rilt/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
peserta.url = (options?: RouteQueryOptions) => {
    return peserta.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::peserta
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:114
 * @route '/rilt/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
peserta.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: peserta.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::peserta
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:114
 * @route '/rilt/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
peserta.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: peserta.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::jasaraharja
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:147
 * @route '/rilt/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
export const jasaraharja = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: jasaraharja.url(options),
    method: 'get',
})

jasaraharja.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/vclaim/monitoring-klaim-jasa-raharja',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::jasaraharja
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:147
 * @route '/rilt/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
jasaraharja.url = (options?: RouteQueryOptions) => {
    return jasaraharja.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::jasaraharja
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:147
 * @route '/rilt/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
jasaraharja.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: jasaraharja.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::jasaraharja
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:147
 * @route '/rilt/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
jasaraharja.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: jasaraharja.url(options),
    method: 'head',
})
const monitoring = {
    kunjungan: Object.assign(kunjungan, kunjungan),
klaim: Object.assign(klaim, klaim),
peserta: Object.assign(peserta, peserta),
jasaraharja: Object.assign(jasaraharja, jasaraharja),
}

export default monitoring
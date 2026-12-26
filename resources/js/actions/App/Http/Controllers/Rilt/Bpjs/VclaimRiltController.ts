import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpk
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:20
 * @route '/lpk'
 */
export const lpk = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lpk.url(options),
    method: 'get',
})

lpk.definition = {
    methods: ["get","head"],
    url: '/lpk',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpk
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:20
 * @route '/lpk'
 */
lpk.url = (options?: RouteQueryOptions) => {
    return lpk.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpk
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:20
 * @route '/lpk'
 */
lpk.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lpk.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpk
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:20
 * @route '/lpk'
 */
lpk.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: lpk.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKunjungan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:62
 * @route '/bpjs/vclaim/monitoring-data-kunjungan'
 */
export const monitoringDataKunjungan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringDataKunjungan.url(options),
    method: 'get',
})

monitoringDataKunjungan.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/monitoring-data-kunjungan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKunjungan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:62
 * @route '/bpjs/vclaim/monitoring-data-kunjungan'
 */
monitoringDataKunjungan.url = (options?: RouteQueryOptions) => {
    return monitoringDataKunjungan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKunjungan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:62
 * @route '/bpjs/vclaim/monitoring-data-kunjungan'
 */
monitoringDataKunjungan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringDataKunjungan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKunjungan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:62
 * @route '/bpjs/vclaim/monitoring-data-kunjungan'
 */
monitoringDataKunjungan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: monitoringDataKunjungan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKlaim
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:103
 * @route '/bpjs/vclaim/monitoring-data-klaim'
 */
export const monitoringDataKlaim = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringDataKlaim.url(options),
    method: 'get',
})

monitoringDataKlaim.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/monitoring-data-klaim',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKlaim
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:103
 * @route '/bpjs/vclaim/monitoring-data-klaim'
 */
monitoringDataKlaim.url = (options?: RouteQueryOptions) => {
    return monitoringDataKlaim.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKlaim
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:103
 * @route '/bpjs/vclaim/monitoring-data-klaim'
 */
monitoringDataKlaim.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringDataKlaim.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKlaim
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:103
 * @route '/bpjs/vclaim/monitoring-data-klaim'
 */
monitoringDataKlaim.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: monitoringDataKlaim.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringPelayananPeserta
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:153
 * @route '/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
export const monitoringPelayananPeserta = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringPelayananPeserta.url(options),
    method: 'get',
})

monitoringPelayananPeserta.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/monitoring-pelayanan-peserta',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringPelayananPeserta
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:153
 * @route '/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
monitoringPelayananPeserta.url = (options?: RouteQueryOptions) => {
    return monitoringPelayananPeserta.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringPelayananPeserta
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:153
 * @route '/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
monitoringPelayananPeserta.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringPelayananPeserta.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringPelayananPeserta
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:153
 * @route '/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
monitoringPelayananPeserta.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: monitoringPelayananPeserta.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringKlaimJasaRaharja
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:198
 * @route '/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
export const monitoringKlaimJasaRaharja = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringKlaimJasaRaharja.url(options),
    method: 'get',
})

monitoringKlaimJasaRaharja.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/monitoring-klaim-jasa-raharja',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringKlaimJasaRaharja
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:198
 * @route '/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
monitoringKlaimJasaRaharja.url = (options?: RouteQueryOptions) => {
    return monitoringKlaimJasaRaharja.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringKlaimJasaRaharja
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:198
 * @route '/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
monitoringKlaimJasaRaharja.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringKlaimJasaRaharja.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringKlaimJasaRaharja
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:198
 * @route '/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
monitoringKlaimJasaRaharja.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: monitoringKlaimJasaRaharja.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pesertaBpjs
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:247
 * @route '/bpjs/vclaim/peserta-bpjs'
 */
export const pesertaBpjs = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pesertaBpjs.url(options),
    method: 'get',
})

pesertaBpjs.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/peserta-bpjs',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pesertaBpjs
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:247
 * @route '/bpjs/vclaim/peserta-bpjs'
 */
pesertaBpjs.url = (options?: RouteQueryOptions) => {
    return pesertaBpjs.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pesertaBpjs
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:247
 * @route '/bpjs/vclaim/peserta-bpjs'
 */
pesertaBpjs.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pesertaBpjs.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pesertaBpjs
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:247
 * @route '/bpjs/vclaim/peserta-bpjs'
 */
pesertaBpjs.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pesertaBpjs.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::prb
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:289
 * @route '/vclaim/prb'
 */
export const prb = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: prb.url(options),
    method: 'get',
})

prb.definition = {
    methods: ["get","head"],
    url: '/vclaim/prb',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::prb
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:289
 * @route '/vclaim/prb'
 */
prb.url = (options?: RouteQueryOptions) => {
    return prb.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::prb
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:289
 * @route '/vclaim/prb'
 */
prb.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: prb.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::prb
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:289
 * @route '/vclaim/prb'
 */
prb.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: prb.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::prbAction
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:327
 * @route '/vclaim/prb/action'
 */
export const prbAction = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: prbAction.url(options),
    method: 'post',
})

prbAction.definition = {
    methods: ["post"],
    url: '/vclaim/prb/action',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::prbAction
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:327
 * @route '/vclaim/prb/action'
 */
prbAction.url = (options?: RouteQueryOptions) => {
    return prbAction.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::prbAction
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:327
 * @route '/vclaim/prb/action'
 */
prbAction.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: prbAction.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::referensi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:408
 * @route '/bpjs/vclaim/referensi'
 */
export const referensi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: referensi.url(options),
    method: 'get',
})

referensi.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/referensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::referensi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:408
 * @route '/bpjs/vclaim/referensi'
 */
referensi.url = (options?: RouteQueryOptions) => {
    return referensi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::referensi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:408
 * @route '/bpjs/vclaim/referensi'
 */
referensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: referensi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::referensi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:408
 * @route '/bpjs/vclaim/referensi'
 */
referensi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: referensi.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::referensiSearch
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:417
 * @route '/bpjs/vclaim/referensi/search'
 */
export const referensiSearch = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: referensiSearch.url(options),
    method: 'post',
})

referensiSearch.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/referensi/search',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::referensiSearch
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:417
 * @route '/bpjs/vclaim/referensi/search'
 */
referensiSearch.url = (options?: RouteQueryOptions) => {
    return referensiSearch.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::referensiSearch
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:417
 * @route '/bpjs/vclaim/referensi/search'
 */
referensiSearch.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: referensiSearch.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrol
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:467
 * @route '/bpjs/vclaim/surat-kontrol'
 */
export const suratKontrol = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: suratKontrol.url(options),
    method: 'get',
})

suratKontrol.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/surat-kontrol',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrol
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:467
 * @route '/bpjs/vclaim/surat-kontrol'
 */
suratKontrol.url = (options?: RouteQueryOptions) => {
    return suratKontrol.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrol
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:467
 * @route '/bpjs/vclaim/surat-kontrol'
 */
suratKontrol.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: suratKontrol.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrol
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:467
 * @route '/bpjs/vclaim/surat-kontrol'
 */
suratKontrol.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: suratKontrol.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:515
 * @route '/bpjs/vclaim/surat-kontrol'
 */
export const suratKontrolDelete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: suratKontrolDelete.url(options),
    method: 'delete',
})

suratKontrolDelete.definition = {
    methods: ["delete"],
    url: '/bpjs/vclaim/surat-kontrol',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:515
 * @route '/bpjs/vclaim/surat-kontrol'
 */
suratKontrolDelete.url = (options?: RouteQueryOptions) => {
    return suratKontrolDelete.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:515
 * @route '/bpjs/vclaim/surat-kontrol'
 */
suratKontrolDelete.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: suratKontrolDelete.url(options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:546
 * @route '/bpjs/vclaim/rujukan'
 */
export const rujukan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rujukan.url(options),
    method: 'get',
})

rujukan.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/rujukan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:546
 * @route '/bpjs/vclaim/rujukan'
 */
rujukan.url = (options?: RouteQueryOptions) => {
    return rujukan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:546
 * @route '/bpjs/vclaim/rujukan'
 */
rujukan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rujukan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:546
 * @route '/bpjs/vclaim/rujukan'
 */
rujukan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rujukan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:625
 * @route '/bpjs/vclaim/sep'
 */
export const sep = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sep.url(options),
    method: 'get',
})

sep.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/sep',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:625
 * @route '/bpjs/vclaim/sep'
 */
sep.url = (options?: RouteQueryOptions) => {
    return sep.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:625
 * @route '/bpjs/vclaim/sep'
 */
sep.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sep.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:625
 * @route '/bpjs/vclaim/sep'
 */
sep.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: sep.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepDetail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:743
 * @route '/bpjs/vclaim/sep/detail'
 */
export const sepDetail = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepDetail.url(options),
    method: 'post',
})

sepDetail.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/detail',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepDetail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:743
 * @route '/bpjs/vclaim/sep/detail'
 */
sepDetail.url = (options?: RouteQueryOptions) => {
    return sepDetail.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepDetail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:743
 * @route '/bpjs/vclaim/sep/detail'
 */
sepDetail.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepDetail.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepLastByRujukan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:771
 * @route '/bpjs/vclaim/sep/last-by-rujukan'
 */
export const sepLastByRujukan = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepLastByRujukan.url(options),
    method: 'post',
})

sepLastByRujukan.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/last-by-rujukan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepLastByRujukan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:771
 * @route '/bpjs/vclaim/sep/last-by-rujukan'
 */
sepLastByRujukan.url = (options?: RouteQueryOptions) => {
    return sepLastByRujukan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepLastByRujukan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:771
 * @route '/bpjs/vclaim/sep/last-by-rujukan'
 */
sepLastByRujukan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepLastByRujukan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:799
 * @route '/bpjs/vclaim/sep/insert'
 */
export const sepInsert = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepInsert.url(options),
    method: 'post',
})

sepInsert.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/insert',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:799
 * @route '/bpjs/vclaim/sep/insert'
 */
sepInsert.url = (options?: RouteQueryOptions) => {
    return sepInsert.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:799
 * @route '/bpjs/vclaim/sep/insert'
 */
sepInsert.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepInsert.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepUpdate
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:867
 * @route '/bpjs/vclaim/sep/update'
 */
export const sepUpdate = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepUpdate.url(options),
    method: 'post',
})

sepUpdate.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/update',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepUpdate
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:867
 * @route '/bpjs/vclaim/sep/update'
 */
sepUpdate.url = (options?: RouteQueryOptions) => {
    return sepUpdate.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepUpdate
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:867
 * @route '/bpjs/vclaim/sep/update'
 */
sepUpdate.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepUpdate.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepUpdatePulang
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:964
 * @route '/bpjs/vclaim/sep/update-pulang'
 */
export const sepUpdatePulang = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepUpdatePulang.url(options),
    method: 'post',
})

sepUpdatePulang.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/update-pulang',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepUpdatePulang
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:964
 * @route '/bpjs/vclaim/sep/update-pulang'
 */
sepUpdatePulang.url = (options?: RouteQueryOptions) => {
    return sepUpdatePulang.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepUpdatePulang
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:964
 * @route '/bpjs/vclaim/sep/update-pulang'
 */
sepUpdatePulang.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepUpdatePulang.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepListUpdatePulang
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1006
 * @route '/bpjs/vclaim/sep/update-pulang/list'
 */
export const sepListUpdatePulang = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepListUpdatePulang.url(options),
    method: 'post',
})

sepListUpdatePulang.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/update-pulang/list',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepListUpdatePulang
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1006
 * @route '/bpjs/vclaim/sep/update-pulang/list'
 */
sepListUpdatePulang.url = (options?: RouteQueryOptions) => {
    return sepListUpdatePulang.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepListUpdatePulang
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1006
 * @route '/bpjs/vclaim/sep/update-pulang/list'
 */
sepListUpdatePulang.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepListUpdatePulang.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1045
 * @route '/bpjs/vclaim/sep'
 */
export const sepDelete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: sepDelete.url(options),
    method: 'delete',
})

sepDelete.definition = {
    methods: ["delete"],
    url: '/bpjs/vclaim/sep',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1045
 * @route '/bpjs/vclaim/sep'
 */
sepDelete.url = (options?: RouteQueryOptions) => {
    return sepDelete.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1045
 * @route '/bpjs/vclaim/sep'
 */
sepDelete.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: sepDelete.url(options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInternal
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1076
 * @route '/bpjs/vclaim/sep/internal'
 */
export const sepInternal = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepInternal.url(options),
    method: 'post',
})

sepInternal.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/internal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInternal
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1076
 * @route '/bpjs/vclaim/sep/internal'
 */
sepInternal.url = (options?: RouteQueryOptions) => {
    return sepInternal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInternal
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1076
 * @route '/bpjs/vclaim/sep/internal'
 */
sepInternal.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepInternal.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInternalDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1106
 * @route '/bpjs/vclaim/sep/internal'
 */
export const sepInternalDelete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: sepInternalDelete.url(options),
    method: 'delete',
})

sepInternalDelete.definition = {
    methods: ["delete"],
    url: '/bpjs/vclaim/sep/internal',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInternalDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1106
 * @route '/bpjs/vclaim/sep/internal'
 */
sepInternalDelete.url = (options?: RouteQueryOptions) => {
    return sepInternalDelete.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInternalDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1106
 * @route '/bpjs/vclaim/sep/internal'
 */
sepInternalDelete.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: sepInternalDelete.url(options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInacbg
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1143
 * @route '/bpjs/vclaim/sep/inacbg'
 */
export const sepInacbg = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepInacbg.url(options),
    method: 'post',
})

sepInacbg.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/inacbg',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInacbg
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1143
 * @route '/bpjs/vclaim/sep/inacbg'
 */
sepInacbg.url = (options?: RouteQueryOptions) => {
    return sepInacbg.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInacbg
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1143
 * @route '/bpjs/vclaim/sep/inacbg'
 */
sepInacbg.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepInacbg.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepSuplesiJr
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1171
 * @route '/bpjs/vclaim/sep/suplesi-jr'
 */
export const sepSuplesiJr = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepSuplesiJr.url(options),
    method: 'post',
})

sepSuplesiJr.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/suplesi-jr',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepSuplesiJr
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1171
 * @route '/bpjs/vclaim/sep/suplesi-jr'
 */
sepSuplesiJr.url = (options?: RouteQueryOptions) => {
    return sepSuplesiJr.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepSuplesiJr
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1171
 * @route '/bpjs/vclaim/sep/suplesi-jr'
 */
sepSuplesiJr.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepSuplesiJr.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepKllInduk
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1202
 * @route '/bpjs/vclaim/sep/kll-induk'
 */
export const sepKllInduk = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepKllInduk.url(options),
    method: 'post',
})

sepKllInduk.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/kll-induk',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepKllInduk
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1202
 * @route '/bpjs/vclaim/sep/kll-induk'
 */
sepKllInduk.url = (options?: RouteQueryOptions) => {
    return sepKllInduk.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepKllInduk
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1202
 * @route '/bpjs/vclaim/sep/kll-induk'
 */
sepKllInduk.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepKllInduk.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepListPersetujuan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1231
 * @route '/bpjs/vclaim/sep/persetujuan/list'
 */
export const sepListPersetujuan = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepListPersetujuan.url(options),
    method: 'post',
})

sepListPersetujuan.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/persetujuan/list',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepListPersetujuan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1231
 * @route '/bpjs/vclaim/sep/persetujuan/list'
 */
sepListPersetujuan.url = (options?: RouteQueryOptions) => {
    return sepListPersetujuan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepListPersetujuan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1231
 * @route '/bpjs/vclaim/sep/persetujuan/list'
 */
sepListPersetujuan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepListPersetujuan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepPengajuan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1268
 * @route '/bpjs/vclaim/sep/persetujuan/pengajuan'
 */
export const sepPengajuan = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepPengajuan.url(options),
    method: 'post',
})

sepPengajuan.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/persetujuan/pengajuan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepPengajuan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1268
 * @route '/bpjs/vclaim/sep/persetujuan/pengajuan'
 */
sepPengajuan.url = (options?: RouteQueryOptions) => {
    return sepPengajuan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepPengajuan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1268
 * @route '/bpjs/vclaim/sep/persetujuan/pengajuan'
 */
sepPengajuan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepPengajuan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepApproval
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1304
 * @route '/bpjs/vclaim/sep/persetujuan/approval'
 */
export const sepApproval = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepApproval.url(options),
    method: 'post',
})

sepApproval.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/persetujuan/approval',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepApproval
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1304
 * @route '/bpjs/vclaim/sep/persetujuan/approval'
 */
sepApproval.url = (options?: RouteQueryOptions) => {
    return sepApproval.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepApproval
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1304
 * @route '/bpjs/vclaim/sep/persetujuan/approval'
 */
sepApproval.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepApproval.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepFingerprintStatus
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1340
 * @route '/bpjs/vclaim/sep/fingerprint/status'
 */
export const sepFingerprintStatus = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepFingerprintStatus.url(options),
    method: 'post',
})

sepFingerprintStatus.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/fingerprint/status',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepFingerprintStatus
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1340
 * @route '/bpjs/vclaim/sep/fingerprint/status'
 */
sepFingerprintStatus.url = (options?: RouteQueryOptions) => {
    return sepFingerprintStatus.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepFingerprintStatus
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1340
 * @route '/bpjs/vclaim/sep/fingerprint/status'
 */
sepFingerprintStatus.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepFingerprintStatus.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepFingerprintList
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1369
 * @route '/bpjs/vclaim/sep/fingerprint/list'
 */
export const sepFingerprintList = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepFingerprintList.url(options),
    method: 'post',
})

sepFingerprintList.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/fingerprint/list',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepFingerprintList
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1369
 * @route '/bpjs/vclaim/sep/fingerprint/list'
 */
sepFingerprintList.url = (options?: RouteQueryOptions) => {
    return sepFingerprintList.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepFingerprintList
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1369
 * @route '/bpjs/vclaim/sep/fingerprint/list'
 */
sepFingerprintList.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepFingerprintList.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepRandomQuestion
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1399
 * @route '/bpjs/vclaim/sep/fingerprint/random-question'
 */
export const sepRandomQuestion = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepRandomQuestion.url(options),
    method: 'post',
})

sepRandomQuestion.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/fingerprint/random-question',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepRandomQuestion
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1399
 * @route '/bpjs/vclaim/sep/fingerprint/random-question'
 */
sepRandomQuestion.url = (options?: RouteQueryOptions) => {
    return sepRandomQuestion.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepRandomQuestion
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1399
 * @route '/bpjs/vclaim/sep/fingerprint/random-question'
 */
sepRandomQuestion.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepRandomQuestion.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepRandomAnswer
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1428
 * @route '/bpjs/vclaim/sep/fingerprint/random-answer'
 */
export const sepRandomAnswer = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepRandomAnswer.url(options),
    method: 'post',
})

sepRandomAnswer.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/fingerprint/random-answer',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepRandomAnswer
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1428
 * @route '/bpjs/vclaim/sep/fingerprint/random-answer'
 */
sepRandomAnswer.url = (options?: RouteQueryOptions) => {
    return sepRandomAnswer.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepRandomAnswer
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1428
 * @route '/bpjs/vclaim/sep/fingerprint/random-answer'
 */
sepRandomAnswer.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepRandomAnswer.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1465
 * @route '/bpjs/vclaim/pengaturan'
 */
export const pengaturan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengaturan.url(options),
    method: 'get',
})

pengaturan.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/pengaturan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1465
 * @route '/bpjs/vclaim/pengaturan'
 */
pengaturan.url = (options?: RouteQueryOptions) => {
    return pengaturan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1465
 * @route '/bpjs/vclaim/pengaturan'
 */
pengaturan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengaturan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1465
 * @route '/bpjs/vclaim/pengaturan'
 */
pengaturan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pengaturan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1483
 * @route '/bpjs/vclaim/pengaturan'
 */
export const updatePengaturan = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePengaturan.url(options),
    method: 'post',
})

updatePengaturan.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/pengaturan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1483
 * @route '/bpjs/vclaim/pengaturan'
 */
updatePengaturan.url = (options?: RouteQueryOptions) => {
    return updatePengaturan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1483
 * @route '/bpjs/vclaim/pengaturan'
 */
updatePengaturan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePengaturan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1513
 * @route '/bpjs/vclaim/pengaturan/test-koneksi'
 */
export const testKoneksi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

testKoneksi.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/pengaturan/test-koneksi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1513
 * @route '/bpjs/vclaim/pengaturan/test-koneksi'
 */
testKoneksi.url = (options?: RouteQueryOptions) => {
    return testKoneksi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1513
 * @route '/bpjs/vclaim/pengaturan/test-koneksi'
 */
testKoneksi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})
const VclaimRiltController = { lpk, monitoringDataKunjungan, monitoringDataKlaim, monitoringPelayananPeserta, monitoringKlaimJasaRaharja, pesertaBpjs, prb, prbAction, referensi, referensiSearch, suratKontrol, suratKontrolDelete, rujukan, sep, sepDetail, sepLastByRujukan, sepInsert, sepUpdate, sepUpdatePulang, sepListUpdatePulang, sepDelete, sepInternal, sepInternalDelete, sepInacbg, sepSuplesiJr, sepKllInduk, sepListPersetujuan, sepPengajuan, sepApproval, sepFingerprintStatus, sepFingerprintList, sepRandomQuestion, sepRandomAnswer, pengaturan, updatePengaturan, testKoneksi }

export default VclaimRiltController
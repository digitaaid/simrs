import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpk
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:18
 * @route '/rilt/lpk'
 */
export const lpk = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lpk.url(options),
    method: 'get',
})

lpk.definition = {
    methods: ["get","head"],
    url: '/rilt/lpk',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpk
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:18
 * @route '/rilt/lpk'
 */
lpk.url = (options?: RouteQueryOptions) => {
    return lpk.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpk
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:18
 * @route '/rilt/lpk'
 */
lpk.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lpk.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpk
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:18
 * @route '/rilt/lpk'
 */
lpk.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: lpk.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKunjungan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:48
 * @route '/rilt/bpjs/vclaim/monitoring-data-kunjungan'
 */
export const monitoringDataKunjungan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringDataKunjungan.url(options),
    method: 'get',
})

monitoringDataKunjungan.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/vclaim/monitoring-data-kunjungan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKunjungan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:48
 * @route '/rilt/bpjs/vclaim/monitoring-data-kunjungan'
 */
monitoringDataKunjungan.url = (options?: RouteQueryOptions) => {
    return monitoringDataKunjungan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKunjungan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:48
 * @route '/rilt/bpjs/vclaim/monitoring-data-kunjungan'
 */
monitoringDataKunjungan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringDataKunjungan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKunjungan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:48
 * @route '/rilt/bpjs/vclaim/monitoring-data-kunjungan'
 */
monitoringDataKunjungan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: monitoringDataKunjungan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKlaim
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:77
 * @route '/rilt/bpjs/vclaim/monitoring-data-klaim'
 */
export const monitoringDataKlaim = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringDataKlaim.url(options),
    method: 'get',
})

monitoringDataKlaim.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/vclaim/monitoring-data-klaim',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKlaim
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:77
 * @route '/rilt/bpjs/vclaim/monitoring-data-klaim'
 */
monitoringDataKlaim.url = (options?: RouteQueryOptions) => {
    return monitoringDataKlaim.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKlaim
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:77
 * @route '/rilt/bpjs/vclaim/monitoring-data-klaim'
 */
monitoringDataKlaim.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringDataKlaim.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKlaim
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:77
 * @route '/rilt/bpjs/vclaim/monitoring-data-klaim'
 */
monitoringDataKlaim.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: monitoringDataKlaim.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringPelayananPeserta
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:114
 * @route '/rilt/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
export const monitoringPelayananPeserta = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringPelayananPeserta.url(options),
    method: 'get',
})

monitoringPelayananPeserta.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/vclaim/monitoring-pelayanan-peserta',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringPelayananPeserta
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:114
 * @route '/rilt/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
monitoringPelayananPeserta.url = (options?: RouteQueryOptions) => {
    return monitoringPelayananPeserta.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringPelayananPeserta
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:114
 * @route '/rilt/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
monitoringPelayananPeserta.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringPelayananPeserta.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringPelayananPeserta
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:114
 * @route '/rilt/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
monitoringPelayananPeserta.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: monitoringPelayananPeserta.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringKlaimJasaRaharja
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:147
 * @route '/rilt/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
export const monitoringKlaimJasaRaharja = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringKlaimJasaRaharja.url(options),
    method: 'get',
})

monitoringKlaimJasaRaharja.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/vclaim/monitoring-klaim-jasa-raharja',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringKlaimJasaRaharja
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:147
 * @route '/rilt/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
monitoringKlaimJasaRaharja.url = (options?: RouteQueryOptions) => {
    return monitoringKlaimJasaRaharja.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringKlaimJasaRaharja
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:147
 * @route '/rilt/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
monitoringKlaimJasaRaharja.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringKlaimJasaRaharja.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringKlaimJasaRaharja
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:147
 * @route '/rilt/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
monitoringKlaimJasaRaharja.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: monitoringKlaimJasaRaharja.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pesertaBpjs
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:183
 * @route '/rilt/bpjs/vclaim/peserta-bpjs'
 */
export const pesertaBpjs = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pesertaBpjs.url(options),
    method: 'get',
})

pesertaBpjs.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/vclaim/peserta-bpjs',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pesertaBpjs
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:183
 * @route '/rilt/bpjs/vclaim/peserta-bpjs'
 */
pesertaBpjs.url = (options?: RouteQueryOptions) => {
    return pesertaBpjs.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pesertaBpjs
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:183
 * @route '/rilt/bpjs/vclaim/peserta-bpjs'
 */
pesertaBpjs.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pesertaBpjs.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pesertaBpjs
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:183
 * @route '/rilt/bpjs/vclaim/peserta-bpjs'
 */
pesertaBpjs.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pesertaBpjs.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::prb
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:214
 * @route '/rilt/vclaim/prb'
 */
export const prb = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: prb.url(options),
    method: 'get',
})

prb.definition = {
    methods: ["get","head"],
    url: '/rilt/vclaim/prb',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::prb
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:214
 * @route '/rilt/vclaim/prb'
 */
prb.url = (options?: RouteQueryOptions) => {
    return prb.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::prb
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:214
 * @route '/rilt/vclaim/prb'
 */
prb.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: prb.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::prb
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:214
 * @route '/rilt/vclaim/prb'
 */
prb.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: prb.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::prbAction
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:240
 * @route '/rilt/vclaim/prb/action'
 */
export const prbAction = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: prbAction.url(options),
    method: 'post',
})

prbAction.definition = {
    methods: ["post"],
    url: '/rilt/vclaim/prb/action',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::prbAction
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:240
 * @route '/rilt/vclaim/prb/action'
 */
prbAction.url = (options?: RouteQueryOptions) => {
    return prbAction.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::prbAction
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:240
 * @route '/rilt/vclaim/prb/action'
 */
prbAction.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: prbAction.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::referensi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:288
 * @route '/rilt/bpjs/vclaim/referensi'
 */
export const referensi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: referensi.url(options),
    method: 'get',
})

referensi.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/vclaim/referensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::referensi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:288
 * @route '/rilt/bpjs/vclaim/referensi'
 */
referensi.url = (options?: RouteQueryOptions) => {
    return referensi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::referensi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:288
 * @route '/rilt/bpjs/vclaim/referensi'
 */
referensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: referensi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::referensi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:288
 * @route '/rilt/bpjs/vclaim/referensi'
 */
referensi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: referensi.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::referensiSearch
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:297
 * @route '/rilt/bpjs/vclaim/referensi/search'
 */
export const referensiSearch = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: referensiSearch.url(options),
    method: 'post',
})

referensiSearch.definition = {
    methods: ["post"],
    url: '/rilt/bpjs/vclaim/referensi/search',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::referensiSearch
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:297
 * @route '/rilt/bpjs/vclaim/referensi/search'
 */
referensiSearch.url = (options?: RouteQueryOptions) => {
    return referensiSearch.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::referensiSearch
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:297
 * @route '/rilt/bpjs/vclaim/referensi/search'
 */
referensiSearch.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: referensiSearch.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrol
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:334
 * @route '/rilt/bpjs/vclaim/surat-kontrol'
 */
export const suratKontrol = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: suratKontrol.url(options),
    method: 'get',
})

suratKontrol.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/vclaim/surat-kontrol',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrol
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:334
 * @route '/rilt/bpjs/vclaim/surat-kontrol'
 */
suratKontrol.url = (options?: RouteQueryOptions) => {
    return suratKontrol.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrol
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:334
 * @route '/rilt/bpjs/vclaim/surat-kontrol'
 */
suratKontrol.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: suratKontrol.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrol
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:334
 * @route '/rilt/bpjs/vclaim/surat-kontrol'
 */
suratKontrol.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: suratKontrol.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:369
 * @route '/rilt/bpjs/vclaim/surat-kontrol'
 */
export const suratKontrolDelete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: suratKontrolDelete.url(options),
    method: 'delete',
})

suratKontrolDelete.definition = {
    methods: ["delete"],
    url: '/rilt/bpjs/vclaim/surat-kontrol',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:369
 * @route '/rilt/bpjs/vclaim/surat-kontrol'
 */
suratKontrolDelete.url = (options?: RouteQueryOptions) => {
    return suratKontrolDelete.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:369
 * @route '/rilt/bpjs/vclaim/surat-kontrol'
 */
suratKontrolDelete.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: suratKontrolDelete.url(options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:390
 * @route '/rilt/bpjs/vclaim/rujukan'
 */
export const rujukan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rujukan.url(options),
    method: 'get',
})

rujukan.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/vclaim/rujukan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:390
 * @route '/rilt/bpjs/vclaim/rujukan'
 */
rujukan.url = (options?: RouteQueryOptions) => {
    return rujukan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:390
 * @route '/rilt/bpjs/vclaim/rujukan'
 */
rujukan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rujukan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:390
 * @route '/rilt/bpjs/vclaim/rujukan'
 */
rujukan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rujukan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:444
 * @route '/rilt/bpjs/vclaim/sep'
 */
export const sep = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sep.url(options),
    method: 'get',
})

sep.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/vclaim/sep',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:444
 * @route '/rilt/bpjs/vclaim/sep'
 */
sep.url = (options?: RouteQueryOptions) => {
    return sep.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:444
 * @route '/rilt/bpjs/vclaim/sep'
 */
sep.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sep.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:444
 * @route '/rilt/bpjs/vclaim/sep'
 */
sep.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: sep.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepDetail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:473
 * @route '/rilt/bpjs/vclaim/sep/detail'
 */
export const sepDetail = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepDetail.url(options),
    method: 'post',
})

sepDetail.definition = {
    methods: ["post"],
    url: '/rilt/bpjs/vclaim/sep/detail',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepDetail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:473
 * @route '/rilt/bpjs/vclaim/sep/detail'
 */
sepDetail.url = (options?: RouteQueryOptions) => {
    return sepDetail.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepDetail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:473
 * @route '/rilt/bpjs/vclaim/sep/detail'
 */
sepDetail.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepDetail.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepUpdatePulang
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:491
 * @route '/rilt/bpjs/vclaim/sep/update-pulang'
 */
export const sepUpdatePulang = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepUpdatePulang.url(options),
    method: 'post',
})

sepUpdatePulang.definition = {
    methods: ["post"],
    url: '/rilt/bpjs/vclaim/sep/update-pulang',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepUpdatePulang
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:491
 * @route '/rilt/bpjs/vclaim/sep/update-pulang'
 */
sepUpdatePulang.url = (options?: RouteQueryOptions) => {
    return sepUpdatePulang.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepUpdatePulang
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:491
 * @route '/rilt/bpjs/vclaim/sep/update-pulang'
 */
sepUpdatePulang.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepUpdatePulang.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:521
 * @route '/rilt/bpjs/vclaim/sep'
 */
export const sepDelete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: sepDelete.url(options),
    method: 'delete',
})

sepDelete.definition = {
    methods: ["delete"],
    url: '/rilt/bpjs/vclaim/sep',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:521
 * @route '/rilt/bpjs/vclaim/sep'
 */
sepDelete.url = (options?: RouteQueryOptions) => {
    return sepDelete.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:521
 * @route '/rilt/bpjs/vclaim/sep'
 */
sepDelete.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: sepDelete.url(options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:542
 * @route '/rilt/bpjs/vclaim/pengaturan'
 */
export const pengaturan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengaturan.url(options),
    method: 'get',
})

pengaturan.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/vclaim/pengaturan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:542
 * @route '/rilt/bpjs/vclaim/pengaturan'
 */
pengaturan.url = (options?: RouteQueryOptions) => {
    return pengaturan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:542
 * @route '/rilt/bpjs/vclaim/pengaturan'
 */
pengaturan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengaturan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:542
 * @route '/rilt/bpjs/vclaim/pengaturan'
 */
pengaturan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pengaturan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:560
 * @route '/rilt/bpjs/vclaim/pengaturan'
 */
export const updatePengaturan = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePengaturan.url(options),
    method: 'post',
})

updatePengaturan.definition = {
    methods: ["post"],
    url: '/rilt/bpjs/vclaim/pengaturan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:560
 * @route '/rilt/bpjs/vclaim/pengaturan'
 */
updatePengaturan.url = (options?: RouteQueryOptions) => {
    return updatePengaturan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:560
 * @route '/rilt/bpjs/vclaim/pengaturan'
 */
updatePengaturan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePengaturan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:590
 * @route '/rilt/bpjs/vclaim/pengaturan/test-koneksi'
 */
export const testKoneksi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

testKoneksi.definition = {
    methods: ["post"],
    url: '/rilt/bpjs/vclaim/pengaturan/test-koneksi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:590
 * @route '/rilt/bpjs/vclaim/pengaturan/test-koneksi'
 */
testKoneksi.url = (options?: RouteQueryOptions) => {
    return testKoneksi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:590
 * @route '/rilt/bpjs/vclaim/pengaturan/test-koneksi'
 */
testKoneksi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})
const VclaimRiltController = { lpk, monitoringDataKunjungan, monitoringDataKlaim, monitoringPelayananPeserta, monitoringKlaimJasaRaharja, pesertaBpjs, prb, prbAction, referensi, referensiSearch, suratKontrol, suratKontrolDelete, rujukan, sep, sepDetail, sepUpdatePulang, sepDelete, pengaturan, updatePengaturan, testKoneksi }

export default VclaimRiltController
import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpk
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:21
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:21
 * @route '/lpk'
 */
lpk.url = (options?: RouteQueryOptions) => {
    return lpk.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpk
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:21
 * @route '/lpk'
 */
lpk.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lpk.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpk
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:21
 * @route '/lpk'
 */
lpk.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: lpk.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpkInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:63
 * @route '/lpk/insert'
 */
export const lpkInsert = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lpkInsert.url(options),
    method: 'post',
})

lpkInsert.definition = {
    methods: ["post"],
    url: '/lpk/insert',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpkInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:63
 * @route '/lpk/insert'
 */
lpkInsert.url = (options?: RouteQueryOptions) => {
    return lpkInsert.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpkInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:63
 * @route '/lpk/insert'
 */
lpkInsert.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lpkInsert.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpkUpdate
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:122
 * @route '/lpk/update'
 */
export const lpkUpdate = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lpkUpdate.url(options),
    method: 'post',
})

lpkUpdate.definition = {
    methods: ["post"],
    url: '/lpk/update',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpkUpdate
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:122
 * @route '/lpk/update'
 */
lpkUpdate.url = (options?: RouteQueryOptions) => {
    return lpkUpdate.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpkUpdate
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:122
 * @route '/lpk/update'
 */
lpkUpdate.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lpkUpdate.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpkDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:181
 * @route '/lpk'
 */
export const lpkDelete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: lpkDelete.url(options),
    method: 'delete',
})

lpkDelete.definition = {
    methods: ["delete"],
    url: '/lpk',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpkDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:181
 * @route '/lpk'
 */
lpkDelete.url = (options?: RouteQueryOptions) => {
    return lpkDelete.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lpkDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:181
 * @route '/lpk'
 */
lpkDelete.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: lpkDelete.url(options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKunjungan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:209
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:209
 * @route '/bpjs/vclaim/monitoring-data-kunjungan'
 */
monitoringDataKunjungan.url = (options?: RouteQueryOptions) => {
    return monitoringDataKunjungan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKunjungan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:209
 * @route '/bpjs/vclaim/monitoring-data-kunjungan'
 */
monitoringDataKunjungan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringDataKunjungan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKunjungan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:209
 * @route '/bpjs/vclaim/monitoring-data-kunjungan'
 */
monitoringDataKunjungan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: monitoringDataKunjungan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKlaim
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:250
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:250
 * @route '/bpjs/vclaim/monitoring-data-klaim'
 */
monitoringDataKlaim.url = (options?: RouteQueryOptions) => {
    return monitoringDataKlaim.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKlaim
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:250
 * @route '/bpjs/vclaim/monitoring-data-klaim'
 */
monitoringDataKlaim.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringDataKlaim.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringDataKlaim
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:250
 * @route '/bpjs/vclaim/monitoring-data-klaim'
 */
monitoringDataKlaim.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: monitoringDataKlaim.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringPelayananPeserta
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:300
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:300
 * @route '/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
monitoringPelayananPeserta.url = (options?: RouteQueryOptions) => {
    return monitoringPelayananPeserta.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringPelayananPeserta
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:300
 * @route '/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
monitoringPelayananPeserta.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringPelayananPeserta.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringPelayananPeserta
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:300
 * @route '/bpjs/vclaim/monitoring-pelayanan-peserta'
 */
monitoringPelayananPeserta.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: monitoringPelayananPeserta.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringKlaimJasaRaharja
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:345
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:345
 * @route '/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
monitoringKlaimJasaRaharja.url = (options?: RouteQueryOptions) => {
    return monitoringKlaimJasaRaharja.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringKlaimJasaRaharja
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:345
 * @route '/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
monitoringKlaimJasaRaharja.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringKlaimJasaRaharja.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::monitoringKlaimJasaRaharja
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:345
 * @route '/bpjs/vclaim/monitoring-klaim-jasa-raharja'
 */
monitoringKlaimJasaRaharja.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: monitoringKlaimJasaRaharja.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pesertaBpjs
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:394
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:394
 * @route '/bpjs/vclaim/peserta-bpjs'
 */
pesertaBpjs.url = (options?: RouteQueryOptions) => {
    return pesertaBpjs.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pesertaBpjs
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:394
 * @route '/bpjs/vclaim/peserta-bpjs'
 */
pesertaBpjs.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pesertaBpjs.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pesertaBpjs
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:394
 * @route '/bpjs/vclaim/peserta-bpjs'
 */
pesertaBpjs.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pesertaBpjs.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::prb
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:436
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:436
 * @route '/vclaim/prb'
 */
prb.url = (options?: RouteQueryOptions) => {
    return prb.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::prb
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:436
 * @route '/vclaim/prb'
 */
prb.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: prb.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::prb
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:436
 * @route '/vclaim/prb'
 */
prb.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: prb.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::prbAction
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:474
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:474
 * @route '/vclaim/prb/action'
 */
prbAction.url = (options?: RouteQueryOptions) => {
    return prbAction.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::prbAction
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:474
 * @route '/vclaim/prb/action'
 */
prbAction.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: prbAction.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::referensi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:674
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:674
 * @route '/bpjs/vclaim/referensi'
 */
referensi.url = (options?: RouteQueryOptions) => {
    return referensi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::referensi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:674
 * @route '/bpjs/vclaim/referensi'
 */
referensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: referensi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::referensi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:674
 * @route '/bpjs/vclaim/referensi'
 */
referensi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: referensi.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::referensiSearch
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:683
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:683
 * @route '/bpjs/vclaim/referensi/search'
 */
referensiSearch.url = (options?: RouteQueryOptions) => {
    return referensiSearch.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::referensiSearch
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:683
 * @route '/bpjs/vclaim/referensi/search'
 */
referensiSearch.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: referensiSearch.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrol
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:741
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:741
 * @route '/bpjs/vclaim/surat-kontrol'
 */
suratKontrol.url = (options?: RouteQueryOptions) => {
    return suratKontrol.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrol
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:741
 * @route '/bpjs/vclaim/surat-kontrol'
 */
suratKontrol.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: suratKontrol.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrol
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:741
 * @route '/bpjs/vclaim/surat-kontrol'
 */
suratKontrol.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: suratKontrol.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolDetail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:820
 * @route '/bpjs/vclaim/surat-kontrol/detail'
 */
export const suratKontrolDetail = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suratKontrolDetail.url(options),
    method: 'post',
})

suratKontrolDetail.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/surat-kontrol/detail',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolDetail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:820
 * @route '/bpjs/vclaim/surat-kontrol/detail'
 */
suratKontrolDetail.url = (options?: RouteQueryOptions) => {
    return suratKontrolDetail.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolDetail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:820
 * @route '/bpjs/vclaim/surat-kontrol/detail'
 */
suratKontrolDetail.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suratKontrolDetail.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolCariSep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:849
 * @route '/bpjs/vclaim/surat-kontrol/cari-sep'
 */
export const suratKontrolCariSep = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suratKontrolCariSep.url(options),
    method: 'post',
})

suratKontrolCariSep.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/surat-kontrol/cari-sep',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolCariSep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:849
 * @route '/bpjs/vclaim/surat-kontrol/cari-sep'
 */
suratKontrolCariSep.url = (options?: RouteQueryOptions) => {
    return suratKontrolCariSep.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolCariSep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:849
 * @route '/bpjs/vclaim/surat-kontrol/cari-sep'
 */
suratKontrolCariSep.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suratKontrolCariSep.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolByNoka
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:878
 * @route '/bpjs/vclaim/surat-kontrol/by-noka'
 */
export const suratKontrolByNoka = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suratKontrolByNoka.url(options),
    method: 'post',
})

suratKontrolByNoka.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/surat-kontrol/by-noka',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolByNoka
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:878
 * @route '/bpjs/vclaim/surat-kontrol/by-noka'
 */
suratKontrolByNoka.url = (options?: RouteQueryOptions) => {
    return suratKontrolByNoka.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolByNoka
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:878
 * @route '/bpjs/vclaim/surat-kontrol/by-noka'
 */
suratKontrolByNoka.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suratKontrolByNoka.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolPoli
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:918
 * @route '/bpjs/vclaim/surat-kontrol/poli'
 */
export const suratKontrolPoli = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suratKontrolPoli.url(options),
    method: 'post',
})

suratKontrolPoli.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/surat-kontrol/poli',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolPoli
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:918
 * @route '/bpjs/vclaim/surat-kontrol/poli'
 */
suratKontrolPoli.url = (options?: RouteQueryOptions) => {
    return suratKontrolPoli.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolPoli
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:918
 * @route '/bpjs/vclaim/surat-kontrol/poli'
 */
suratKontrolPoli.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suratKontrolPoli.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolDokter
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:954
 * @route '/bpjs/vclaim/surat-kontrol/dokter'
 */
export const suratKontrolDokter = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suratKontrolDokter.url(options),
    method: 'post',
})

suratKontrolDokter.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/surat-kontrol/dokter',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolDokter
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:954
 * @route '/bpjs/vclaim/surat-kontrol/dokter'
 */
suratKontrolDokter.url = (options?: RouteQueryOptions) => {
    return suratKontrolDokter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolDokter
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:954
 * @route '/bpjs/vclaim/surat-kontrol/dokter'
 */
suratKontrolDokter.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suratKontrolDokter.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:991
 * @route '/bpjs/vclaim/surat-kontrol/insert'
 */
export const suratKontrolInsert = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suratKontrolInsert.url(options),
    method: 'post',
})

suratKontrolInsert.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/surat-kontrol/insert',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:991
 * @route '/bpjs/vclaim/surat-kontrol/insert'
 */
suratKontrolInsert.url = (options?: RouteQueryOptions) => {
    return suratKontrolInsert.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:991
 * @route '/bpjs/vclaim/surat-kontrol/insert'
 */
suratKontrolInsert.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suratKontrolInsert.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolUpdate
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1038
 * @route '/bpjs/vclaim/surat-kontrol/update'
 */
export const suratKontrolUpdate = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suratKontrolUpdate.url(options),
    method: 'post',
})

suratKontrolUpdate.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/surat-kontrol/update',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolUpdate
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1038
 * @route '/bpjs/vclaim/surat-kontrol/update'
 */
suratKontrolUpdate.url = (options?: RouteQueryOptions) => {
    return suratKontrolUpdate.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolUpdate
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1038
 * @route '/bpjs/vclaim/surat-kontrol/update'
 */
suratKontrolUpdate.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suratKontrolUpdate.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::spriInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1087
 * @route '/bpjs/vclaim/surat-kontrol/spri/insert'
 */
export const spriInsert = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: spriInsert.url(options),
    method: 'post',
})

spriInsert.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/surat-kontrol/spri/insert',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::spriInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1087
 * @route '/bpjs/vclaim/surat-kontrol/spri/insert'
 */
spriInsert.url = (options?: RouteQueryOptions) => {
    return spriInsert.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::spriInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1087
 * @route '/bpjs/vclaim/surat-kontrol/spri/insert'
 */
spriInsert.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: spriInsert.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::spriUpdate
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1123
 * @route '/bpjs/vclaim/surat-kontrol/spri/update'
 */
export const spriUpdate = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: spriUpdate.url(options),
    method: 'post',
})

spriUpdate.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/surat-kontrol/spri/update',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::spriUpdate
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1123
 * @route '/bpjs/vclaim/surat-kontrol/spri/update'
 */
spriUpdate.url = (options?: RouteQueryOptions) => {
    return spriUpdate.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::spriUpdate
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1123
 * @route '/bpjs/vclaim/surat-kontrol/spri/update'
 */
spriUpdate.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: spriUpdate.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:789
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:789
 * @route '/bpjs/vclaim/surat-kontrol'
 */
suratKontrolDelete.url = (options?: RouteQueryOptions) => {
    return suratKontrolDelete.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratKontrolDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:789
 * @route '/bpjs/vclaim/surat-kontrol'
 */
suratKontrolDelete.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: suratKontrolDelete.url(options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1159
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1159
 * @route '/bpjs/vclaim/rujukan'
 */
rujukan.url = (options?: RouteQueryOptions) => {
    return rujukan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1159
 * @route '/bpjs/vclaim/rujukan'
 */
rujukan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rujukan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1159
 * @route '/bpjs/vclaim/rujukan'
 */
rujukan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rujukan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1245
 * @route '/bpjs/vclaim/rujukan/insert'
 */
export const rujukanInsert = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rujukanInsert.url(options),
    method: 'post',
})

rujukanInsert.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/rujukan/insert',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1245
 * @route '/bpjs/vclaim/rujukan/insert'
 */
rujukanInsert.url = (options?: RouteQueryOptions) => {
    return rujukanInsert.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1245
 * @route '/bpjs/vclaim/rujukan/insert'
 */
rujukanInsert.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rujukanInsert.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanUpdate
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1294
 * @route '/bpjs/vclaim/rujukan/update'
 */
export const rujukanUpdate = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rujukanUpdate.url(options),
    method: 'post',
})

rujukanUpdate.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/rujukan/update',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanUpdate
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1294
 * @route '/bpjs/vclaim/rujukan/update'
 */
rujukanUpdate.url = (options?: RouteQueryOptions) => {
    return rujukanUpdate.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanUpdate
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1294
 * @route '/bpjs/vclaim/rujukan/update'
 */
rujukanUpdate.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rujukanUpdate.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1343
 * @route '/bpjs/vclaim/rujukan'
 */
export const rujukanDelete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: rujukanDelete.url(options),
    method: 'delete',
})

rujukanDelete.definition = {
    methods: ["delete"],
    url: '/bpjs/vclaim/rujukan',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1343
 * @route '/bpjs/vclaim/rujukan'
 */
rujukanDelete.url = (options?: RouteQueryOptions) => {
    return rujukanDelete.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1343
 * @route '/bpjs/vclaim/rujukan'
 */
rujukanDelete.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: rujukanDelete.url(options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanKeluarDetail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1372
 * @route '/bpjs/vclaim/rujukan/keluar/detail'
 */
export const rujukanKeluarDetail = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rujukanKeluarDetail.url(options),
    method: 'post',
})

rujukanKeluarDetail.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/rujukan/keluar/detail',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanKeluarDetail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1372
 * @route '/bpjs/vclaim/rujukan/keluar/detail'
 */
rujukanKeluarDetail.url = (options?: RouteQueryOptions) => {
    return rujukanKeluarDetail.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanKeluarDetail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1372
 * @route '/bpjs/vclaim/rujukan/keluar/detail'
 */
rujukanKeluarDetail.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rujukanKeluarDetail.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanKeluarPrint
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1403
 * @route '/bpjs/vclaim/rujukan/keluar/{noRujukan}/print'
 */
export const rujukanKeluarPrint = (args: { noRujukan: string | number } | [noRujukan: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rujukanKeluarPrint.url(args, options),
    method: 'get',
})

rujukanKeluarPrint.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/rujukan/keluar/{noRujukan}/print',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanKeluarPrint
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1403
 * @route '/bpjs/vclaim/rujukan/keluar/{noRujukan}/print'
 */
rujukanKeluarPrint.url = (args: { noRujukan: string | number } | [noRujukan: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { noRujukan: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    noRujukan: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        noRujukan: args.noRujukan,
                }

    return rujukanKeluarPrint.definition.url
            .replace('{noRujukan}', parsedArgs.noRujukan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanKeluarPrint
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1403
 * @route '/bpjs/vclaim/rujukan/keluar/{noRujukan}/print'
 */
rujukanKeluarPrint.get = (args: { noRujukan: string | number } | [noRujukan: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rujukanKeluarPrint.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanKeluarPrint
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1403
 * @route '/bpjs/vclaim/rujukan/keluar/{noRujukan}/print'
 */
rujukanKeluarPrint.head = (args: { noRujukan: string | number } | [noRujukan: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rujukanKeluarPrint.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanJumlahSep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1436
 * @route '/bpjs/vclaim/rujukan/jumlah-sep'
 */
export const rujukanJumlahSep = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rujukanJumlahSep.url(options),
    method: 'post',
})

rujukanJumlahSep.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/rujukan/jumlah-sep',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanJumlahSep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1436
 * @route '/bpjs/vclaim/rujukan/jumlah-sep'
 */
rujukanJumlahSep.url = (options?: RouteQueryOptions) => {
    return rujukanJumlahSep.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanJumlahSep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1436
 * @route '/bpjs/vclaim/rujukan/jumlah-sep'
 */
rujukanJumlahSep.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rujukanJumlahSep.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanKhususList
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1468
 * @route '/bpjs/vclaim/rujukan/khusus/list'
 */
export const rujukanKhususList = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rujukanKhususList.url(options),
    method: 'post',
})

rujukanKhususList.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/rujukan/khusus/list',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanKhususList
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1468
 * @route '/bpjs/vclaim/rujukan/khusus/list'
 */
rujukanKhususList.url = (options?: RouteQueryOptions) => {
    return rujukanKhususList.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanKhususList
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1468
 * @route '/bpjs/vclaim/rujukan/khusus/list'
 */
rujukanKhususList.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rujukanKhususList.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanKhususInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1503
 * @route '/bpjs/vclaim/rujukan/khusus/insert'
 */
export const rujukanKhususInsert = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rujukanKhususInsert.url(options),
    method: 'post',
})

rujukanKhususInsert.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/rujukan/khusus/insert',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanKhususInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1503
 * @route '/bpjs/vclaim/rujukan/khusus/insert'
 */
rujukanKhususInsert.url = (options?: RouteQueryOptions) => {
    return rujukanKhususInsert.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanKhususInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1503
 * @route '/bpjs/vclaim/rujukan/khusus/insert'
 */
rujukanKhususInsert.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rujukanKhususInsert.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanKhususDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1539
 * @route '/bpjs/vclaim/rujukan/khusus'
 */
export const rujukanKhususDelete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: rujukanKhususDelete.url(options),
    method: 'delete',
})

rujukanKhususDelete.definition = {
    methods: ["delete"],
    url: '/bpjs/vclaim/rujukan/khusus',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanKhususDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1539
 * @route '/bpjs/vclaim/rujukan/khusus'
 */
rujukanKhususDelete.url = (options?: RouteQueryOptions) => {
    return rujukanKhususDelete.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanKhususDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1539
 * @route '/bpjs/vclaim/rujukan/khusus'
 */
rujukanKhususDelete.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: rujukanKhususDelete.url(options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanListSpesialistik
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1570
 * @route '/bpjs/vclaim/rujukan/spesialistik'
 */
export const rujukanListSpesialistik = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rujukanListSpesialistik.url(options),
    method: 'post',
})

rujukanListSpesialistik.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/rujukan/spesialistik',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanListSpesialistik
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1570
 * @route '/bpjs/vclaim/rujukan/spesialistik'
 */
rujukanListSpesialistik.url = (options?: RouteQueryOptions) => {
    return rujukanListSpesialistik.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanListSpesialistik
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1570
 * @route '/bpjs/vclaim/rujukan/spesialistik'
 */
rujukanListSpesialistik.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rujukanListSpesialistik.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanListSarana
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1603
 * @route '/bpjs/vclaim/rujukan/sarana'
 */
export const rujukanListSarana = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rujukanListSarana.url(options),
    method: 'post',
})

rujukanListSarana.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/rujukan/sarana',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanListSarana
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1603
 * @route '/bpjs/vclaim/rujukan/sarana'
 */
rujukanListSarana.url = (options?: RouteQueryOptions) => {
    return rujukanListSarana.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::rujukanListSarana
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1603
 * @route '/bpjs/vclaim/rujukan/sarana'
 */
rujukanListSarana.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rujukanListSarana.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1634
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1634
 * @route '/bpjs/vclaim/sep'
 */
sep.url = (options?: RouteQueryOptions) => {
    return sep.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1634
 * @route '/bpjs/vclaim/sep'
 */
sep.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sep.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1634
 * @route '/bpjs/vclaim/sep'
 */
sep.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: sep.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepDetail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1752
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1752
 * @route '/bpjs/vclaim/sep/detail'
 */
sepDetail.url = (options?: RouteQueryOptions) => {
    return sepDetail.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepDetail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1752
 * @route '/bpjs/vclaim/sep/detail'
 */
sepDetail.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepDetail.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepLastByRujukan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1780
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1780
 * @route '/bpjs/vclaim/sep/last-by-rujukan'
 */
sepLastByRujukan.url = (options?: RouteQueryOptions) => {
    return sepLastByRujukan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepLastByRujukan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1780
 * @route '/bpjs/vclaim/sep/last-by-rujukan'
 */
sepLastByRujukan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepLastByRujukan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1808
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1808
 * @route '/bpjs/vclaim/sep/insert'
 */
sepInsert.url = (options?: RouteQueryOptions) => {
    return sepInsert.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInsert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1808
 * @route '/bpjs/vclaim/sep/insert'
 */
sepInsert.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepInsert.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepUpdate
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1876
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1876
 * @route '/bpjs/vclaim/sep/update'
 */
sepUpdate.url = (options?: RouteQueryOptions) => {
    return sepUpdate.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepUpdate
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1876
 * @route '/bpjs/vclaim/sep/update'
 */
sepUpdate.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepUpdate.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepUpdatePulang
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1973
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1973
 * @route '/bpjs/vclaim/sep/update-pulang'
 */
sepUpdatePulang.url = (options?: RouteQueryOptions) => {
    return sepUpdatePulang.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepUpdatePulang
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1973
 * @route '/bpjs/vclaim/sep/update-pulang'
 */
sepUpdatePulang.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepUpdatePulang.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepListUpdatePulang
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2015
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2015
 * @route '/bpjs/vclaim/sep/update-pulang/list'
 */
sepListUpdatePulang.url = (options?: RouteQueryOptions) => {
    return sepListUpdatePulang.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepListUpdatePulang
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2015
 * @route '/bpjs/vclaim/sep/update-pulang/list'
 */
sepListUpdatePulang.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepListUpdatePulang.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2054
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2054
 * @route '/bpjs/vclaim/sep'
 */
sepDelete.url = (options?: RouteQueryOptions) => {
    return sepDelete.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2054
 * @route '/bpjs/vclaim/sep'
 */
sepDelete.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: sepDelete.url(options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInternal
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2085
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2085
 * @route '/bpjs/vclaim/sep/internal'
 */
sepInternal.url = (options?: RouteQueryOptions) => {
    return sepInternal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInternal
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2085
 * @route '/bpjs/vclaim/sep/internal'
 */
sepInternal.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepInternal.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInternalDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2115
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2115
 * @route '/bpjs/vclaim/sep/internal'
 */
sepInternalDelete.url = (options?: RouteQueryOptions) => {
    return sepInternalDelete.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInternalDelete
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2115
 * @route '/bpjs/vclaim/sep/internal'
 */
sepInternalDelete.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: sepInternalDelete.url(options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInacbg
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2152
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2152
 * @route '/bpjs/vclaim/sep/inacbg'
 */
sepInacbg.url = (options?: RouteQueryOptions) => {
    return sepInacbg.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepInacbg
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2152
 * @route '/bpjs/vclaim/sep/inacbg'
 */
sepInacbg.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepInacbg.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepSuplesiJr
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2180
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2180
 * @route '/bpjs/vclaim/sep/suplesi-jr'
 */
sepSuplesiJr.url = (options?: RouteQueryOptions) => {
    return sepSuplesiJr.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepSuplesiJr
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2180
 * @route '/bpjs/vclaim/sep/suplesi-jr'
 */
sepSuplesiJr.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepSuplesiJr.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepKllInduk
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2211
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2211
 * @route '/bpjs/vclaim/sep/kll-induk'
 */
sepKllInduk.url = (options?: RouteQueryOptions) => {
    return sepKllInduk.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepKllInduk
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2211
 * @route '/bpjs/vclaim/sep/kll-induk'
 */
sepKllInduk.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepKllInduk.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepListPersetujuan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2240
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2240
 * @route '/bpjs/vclaim/sep/persetujuan/list'
 */
sepListPersetujuan.url = (options?: RouteQueryOptions) => {
    return sepListPersetujuan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepListPersetujuan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2240
 * @route '/bpjs/vclaim/sep/persetujuan/list'
 */
sepListPersetujuan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepListPersetujuan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepPengajuan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2277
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2277
 * @route '/bpjs/vclaim/sep/persetujuan/pengajuan'
 */
sepPengajuan.url = (options?: RouteQueryOptions) => {
    return sepPengajuan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepPengajuan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2277
 * @route '/bpjs/vclaim/sep/persetujuan/pengajuan'
 */
sepPengajuan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepPengajuan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepApproval
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2313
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2313
 * @route '/bpjs/vclaim/sep/persetujuan/approval'
 */
sepApproval.url = (options?: RouteQueryOptions) => {
    return sepApproval.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepApproval
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2313
 * @route '/bpjs/vclaim/sep/persetujuan/approval'
 */
sepApproval.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepApproval.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepFingerprintStatus
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2349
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2349
 * @route '/bpjs/vclaim/sep/fingerprint/status'
 */
sepFingerprintStatus.url = (options?: RouteQueryOptions) => {
    return sepFingerprintStatus.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepFingerprintStatus
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2349
 * @route '/bpjs/vclaim/sep/fingerprint/status'
 */
sepFingerprintStatus.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepFingerprintStatus.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepFingerprintList
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2378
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2378
 * @route '/bpjs/vclaim/sep/fingerprint/list'
 */
sepFingerprintList.url = (options?: RouteQueryOptions) => {
    return sepFingerprintList.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepFingerprintList
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2378
 * @route '/bpjs/vclaim/sep/fingerprint/list'
 */
sepFingerprintList.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepFingerprintList.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepRandomQuestion
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2408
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2408
 * @route '/bpjs/vclaim/sep/fingerprint/random-question'
 */
sepRandomQuestion.url = (options?: RouteQueryOptions) => {
    return sepRandomQuestion.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepRandomQuestion
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2408
 * @route '/bpjs/vclaim/sep/fingerprint/random-question'
 */
sepRandomQuestion.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepRandomQuestion.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepRandomAnswer
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2437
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2437
 * @route '/bpjs/vclaim/sep/fingerprint/random-answer'
 */
sepRandomAnswer.url = (options?: RouteQueryOptions) => {
    return sepRandomAnswer.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sepRandomAnswer
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2437
 * @route '/bpjs/vclaim/sep/fingerprint/random-answer'
 */
sepRandomAnswer.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sepRandomAnswer.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2474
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2474
 * @route '/bpjs/vclaim/pengaturan'
 */
pengaturan.url = (options?: RouteQueryOptions) => {
    return pengaturan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2474
 * @route '/bpjs/vclaim/pengaturan'
 */
pengaturan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengaturan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2474
 * @route '/bpjs/vclaim/pengaturan'
 */
pengaturan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pengaturan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2492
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2492
 * @route '/bpjs/vclaim/pengaturan'
 */
updatePengaturan.url = (options?: RouteQueryOptions) => {
    return updatePengaturan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2492
 * @route '/bpjs/vclaim/pengaturan'
 */
updatePengaturan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePengaturan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2522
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
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2522
 * @route '/bpjs/vclaim/pengaturan/test-koneksi'
 */
testKoneksi.url = (options?: RouteQueryOptions) => {
    return testKoneksi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2522
 * @route '/bpjs/vclaim/pengaturan/test-koneksi'
 */
testKoneksi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})
const VclaimRiltController = { lpk, lpkInsert, lpkUpdate, lpkDelete, monitoringDataKunjungan, monitoringDataKlaim, monitoringPelayananPeserta, monitoringKlaimJasaRaharja, pesertaBpjs, prb, prbAction, referensi, referensiSearch, suratKontrol, suratKontrolDetail, suratKontrolCariSep, suratKontrolByNoka, suratKontrolPoli, suratKontrolDokter, suratKontrolInsert, suratKontrolUpdate, spriInsert, spriUpdate, suratKontrolDelete, rujukan, rujukanInsert, rujukanUpdate, rujukanDelete, rujukanKeluarDetail, rujukanKeluarPrint, rujukanJumlahSep, rujukanKhususList, rujukanKhususInsert, rujukanKhususDelete, rujukanListSpesialistik, rujukanListSarana, sep, sepDetail, sepLastByRujukan, sepInsert, sepUpdate, sepUpdatePulang, sepListUpdatePulang, sepDelete, sepInternal, sepInternalDelete, sepInacbg, sepSuplesiJr, sepKllInduk, sepListPersetujuan, sepPengajuan, sepApproval, sepFingerprintStatus, sepFingerprintList, sepRandomQuestion, sepRandomAnswer, pengaturan, updatePengaturan, testKoneksi }

export default VclaimRiltController
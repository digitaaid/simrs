import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import monitoring from './monitoring'
import prbCe4e09 from './prb'
import referensi5d2c73 from './referensi'
import suratkontrol29580f from './suratkontrol'
import sep101ec8 from './sep'
import pengaturan151a91 from './pengaturan'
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
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::peserta
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:183
 * @route '/rilt/bpjs/vclaim/peserta-bpjs'
 */
export const peserta = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: peserta.url(options),
    method: 'get',
})

peserta.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/vclaim/peserta-bpjs',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::peserta
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:183
 * @route '/rilt/bpjs/vclaim/peserta-bpjs'
 */
peserta.url = (options?: RouteQueryOptions) => {
    return peserta.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::peserta
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:183
 * @route '/rilt/bpjs/vclaim/peserta-bpjs'
 */
peserta.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: peserta.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::peserta
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:183
 * @route '/rilt/bpjs/vclaim/peserta-bpjs'
 */
peserta.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: peserta.url(options),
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
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratkontrol
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:334
 * @route '/rilt/bpjs/vclaim/surat-kontrol'
 */
export const suratkontrol = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: suratkontrol.url(options),
    method: 'get',
})

suratkontrol.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/vclaim/surat-kontrol',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratkontrol
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:334
 * @route '/rilt/bpjs/vclaim/surat-kontrol'
 */
suratkontrol.url = (options?: RouteQueryOptions) => {
    return suratkontrol.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratkontrol
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:334
 * @route '/rilt/bpjs/vclaim/surat-kontrol'
 */
suratkontrol.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: suratkontrol.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratkontrol
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:334
 * @route '/rilt/bpjs/vclaim/surat-kontrol'
 */
suratkontrol.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: suratkontrol.url(options),
    method: 'head',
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
const vclaim = {
    lpk: Object.assign(lpk, lpk),
monitoring: Object.assign(monitoring, monitoring),
peserta: Object.assign(peserta, peserta),
prb: Object.assign(prb, prbCe4e09),
referensi: Object.assign(referensi, referensi5d2c73),
suratkontrol: Object.assign(suratkontrol, suratkontrol29580f),
rujukan: Object.assign(rujukan, rujukan),
sep: Object.assign(sep, sep101ec8),
pengaturan: Object.assign(pengaturan, pengaturan151a91),
}

export default vclaim
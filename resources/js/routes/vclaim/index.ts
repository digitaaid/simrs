import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
import lpkD36d36 from './lpk'
import monitoring from './monitoring'
import peserta from './peserta'
import prbCe4e09 from './prb'
import referensi5d2c73 from './referensi'
import suratkontrol29580f from './suratkontrol'
import rujukan3bb240 from './rujukan'
import sep101ec8 from './sep'
/**
* @see \App\Http\Controllers\SuratKontrolController::suratkontrol_print
 * @see app/Http/Controllers/SuratKontrolController.php:11
 * @route '/bpjs/vclaim/suratkontrol_print'
 */
export const suratkontrol_print = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: suratkontrol_print.url(options),
    method: 'get',
})

suratkontrol_print.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/suratkontrol_print',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\SuratKontrolController::suratkontrol_print
 * @see app/Http/Controllers/SuratKontrolController.php:11
 * @route '/bpjs/vclaim/suratkontrol_print'
 */
suratkontrol_print.url = (options?: RouteQueryOptions) => {
    return suratkontrol_print.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\SuratKontrolController::suratkontrol_print
 * @see app/Http/Controllers/SuratKontrolController.php:11
 * @route '/bpjs/vclaim/suratkontrol_print'
 */
suratkontrol_print.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: suratkontrol_print.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\SuratKontrolController::suratkontrol_print
 * @see app/Http/Controllers/SuratKontrolController.php:11
 * @route '/bpjs/vclaim/suratkontrol_print'
 */
suratkontrol_print.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: suratkontrol_print.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\SuratKontrolController::spri_print
 * @see app/Http/Controllers/SuratKontrolController.php:51
 * @route '/bpjs/vclaim/spri_print'
 */
export const spri_print = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: spri_print.url(options),
    method: 'get',
})

spri_print.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/spri_print',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\SuratKontrolController::spri_print
 * @see app/Http/Controllers/SuratKontrolController.php:51
 * @route '/bpjs/vclaim/spri_print'
 */
spri_print.url = (options?: RouteQueryOptions) => {
    return spri_print.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\SuratKontrolController::spri_print
 * @see app/Http/Controllers/SuratKontrolController.php:51
 * @route '/bpjs/vclaim/spri_print'
 */
spri_print.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: spri_print.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\SuratKontrolController::spri_print
 * @see app/Http/Controllers/SuratKontrolController.php:51
 * @route '/bpjs/vclaim/spri_print'
 */
spri_print.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: spri_print.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\SepController::sep_print
 * @see app/Http/Controllers/SepController.php:11
 * @route '/bpjs/vclaim/sep_print'
 */
export const sep_print = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sep_print.url(options),
    method: 'get',
})

sep_print.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/sep_print',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\SepController::sep_print
 * @see app/Http/Controllers/SepController.php:11
 * @route '/bpjs/vclaim/sep_print'
 */
sep_print.url = (options?: RouteQueryOptions) => {
    return sep_print.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\SepController::sep_print
 * @see app/Http/Controllers/SepController.php:11
 * @route '/bpjs/vclaim/sep_print'
 */
sep_print.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sep_print.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\SepController::sep_print
 * @see app/Http/Controllers/SepController.php:11
 * @route '/bpjs/vclaim/sep_print'
 */
sep_print.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: sep_print.url(options),
    method: 'head',
})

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
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratkontrol
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:741
 * @route '/bpjs/vclaim/surat-kontrol'
 */
export const suratkontrol = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: suratkontrol.url(options),
    method: 'get',
})

suratkontrol.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/surat-kontrol',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratkontrol
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:741
 * @route '/bpjs/vclaim/surat-kontrol'
 */
suratkontrol.url = (options?: RouteQueryOptions) => {
    return suratkontrol.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratkontrol
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:741
 * @route '/bpjs/vclaim/surat-kontrol'
 */
suratkontrol.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: suratkontrol.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suratkontrol
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:741
 * @route '/bpjs/vclaim/surat-kontrol'
 */
suratkontrol.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: suratkontrol.url(options),
    method: 'head',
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
const vclaim = {
    suratkontrol_print: Object.assign(suratkontrol_print, suratkontrol_print),
spri_print: Object.assign(spri_print, spri_print),
sep_print: Object.assign(sep_print, sep_print),
lpk: Object.assign(lpk, lpkD36d36),
monitoring: Object.assign(monitoring, monitoring),
peserta: Object.assign(peserta, peserta),
prb: Object.assign(prb, prbCe4e09),
referensi: Object.assign(referensi, referensi5d2c73),
suratkontrol: Object.assign(suratkontrol, suratkontrol29580f),
rujukan: Object.assign(rujukan, rujukan3bb240),
sep: Object.assign(sep, sep101ec8),
}

export default vclaim
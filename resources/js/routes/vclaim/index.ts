import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
import monitoring from './monitoring'
import peserta from './peserta'
/**
* @see \App\Livewire\Bpjs\Vclaim\LembarPengajuanKlaim::__invoke
 * @see app/Livewire/Bpjs/Vclaim/LembarPengajuanKlaim.php:7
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
* @see \App\Livewire\Bpjs\Vclaim\LembarPengajuanKlaim::__invoke
 * @see app/Livewire/Bpjs/Vclaim/LembarPengajuanKlaim.php:7
 * @route '/lpk'
 */
lpk.url = (options?: RouteQueryOptions) => {
    return lpk.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\LembarPengajuanKlaim::__invoke
 * @see app/Livewire/Bpjs/Vclaim/LembarPengajuanKlaim.php:7
 * @route '/lpk'
 */
lpk.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lpk.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\LembarPengajuanKlaim::__invoke
 * @see app/Livewire/Bpjs/Vclaim/LembarPengajuanKlaim.php:7
 * @route '/lpk'
 */
lpk.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: lpk.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Bpjs\Vclaim\PrbIndex::__invoke
 * @see app/Livewire/Bpjs/Vclaim/PrbIndex.php:7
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
* @see \App\Livewire\Bpjs\Vclaim\PrbIndex::__invoke
 * @see app/Livewire/Bpjs/Vclaim/PrbIndex.php:7
 * @route '/vclaim/prb'
 */
prb.url = (options?: RouteQueryOptions) => {
    return prb.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\PrbIndex::__invoke
 * @see app/Livewire/Bpjs/Vclaim/PrbIndex.php:7
 * @route '/vclaim/prb'
 */
prb.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: prb.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\PrbIndex::__invoke
 * @see app/Livewire/Bpjs/Vclaim/PrbIndex.php:7
 * @route '/vclaim/prb'
 */
prb.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: prb.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Bpjs\Vclaim\Referensi::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Referensi.php:7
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
* @see \App\Livewire\Bpjs\Vclaim\Referensi::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Referensi.php:7
 * @route '/bpjs/vclaim/referensi'
 */
referensi.url = (options?: RouteQueryOptions) => {
    return referensi.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\Referensi::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Referensi.php:7
 * @route '/bpjs/vclaim/referensi'
 */
referensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: referensi.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\Referensi::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Referensi.php:7
 * @route '/bpjs/vclaim/referensi'
 */
referensi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: referensi.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Bpjs\Vclaim\SuratKontrol::__invoke
 * @see app/Livewire/Bpjs/Vclaim/SuratKontrol.php:7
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
* @see \App\Livewire\Bpjs\Vclaim\SuratKontrol::__invoke
 * @see app/Livewire/Bpjs/Vclaim/SuratKontrol.php:7
 * @route '/bpjs/vclaim/surat-kontrol'
 */
suratkontrol.url = (options?: RouteQueryOptions) => {
    return suratkontrol.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\SuratKontrol::__invoke
 * @see app/Livewire/Bpjs/Vclaim/SuratKontrol.php:7
 * @route '/bpjs/vclaim/surat-kontrol'
 */
suratkontrol.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: suratkontrol.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\SuratKontrol::__invoke
 * @see app/Livewire/Bpjs/Vclaim/SuratKontrol.php:7
 * @route '/bpjs/vclaim/surat-kontrol'
 */
suratkontrol.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: suratkontrol.url(options),
    method: 'head',
})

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
 * @see app/Http/Controllers/SuratKontrolController.php:29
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
 * @see app/Http/Controllers/SuratKontrolController.php:29
 * @route '/bpjs/vclaim/spri_print'
 */
spri_print.url = (options?: RouteQueryOptions) => {
    return spri_print.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\SuratKontrolController::spri_print
 * @see app/Http/Controllers/SuratKontrolController.php:29
 * @route '/bpjs/vclaim/spri_print'
 */
spri_print.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: spri_print.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\SuratKontrolController::spri_print
 * @see app/Http/Controllers/SuratKontrolController.php:29
 * @route '/bpjs/vclaim/spri_print'
 */
spri_print.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: spri_print.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Bpjs\Vclaim\Rujukan::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Rujukan.php:7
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
* @see \App\Livewire\Bpjs\Vclaim\Rujukan::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Rujukan.php:7
 * @route '/bpjs/vclaim/rujukan'
 */
rujukan.url = (options?: RouteQueryOptions) => {
    return rujukan.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\Rujukan::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Rujukan.php:7
 * @route '/bpjs/vclaim/rujukan'
 */
rujukan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rujukan.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\Rujukan::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Rujukan.php:7
 * @route '/bpjs/vclaim/rujukan'
 */
rujukan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rujukan.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Bpjs\Vclaim\Sep::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Sep.php:7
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
* @see \App\Livewire\Bpjs\Vclaim\Sep::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Sep.php:7
 * @route '/bpjs/vclaim/sep'
 */
sep.url = (options?: RouteQueryOptions) => {
    return sep.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Vclaim\Sep::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Sep.php:7
 * @route '/bpjs/vclaim/sep'
 */
sep.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sep.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Vclaim\Sep::__invoke
 * @see app/Livewire/Bpjs/Vclaim/Sep.php:7
 * @route '/bpjs/vclaim/sep'
 */
sep.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: sep.url(options),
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
const vclaim = {
    lpk: Object.assign(lpk, lpk),
prb: Object.assign(prb, prb),
monitoring: Object.assign(monitoring, monitoring),
peserta: Object.assign(peserta, peserta),
referensi: Object.assign(referensi, referensi),
suratkontrol: Object.assign(suratkontrol, suratkontrol),
suratkontrol_print: Object.assign(suratkontrol_print, suratkontrol_print),
spri_print: Object.assign(spri_print, spri_print),
rujukan: Object.assign(rujukan, rujukan),
sep: Object.assign(sep, sep),
sep_print: Object.assign(sep_print, sep_print),
}

export default vclaim
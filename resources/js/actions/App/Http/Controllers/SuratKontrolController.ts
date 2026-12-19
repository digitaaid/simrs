import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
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
const SuratKontrolController = { suratkontrol_print, spri_print }

export default SuratKontrolController
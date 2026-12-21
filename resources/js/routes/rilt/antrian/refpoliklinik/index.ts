import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::fingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:118
 * @route '/rilt/bpjs/antrian/refpoliklinik-fingerprint'
 */
export const fingerprint = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: fingerprint.url(options),
    method: 'get',
})

fingerprint.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/refpoliklinik-fingerprint',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::fingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:118
 * @route '/rilt/bpjs/antrian/refpoliklinik-fingerprint'
 */
fingerprint.url = (options?: RouteQueryOptions) => {
    return fingerprint.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::fingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:118
 * @route '/rilt/bpjs/antrian/refpoliklinik-fingerprint'
 */
fingerprint.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: fingerprint.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::fingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:118
 * @route '/rilt/bpjs/antrian/refpoliklinik-fingerprint'
 */
fingerprint.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: fingerprint.url(options),
    method: 'head',
})
const refpoliklinik = {
    fingerprint: Object.assign(fingerprint, fingerprint),
}

export default refpoliklinik
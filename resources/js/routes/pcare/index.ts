import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\PcareController::refspesialis
 * @see app/Http/Controllers/PcareController.php:90
 * @route '/bpjs/vclaim/refspesialis'
 */
export const refspesialis = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refspesialis.url(options),
    method: 'get',
})

refspesialis.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/refspesialis',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\PcareController::refspesialis
 * @see app/Http/Controllers/PcareController.php:90
 * @route '/bpjs/vclaim/refspesialis'
 */
refspesialis.url = (options?: RouteQueryOptions) => {
    return refspesialis.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\PcareController::refspesialis
 * @see app/Http/Controllers/PcareController.php:90
 * @route '/bpjs/vclaim/refspesialis'
 */
refspesialis.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refspesialis.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\PcareController::refspesialis
 * @see app/Http/Controllers/PcareController.php:90
 * @route '/bpjs/vclaim/refspesialis'
 */
refspesialis.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refspesialis.url(options),
    method: 'head',
})
const pcare = {
    refspesialis: Object.assign(refspesialis, refspesialis),
}

export default pcare
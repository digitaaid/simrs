import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::bpjs
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:394
 * @route '/bpjs/vclaim/peserta-bpjs'
 */
export const bpjs = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: bpjs.url(options),
    method: 'get',
})

bpjs.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/peserta-bpjs',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::bpjs
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:394
 * @route '/bpjs/vclaim/peserta-bpjs'
 */
bpjs.url = (options?: RouteQueryOptions) => {
    return bpjs.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::bpjs
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:394
 * @route '/bpjs/vclaim/peserta-bpjs'
 */
bpjs.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: bpjs.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::bpjs
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:394
 * @route '/bpjs/vclaim/peserta-bpjs'
 */
bpjs.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: bpjs.url(options),
    method: 'head',
})
const peserta = {
    bpjs: Object.assign(bpjs, bpjs),
}

export default peserta
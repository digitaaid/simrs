import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import ketersediaankamarDf8234 from './ketersediaankamar'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::refkelas
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:19
 * @route '/rilt/bpjs/aplicare/refkelas'
 */
export const refkelas = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refkelas.url(options),
    method: 'get',
})

refkelas.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/aplicare/refkelas',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::refkelas
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:19
 * @route '/rilt/bpjs/aplicare/refkelas'
 */
refkelas.url = (options?: RouteQueryOptions) => {
    return refkelas.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::refkelas
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:19
 * @route '/rilt/bpjs/aplicare/refkelas'
 */
refkelas.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refkelas.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::refkelas
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:19
 * @route '/rilt/bpjs/aplicare/refkelas'
 */
refkelas.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refkelas.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::ketersediaankamar
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:36
 * @route '/rilt/bpjs/aplicare/ketersediaankamar'
 */
export const ketersediaankamar = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ketersediaankamar.url(options),
    method: 'get',
})

ketersediaankamar.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/aplicare/ketersediaankamar',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::ketersediaankamar
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:36
 * @route '/rilt/bpjs/aplicare/ketersediaankamar'
 */
ketersediaankamar.url = (options?: RouteQueryOptions) => {
    return ketersediaankamar.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::ketersediaankamar
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:36
 * @route '/rilt/bpjs/aplicare/ketersediaankamar'
 */
ketersediaankamar.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ketersediaankamar.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::ketersediaankamar
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:36
 * @route '/rilt/bpjs/aplicare/ketersediaankamar'
 */
ketersediaankamar.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ketersediaankamar.url(options),
    method: 'head',
})
const aplicare = {
    refkelas: Object.assign(refkelas, refkelas),
ketersediaankamar: Object.assign(ketersediaankamar, ketersediaankamarDf8234),
}

export default aplicare
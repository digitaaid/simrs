import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import igdB554cd from './igd'
import rajalAbfa6e from './rajal'
import ranap7ac389 from './ranap'
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igd
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:53
 * @route '/rilt/rekam-medis/igd'
 */
export const igd = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(options),
    method: 'get',
})

igd.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/igd',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igd
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:53
 * @route '/rilt/rekam-medis/igd'
 */
igd.url = (options?: RouteQueryOptions) => {
    return igd.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igd
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:53
 * @route '/rilt/rekam-medis/igd'
 */
igd.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::igd
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:53
 * @route '/rilt/rekam-medis/igd'
 */
igd.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: igd.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:281
 * @route '/rilt/rekam-medis/rajal'
 */
export const rajal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(options),
    method: 'get',
})

rajal.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:281
 * @route '/rilt/rekam-medis/rajal'
 */
rajal.url = (options?: RouteQueryOptions) => {
    return rajal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:281
 * @route '/rilt/rekam-medis/rajal'
 */
rajal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::rajal
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:281
 * @route '/rilt/rekam-medis/rajal'
 */
rajal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajal.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranap
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2721
 * @route '/rilt/rekam-medis/ranap'
 */
export const ranap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(options),
    method: 'get',
})

ranap.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/ranap',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranap
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2721
 * @route '/rilt/rekam-medis/ranap'
 */
ranap.url = (options?: RouteQueryOptions) => {
    return ranap.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranap
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2721
 * @route '/rilt/rekam-medis/ranap'
 */
ranap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::ranap
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2721
 * @route '/rilt/rekam-medis/ranap'
 */
ranap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ranap.url(options),
    method: 'head',
})
const rekammedis = {
    igd: Object.assign(igd, igdB554cd),
rajal: Object.assign(rajal, rajalAbfa6e),
ranap: Object.assign(ranap, ranap7ac389),
}

export default rekammedis
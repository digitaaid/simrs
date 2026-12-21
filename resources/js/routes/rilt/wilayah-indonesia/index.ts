import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import api from './api'
/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::index
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:19
 * @route '/rilt/wilayah-indonesia'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/wilayah-indonesia',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::index
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:19
 * @route '/rilt/wilayah-indonesia'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::index
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:19
 * @route '/rilt/wilayah-indonesia'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\WilayahIndonesiaRiltController::index
 * @see app/Http/Controllers/Rilt/Admin/WilayahIndonesiaRiltController.php:19
 * @route '/rilt/wilayah-indonesia'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const wilayahIndonesia = {
    index: Object.assign(index, index),
api: Object.assign(api, api),
}

export default wilayahIndonesia
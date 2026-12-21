import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::index
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:15
 * @route '/rilt/lembur-index'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/lembur-index',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::index
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:15
 * @route '/rilt/lembur-index'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::index
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:15
 * @route '/rilt/lembur-index'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiExtraRiltController::index
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiExtraRiltController.php:15
 * @route '/rilt/lembur-index'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const lembur = {
    index: Object.assign(index, index),
}

export default lembur
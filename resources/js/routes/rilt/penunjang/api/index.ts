import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::pasien
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:158
 * @route '/rilt/penunjang/api/pasien'
 */
export const pasien = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pasien.url(options),
    method: 'get',
})

pasien.definition = {
    methods: ["get","head"],
    url: '/rilt/penunjang/api/pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::pasien
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:158
 * @route '/rilt/penunjang/api/pasien'
 */
pasien.url = (options?: RouteQueryOptions) => {
    return pasien.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::pasien
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:158
 * @route '/rilt/penunjang/api/pasien'
 */
pasien.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pasien.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::pasien
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:158
 * @route '/rilt/penunjang/api/pasien'
 */
pasien.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pasien.url(options),
    method: 'head',
})
const api = {
    pasien: Object.assign(pasien, pasien),
}

export default api
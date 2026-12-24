import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::pasien
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:528
 * @route '/pasien/print_label_pasien'
 */
export const pasien = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pasien.url(options),
    method: 'get',
})

pasien.definition = {
    methods: ["get","head"],
    url: '/pasien/print_label_pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::pasien
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:528
 * @route '/pasien/print_label_pasien'
 */
pasien.url = (options?: RouteQueryOptions) => {
    return pasien.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::pasien
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:528
 * @route '/pasien/print_label_pasien'
 */
pasien.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pasien.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\PasienRiltController::pasien
 * @see app/Http/Controllers/Rilt/Pasien/PasienRiltController.php:528
 * @route '/pasien/print_label_pasien'
 */
pasien.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pasien.url(options),
    method: 'head',
})
const label = {
    pasien: Object.assign(pasien, pasien),
}

export default label
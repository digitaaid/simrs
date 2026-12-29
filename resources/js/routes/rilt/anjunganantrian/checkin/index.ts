import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::proses
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:632
 * @route '/anjunganantrian/checkin'
 */
export const proses = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: proses.url(options),
    method: 'post',
})

proses.definition = {
    methods: ["post"],
    url: '/anjunganantrian/checkin',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::proses
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:632
 * @route '/anjunganantrian/checkin'
 */
proses.url = (options?: RouteQueryOptions) => {
    return proses.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::proses
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:632
 * @route '/anjunganantrian/checkin'
 */
proses.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: proses.url(options),
    method: 'post',
})
const checkin = {
    proses: Object.assign(proses, proses),
}

export default checkin
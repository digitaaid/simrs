import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import proses30ac47 from './proses'
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::proses
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:30
 * @route '/rilt/absensi-proses'
 */
export const proses = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(options),
    method: 'get',
})

proses.definition = {
    methods: ["get","head"],
    url: '/rilt/absensi-proses',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::proses
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:30
 * @route '/rilt/absensi-proses'
 */
proses.url = (options?: RouteQueryOptions) => {
    return proses.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::proses
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:30
 * @route '/rilt/absensi-proses'
 */
proses.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::proses
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:30
 * @route '/rilt/absensi-proses'
 */
proses.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: proses.url(options),
    method: 'head',
})
const absensi = {
    proses: Object.assign(proses, proses30ac47),
}

export default absensi
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::save
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:128
 * @route '/rilt/lokasi-absensi'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/lokasi-absensi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::save
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:128
 * @route '/rilt/lokasi-absensi'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::save
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:128
 * @route '/rilt/lokasi-absensi'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})
const absensi = {
    save: Object.assign(save, save),
}

export default absensi
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:459
 * @route '/rilt/farmasi/stok-opname'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/stok-opname',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:459
 * @route '/rilt/farmasi/stok-opname'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:459
 * @route '/rilt/farmasi/stok-opname'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::normalisasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:509
 * @route '/rilt/farmasi/stok-opname/normalisasi'
 */
export const normalisasi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: normalisasi.url(options),
    method: 'post',
})

normalisasi.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/stok-opname/normalisasi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::normalisasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:509
 * @route '/rilt/farmasi/stok-opname/normalisasi'
 */
normalisasi.url = (options?: RouteQueryOptions) => {
    return normalisasi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::normalisasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:509
 * @route '/rilt/farmasi/stok-opname/normalisasi'
 */
normalisasi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: normalisasi.url(options),
    method: 'post',
})
const stokOpname = {
    save: Object.assign(save, save),
normalisasi: Object.assign(normalisasi, normalisasi),
}

export default stokOpname
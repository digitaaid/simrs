import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:309
 * @route '/rilt/farmasi/stok-obat'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/stok-obat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:309
 * @route '/rilt/farmasi/stok-obat'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::save
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:309
 * @route '/rilt/farmasi/stok-obat'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})
const stokObat = {
    save: Object.assign(save, save),
}

export default stokObat
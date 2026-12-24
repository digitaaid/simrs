import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::buatPo
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:268
 * @route '/rilt/farmasi/monitoring-stok/buat-po'
 */
export const buatPo = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: buatPo.url(options),
    method: 'post',
})

buatPo.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/monitoring-stok/buat-po',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::buatPo
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:268
 * @route '/rilt/farmasi/monitoring-stok/buat-po'
 */
buatPo.url = (options?: RouteQueryOptions) => {
    return buatPo.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::buatPo
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:268
 * @route '/rilt/farmasi/monitoring-stok/buat-po'
 */
buatPo.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: buatPo.url(options),
    method: 'post',
})
const monitoringStok = {
    buatPo: Object.assign(buatPo, buatPo),
}

export default monitoringStok
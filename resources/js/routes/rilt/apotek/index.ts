import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import penjualanObatBebc16 from './penjualan-obat'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:26
 * @route '/rilt/apotek/penjualan_obat'
 */
export const penjualanObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: penjualanObat.url(options),
    method: 'get',
})

penjualanObat.definition = {
    methods: ["get","head"],
    url: '/rilt/apotek/penjualan_obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:26
 * @route '/rilt/apotek/penjualan_obat'
 */
penjualanObat.url = (options?: RouteQueryOptions) => {
    return penjualanObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:26
 * @route '/rilt/apotek/penjualan_obat'
 */
penjualanObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: penjualanObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:26
 * @route '/rilt/apotek/penjualan_obat'
 */
penjualanObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: penjualanObat.url(options),
    method: 'head',
})
const apotek = {
    penjualanObat: Object.assign(penjualanObat, penjualanObatBebc16),
}

export default apotek
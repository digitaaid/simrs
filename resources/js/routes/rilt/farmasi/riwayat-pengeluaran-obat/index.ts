import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:97
 * @route '/rilt/farmasi/riwayat-pengeluaran-obat/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/riwayat-pengeluaran-obat/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:97
 * @route '/rilt/farmasi/riwayat-pengeluaran-obat/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:97
 * @route '/rilt/farmasi/riwayat-pengeluaran-obat/export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:97
 * @route '/rilt/farmasi/riwayat-pengeluaran-obat/export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})
const riwayatPengeluaranObat = {
    export: Object.assign(exportMethod, exportMethod),
}

export default riwayatPengeluaranObat
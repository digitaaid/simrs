import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\LaporanPengeluaranObatController::obat
 * @see app/Http/Controllers/LaporanPengeluaranObatController.php:42
 * @route '/farmasi/riwayat-pengeluaran-obat/pdf'
 */
export const obat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: obat.url(options),
    method: 'get',
})

obat.definition = {
    methods: ["get","head"],
    url: '/farmasi/riwayat-pengeluaran-obat/pdf',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\LaporanPengeluaranObatController::obat
 * @see app/Http/Controllers/LaporanPengeluaranObatController.php:42
 * @route '/farmasi/riwayat-pengeluaran-obat/pdf'
 */
obat.url = (options?: RouteQueryOptions) => {
    return obat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\LaporanPengeluaranObatController::obat
 * @see app/Http/Controllers/LaporanPengeluaranObatController.php:42
 * @route '/farmasi/riwayat-pengeluaran-obat/pdf'
 */
obat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: obat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\LaporanPengeluaranObatController::obat
 * @see app/Http/Controllers/LaporanPengeluaranObatController.php:42
 * @route '/farmasi/riwayat-pengeluaran-obat/pdf'
 */
obat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: obat.url(options),
    method: 'head',
})
const pengeluaran = {
    obat: Object.assign(obat, obat),
}

export default pengeluaran
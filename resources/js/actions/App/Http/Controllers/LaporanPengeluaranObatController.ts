import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\LaporanPengeluaranObatController::print
 * @see app/Http/Controllers/LaporanPengeluaranObatController.php:14
 * @route '/farmasi/laporan-pengeluaran-obat/pdf'
 */
export const print = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(options),
    method: 'get',
})

print.definition = {
    methods: ["get","head"],
    url: '/farmasi/laporan-pengeluaran-obat/pdf',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\LaporanPengeluaranObatController::print
 * @see app/Http/Controllers/LaporanPengeluaranObatController.php:14
 * @route '/farmasi/laporan-pengeluaran-obat/pdf'
 */
print.url = (options?: RouteQueryOptions) => {
    return print.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\LaporanPengeluaranObatController::print
 * @see app/Http/Controllers/LaporanPengeluaranObatController.php:14
 * @route '/farmasi/laporan-pengeluaran-obat/pdf'
 */
print.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\LaporanPengeluaranObatController::print
 * @see app/Http/Controllers/LaporanPengeluaranObatController.php:14
 * @route '/farmasi/laporan-pengeluaran-obat/pdf'
 */
print.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\LaporanPengeluaranObatController::printRiwayat
 * @see app/Http/Controllers/LaporanPengeluaranObatController.php:42
 * @route '/farmasi/riwayat-pengeluaran-obat/pdf'
 */
export const printRiwayat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printRiwayat.url(options),
    method: 'get',
})

printRiwayat.definition = {
    methods: ["get","head"],
    url: '/farmasi/riwayat-pengeluaran-obat/pdf',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\LaporanPengeluaranObatController::printRiwayat
 * @see app/Http/Controllers/LaporanPengeluaranObatController.php:42
 * @route '/farmasi/riwayat-pengeluaran-obat/pdf'
 */
printRiwayat.url = (options?: RouteQueryOptions) => {
    return printRiwayat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\LaporanPengeluaranObatController::printRiwayat
 * @see app/Http/Controllers/LaporanPengeluaranObatController.php:42
 * @route '/farmasi/riwayat-pengeluaran-obat/pdf'
 */
printRiwayat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printRiwayat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\LaporanPengeluaranObatController::printRiwayat
 * @see app/Http/Controllers/LaporanPengeluaranObatController.php:42
 * @route '/farmasi/riwayat-pengeluaran-obat/pdf'
 */
printRiwayat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: printRiwayat.url(options),
    method: 'head',
})
const LaporanPengeluaranObatController = { print, printRiwayat }

export default LaporanPengeluaranObatController
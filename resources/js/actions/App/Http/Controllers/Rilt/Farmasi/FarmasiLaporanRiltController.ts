import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::pengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:23
 * @route '/rilt/farmasi/laporan-pengeluaran-obat'
 */
export const pengeluaranObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengeluaranObat.url(options),
    method: 'get',
})

pengeluaranObat.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/laporan-pengeluaran-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::pengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:23
 * @route '/rilt/farmasi/laporan-pengeluaran-obat'
 */
pengeluaranObat.url = (options?: RouteQueryOptions) => {
    return pengeluaranObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::pengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:23
 * @route '/rilt/farmasi/laporan-pengeluaran-obat'
 */
pengeluaranObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengeluaranObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::pengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:23
 * @route '/rilt/farmasi/laporan-pengeluaran-obat'
 */
pengeluaranObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pengeluaranObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::exportPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:43
 * @route '/rilt/farmasi/laporan-pengeluaran-obat/export'
 */
export const exportPengeluaranObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportPengeluaranObat.url(options),
    method: 'get',
})

exportPengeluaranObat.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/laporan-pengeluaran-obat/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::exportPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:43
 * @route '/rilt/farmasi/laporan-pengeluaran-obat/export'
 */
exportPengeluaranObat.url = (options?: RouteQueryOptions) => {
    return exportPengeluaranObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::exportPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:43
 * @route '/rilt/farmasi/laporan-pengeluaran-obat/export'
 */
exportPengeluaranObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportPengeluaranObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::exportPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:43
 * @route '/rilt/farmasi/laporan-pengeluaran-obat/export'
 */
exportPengeluaranObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportPengeluaranObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::riwayatPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:56
 * @route '/rilt/farmasi/riwayat-pengeluaran-obat'
 */
export const riwayatPengeluaranObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: riwayatPengeluaranObat.url(options),
    method: 'get',
})

riwayatPengeluaranObat.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/riwayat-pengeluaran-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::riwayatPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:56
 * @route '/rilt/farmasi/riwayat-pengeluaran-obat'
 */
riwayatPengeluaranObat.url = (options?: RouteQueryOptions) => {
    return riwayatPengeluaranObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::riwayatPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:56
 * @route '/rilt/farmasi/riwayat-pengeluaran-obat'
 */
riwayatPengeluaranObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: riwayatPengeluaranObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::riwayatPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:56
 * @route '/rilt/farmasi/riwayat-pengeluaran-obat'
 */
riwayatPengeluaranObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: riwayatPengeluaranObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::exportRiwayatPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:89
 * @route '/rilt/farmasi/riwayat-pengeluaran-obat/export'
 */
export const exportRiwayatPengeluaranObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportRiwayatPengeluaranObat.url(options),
    method: 'get',
})

exportRiwayatPengeluaranObat.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/riwayat-pengeluaran-obat/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::exportRiwayatPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:89
 * @route '/rilt/farmasi/riwayat-pengeluaran-obat/export'
 */
exportRiwayatPengeluaranObat.url = (options?: RouteQueryOptions) => {
    return exportRiwayatPengeluaranObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::exportRiwayatPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:89
 * @route '/rilt/farmasi/riwayat-pengeluaran-obat/export'
 */
exportRiwayatPengeluaranObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportRiwayatPengeluaranObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::exportRiwayatPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:89
 * @route '/rilt/farmasi/riwayat-pengeluaran-obat/export'
 */
exportRiwayatPengeluaranObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportRiwayatPengeluaranObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::laporanObatPasien
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:106
 * @route '/rilt/farmasi/laporan-obat-pasien'
 */
export const laporanObatPasien = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporanObatPasien.url(options),
    method: 'get',
})

laporanObatPasien.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/laporan-obat-pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::laporanObatPasien
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:106
 * @route '/rilt/farmasi/laporan-obat-pasien'
 */
laporanObatPasien.url = (options?: RouteQueryOptions) => {
    return laporanObatPasien.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::laporanObatPasien
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:106
 * @route '/rilt/farmasi/laporan-obat-pasien'
 */
laporanObatPasien.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporanObatPasien.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::laporanObatPasien
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:106
 * @route '/rilt/farmasi/laporan-obat-pasien'
 */
laporanObatPasien.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: laporanObatPasien.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::laporanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:126
 * @route '/rilt/farmasi/laporan-resep'
 */
export const laporanResep = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporanResep.url(options),
    method: 'get',
})

laporanResep.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/laporan-resep',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::laporanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:126
 * @route '/rilt/farmasi/laporan-resep'
 */
laporanResep.url = (options?: RouteQueryOptions) => {
    return laporanResep.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::laporanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:126
 * @route '/rilt/farmasi/laporan-resep'
 */
laporanResep.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporanResep.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::laporanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:126
 * @route '/rilt/farmasi/laporan-resep'
 */
laporanResep.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: laporanResep.url(options),
    method: 'head',
})
const FarmasiLaporanRiltController = { pengeluaranObat, exportPengeluaranObat, riwayatPengeluaranObat, exportRiwayatPengeluaranObat, laporanObatPasien, laporanResep }

export default FarmasiLaporanRiltController
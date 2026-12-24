import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::monitoringStok
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:166
 * @route '/rilt/farmasi/monitoring-stok'
 */
export const monitoringStok = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringStok.url(options),
    method: 'get',
})

monitoringStok.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/monitoring-stok',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::monitoringStok
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:166
 * @route '/rilt/farmasi/monitoring-stok'
 */
monitoringStok.url = (options?: RouteQueryOptions) => {
    return monitoringStok.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::monitoringStok
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:166
 * @route '/rilt/farmasi/monitoring-stok'
 */
monitoringStok.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringStok.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::monitoringStok
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:166
 * @route '/rilt/farmasi/monitoring-stok'
 */
monitoringStok.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: monitoringStok.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::buatPoStokMin
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:268
 * @route '/rilt/farmasi/monitoring-stok/buat-po'
 */
export const buatPoStokMin = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: buatPoStokMin.url(options),
    method: 'post',
})

buatPoStokMin.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/monitoring-stok/buat-po',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::buatPoStokMin
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:268
 * @route '/rilt/farmasi/monitoring-stok/buat-po'
 */
buatPoStokMin.url = (options?: RouteQueryOptions) => {
    return buatPoStokMin.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::buatPoStokMin
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:268
 * @route '/rilt/farmasi/monitoring-stok/buat-po'
 */
buatPoStokMin.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: buatPoStokMin.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::narkotikaSipnap
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:327
 * @route '/rilt/farmasi/narkotika-sipnap'
 */
export const narkotikaSipnap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: narkotikaSipnap.url(options),
    method: 'get',
})

narkotikaSipnap.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/narkotika-sipnap',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::narkotikaSipnap
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:327
 * @route '/rilt/farmasi/narkotika-sipnap'
 */
narkotikaSipnap.url = (options?: RouteQueryOptions) => {
    return narkotikaSipnap.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::narkotikaSipnap
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:327
 * @route '/rilt/farmasi/narkotika-sipnap'
 */
narkotikaSipnap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: narkotikaSipnap.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::narkotikaSipnap
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:327
 * @route '/rilt/farmasi/narkotika-sipnap'
 */
narkotikaSipnap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: narkotikaSipnap.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::simpanSpKhusus
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:423
 * @route '/rilt/farmasi/narkotika-sipnap/sp'
 */
export const simpanSpKhusus = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanSpKhusus.url(options),
    method: 'post',
})

simpanSpKhusus.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/narkotika-sipnap/sp',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::simpanSpKhusus
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:423
 * @route '/rilt/farmasi/narkotika-sipnap/sp'
 */
simpanSpKhusus.url = (options?: RouteQueryOptions) => {
    return simpanSpKhusus.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::simpanSpKhusus
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:423
 * @route '/rilt/farmasi/narkotika-sipnap/sp'
 */
simpanSpKhusus.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanSpKhusus.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::printSpKhusus
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:491
 * @route '/rilt/farmasi/narkotika-sipnap/sp/{pemesanan}/print'
 */
export const printSpKhusus = (args: { pemesanan: number | { id: number } } | [pemesanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printSpKhusus.url(args, options),
    method: 'get',
})

printSpKhusus.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/narkotika-sipnap/sp/{pemesanan}/print',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::printSpKhusus
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:491
 * @route '/rilt/farmasi/narkotika-sipnap/sp/{pemesanan}/print'
 */
printSpKhusus.url = (args: { pemesanan: number | { id: number } } | [pemesanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { pemesanan: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { pemesanan: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    pemesanan: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        pemesanan: typeof args.pemesanan === 'object'
                ? args.pemesanan.id
                : args.pemesanan,
                }

    return printSpKhusus.definition.url
            .replace('{pemesanan}', parsedArgs.pemesanan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::printSpKhusus
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:491
 * @route '/rilt/farmasi/narkotika-sipnap/sp/{pemesanan}/print'
 */
printSpKhusus.get = (args: { pemesanan: number | { id: number } } | [pemesanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printSpKhusus.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::printSpKhusus
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:491
 * @route '/rilt/farmasi/narkotika-sipnap/sp/{pemesanan}/print'
 */
printSpKhusus.head = (args: { pemesanan: number | { id: number } } | [pemesanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: printSpKhusus.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::pengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:31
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
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:31
 * @route '/rilt/farmasi/laporan-pengeluaran-obat'
 */
pengeluaranObat.url = (options?: RouteQueryOptions) => {
    return pengeluaranObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::pengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:31
 * @route '/rilt/farmasi/laporan-pengeluaran-obat'
 */
pengeluaranObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengeluaranObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::pengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:31
 * @route '/rilt/farmasi/laporan-pengeluaran-obat'
 */
pengeluaranObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pengeluaranObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::exportPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:51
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
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:51
 * @route '/rilt/farmasi/laporan-pengeluaran-obat/export'
 */
exportPengeluaranObat.url = (options?: RouteQueryOptions) => {
    return exportPengeluaranObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::exportPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:51
 * @route '/rilt/farmasi/laporan-pengeluaran-obat/export'
 */
exportPengeluaranObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportPengeluaranObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::exportPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:51
 * @route '/rilt/farmasi/laporan-pengeluaran-obat/export'
 */
exportPengeluaranObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportPengeluaranObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::riwayatPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:64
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
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:64
 * @route '/rilt/farmasi/riwayat-pengeluaran-obat'
 */
riwayatPengeluaranObat.url = (options?: RouteQueryOptions) => {
    return riwayatPengeluaranObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::riwayatPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:64
 * @route '/rilt/farmasi/riwayat-pengeluaran-obat'
 */
riwayatPengeluaranObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: riwayatPengeluaranObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::riwayatPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:64
 * @route '/rilt/farmasi/riwayat-pengeluaran-obat'
 */
riwayatPengeluaranObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: riwayatPengeluaranObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::exportRiwayatPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:97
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
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:97
 * @route '/rilt/farmasi/riwayat-pengeluaran-obat/export'
 */
exportRiwayatPengeluaranObat.url = (options?: RouteQueryOptions) => {
    return exportRiwayatPengeluaranObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::exportRiwayatPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:97
 * @route '/rilt/farmasi/riwayat-pengeluaran-obat/export'
 */
exportRiwayatPengeluaranObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportRiwayatPengeluaranObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::exportRiwayatPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:97
 * @route '/rilt/farmasi/riwayat-pengeluaran-obat/export'
 */
exportRiwayatPengeluaranObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportRiwayatPengeluaranObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::laporanObatPasien
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:114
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
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:114
 * @route '/rilt/farmasi/laporan-obat-pasien'
 */
laporanObatPasien.url = (options?: RouteQueryOptions) => {
    return laporanObatPasien.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::laporanObatPasien
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:114
 * @route '/rilt/farmasi/laporan-obat-pasien'
 */
laporanObatPasien.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporanObatPasien.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::laporanObatPasien
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:114
 * @route '/rilt/farmasi/laporan-obat-pasien'
 */
laporanObatPasien.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: laporanObatPasien.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::laporanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:134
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
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:134
 * @route '/rilt/farmasi/laporan-resep'
 */
laporanResep.url = (options?: RouteQueryOptions) => {
    return laporanResep.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::laporanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:134
 * @route '/rilt/farmasi/laporan-resep'
 */
laporanResep.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporanResep.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::laporanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:134
 * @route '/rilt/farmasi/laporan-resep'
 */
laporanResep.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: laporanResep.url(options),
    method: 'head',
})
const FarmasiLaporanRiltController = { monitoringStok, buatPoStokMin, narkotikaSipnap, simpanSpKhusus, printSpKhusus, pengeluaranObat, exportPengeluaranObat, riwayatPengeluaranObat, exportRiwayatPengeluaranObat, laporanObatPasien, laporanResep }

export default FarmasiLaporanRiltController
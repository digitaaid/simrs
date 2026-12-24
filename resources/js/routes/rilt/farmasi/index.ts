import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import penerimaanResepAf0a2a from './penerimaan-resep'
import satuanKemasanB61a92 from './satuan-kemasan'
import supplierObatB3c694 from './supplier-obat'
import obatE6960e from './obat'
import stokObat0a406a from './stok-obat'
import pemesananObat9fe4b4 from './pemesanan-obat'
import stokOpname219d7e from './stok-opname'
import mutasiDepo8ace3d from './mutasi-depo'
import monitoringStok4f1340 from './monitoring-stok'
import farmasiKlinis4e50a0 from './farmasi-klinis'
import narkotikaSipnap29197d from './narkotika-sipnap'
import laporanPengeluaranObat48bb2e from './laporan-pengeluaran-obat'
import riwayatPengeluaranObatE84c97 from './riwayat-pengeluaran-obat'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penerimaanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:312
 * @route '/rilt/farmasi/penerimaan-resep'
 */
export const penerimaanResep = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: penerimaanResep.url(options),
    method: 'get',
})

penerimaanResep.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/penerimaan-resep',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penerimaanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:312
 * @route '/rilt/farmasi/penerimaan-resep'
 */
penerimaanResep.url = (options?: RouteQueryOptions) => {
    return penerimaanResep.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penerimaanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:312
 * @route '/rilt/farmasi/penerimaan-resep'
 */
penerimaanResep.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: penerimaanResep.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penerimaanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:312
 * @route '/rilt/farmasi/penerimaan-resep'
 */
penerimaanResep.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: penerimaanResep.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1393
 * @route '/rilt/farmasi/cari-obat'
 */
export const cariObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariObat.url(options),
    method: 'get',
})

cariObat.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/cari-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1393
 * @route '/rilt/farmasi/cari-obat'
 */
cariObat.url = (options?: RouteQueryOptions) => {
    return cariObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1393
 * @route '/rilt/farmasi/cari-obat'
 */
cariObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1393
 * @route '/rilt/farmasi/cari-obat'
 */
cariObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::satuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:35
 * @route '/rilt/farmasi/satuan-kemasan'
 */
export const satuanKemasan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: satuanKemasan.url(options),
    method: 'get',
})

satuanKemasan.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/satuan-kemasan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::satuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:35
 * @route '/rilt/farmasi/satuan-kemasan'
 */
satuanKemasan.url = (options?: RouteQueryOptions) => {
    return satuanKemasan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::satuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:35
 * @route '/rilt/farmasi/satuan-kemasan'
 */
satuanKemasan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: satuanKemasan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::satuanKemasan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:35
 * @route '/rilt/farmasi/satuan-kemasan'
 */
satuanKemasan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: satuanKemasan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::supplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:77
 * @route '/rilt/farmasi/supplier-obat'
 */
export const supplierObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: supplierObat.url(options),
    method: 'get',
})

supplierObat.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/supplier-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::supplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:77
 * @route '/rilt/farmasi/supplier-obat'
 */
supplierObat.url = (options?: RouteQueryOptions) => {
    return supplierObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::supplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:77
 * @route '/rilt/farmasi/supplier-obat'
 */
supplierObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: supplierObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::supplierObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:77
 * @route '/rilt/farmasi/supplier-obat'
 */
supplierObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: supplierObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::obat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:146
 * @route '/rilt/farmasi/obat'
 */
export const obat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: obat.url(options),
    method: 'get',
})

obat.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::obat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:146
 * @route '/rilt/farmasi/obat'
 */
obat.url = (options?: RouteQueryOptions) => {
    return obat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::obat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:146
 * @route '/rilt/farmasi/obat'
 */
obat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: obat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::obat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:146
 * @route '/rilt/farmasi/obat'
 */
obat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: obat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::stokObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:278
 * @route '/rilt/farmasi/stok-obat'
 */
export const stokObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: stokObat.url(options),
    method: 'get',
})

stokObat.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/stok-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::stokObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:278
 * @route '/rilt/farmasi/stok-obat'
 */
stokObat.url = (options?: RouteQueryOptions) => {
    return stokObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::stokObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:278
 * @route '/rilt/farmasi/stok-obat'
 */
stokObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: stokObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::stokObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:278
 * @route '/rilt/farmasi/stok-obat'
 */
stokObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: stokObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::pemesananObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:370
 * @route '/rilt/farmasi/pemesanan-obat'
 */
export const pemesananObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pemesananObat.url(options),
    method: 'get',
})

pemesananObat.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/pemesanan-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::pemesananObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:370
 * @route '/rilt/farmasi/pemesanan-obat'
 */
pemesananObat.url = (options?: RouteQueryOptions) => {
    return pemesananObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::pemesananObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:370
 * @route '/rilt/farmasi/pemesanan-obat'
 */
pemesananObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pemesananObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::pemesananObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:370
 * @route '/rilt/farmasi/pemesanan-obat'
 */
pemesananObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pemesananObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::stokOpname
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:449
 * @route '/rilt/farmasi/stok-opname'
 */
export const stokOpname = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: stokOpname.url(options),
    method: 'get',
})

stokOpname.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/stok-opname',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::stokOpname
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:449
 * @route '/rilt/farmasi/stok-opname'
 */
stokOpname.url = (options?: RouteQueryOptions) => {
    return stokOpname.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::stokOpname
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:449
 * @route '/rilt/farmasi/stok-opname'
 */
stokOpname.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: stokOpname.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::stokOpname
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:449
 * @route '/rilt/farmasi/stok-opname'
 */
stokOpname.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: stokOpname.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::mutasiDepo
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:567
 * @route '/rilt/farmasi/mutasi-depo'
 */
export const mutasiDepo = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: mutasiDepo.url(options),
    method: 'get',
})

mutasiDepo.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/mutasi-depo',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::mutasiDepo
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:567
 * @route '/rilt/farmasi/mutasi-depo'
 */
mutasiDepo.url = (options?: RouteQueryOptions) => {
    return mutasiDepo.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::mutasiDepo
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:567
 * @route '/rilt/farmasi/mutasi-depo'
 */
mutasiDepo.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: mutasiDepo.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiMasterRiltController::mutasiDepo
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiMasterRiltController.php:567
 * @route '/rilt/farmasi/mutasi-depo'
 */
mutasiDepo.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: mutasiDepo.url(options),
    method: 'head',
})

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
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::farmasiKlinis
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1285
 * @route '/rilt/farmasi/farmasi-klinis'
 */
export const farmasiKlinis = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: farmasiKlinis.url(options),
    method: 'get',
})

farmasiKlinis.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/farmasi-klinis',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::farmasiKlinis
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1285
 * @route '/rilt/farmasi/farmasi-klinis'
 */
farmasiKlinis.url = (options?: RouteQueryOptions) => {
    return farmasiKlinis.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::farmasiKlinis
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1285
 * @route '/rilt/farmasi/farmasi-klinis'
 */
farmasiKlinis.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: farmasiKlinis.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::farmasiKlinis
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1285
 * @route '/rilt/farmasi/farmasi-klinis'
 */
farmasiKlinis.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: farmasiKlinis.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::narkotikaSipnap
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:335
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
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:335
 * @route '/rilt/farmasi/narkotika-sipnap'
 */
narkotikaSipnap.url = (options?: RouteQueryOptions) => {
    return narkotikaSipnap.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::narkotikaSipnap
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:335
 * @route '/rilt/farmasi/narkotika-sipnap'
 */
narkotikaSipnap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: narkotikaSipnap.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::narkotikaSipnap
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:335
 * @route '/rilt/farmasi/narkotika-sipnap'
 */
narkotikaSipnap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: narkotikaSipnap.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::laporanPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:31
 * @route '/rilt/farmasi/laporan-pengeluaran-obat'
 */
export const laporanPengeluaranObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporanPengeluaranObat.url(options),
    method: 'get',
})

laporanPengeluaranObat.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/laporan-pengeluaran-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::laporanPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:31
 * @route '/rilt/farmasi/laporan-pengeluaran-obat'
 */
laporanPengeluaranObat.url = (options?: RouteQueryOptions) => {
    return laporanPengeluaranObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::laporanPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:31
 * @route '/rilt/farmasi/laporan-pengeluaran-obat'
 */
laporanPengeluaranObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporanPengeluaranObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiLaporanRiltController::laporanPengeluaranObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiLaporanRiltController.php:31
 * @route '/rilt/farmasi/laporan-pengeluaran-obat'
 */
laporanPengeluaranObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: laporanPengeluaranObat.url(options),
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
const farmasi = {
    penerimaanResep: Object.assign(penerimaanResep, penerimaanResepAf0a2a),
cariObat: Object.assign(cariObat, cariObat),
satuanKemasan: Object.assign(satuanKemasan, satuanKemasanB61a92),
supplierObat: Object.assign(supplierObat, supplierObatB3c694),
obat: Object.assign(obat, obatE6960e),
stokObat: Object.assign(stokObat, stokObat0a406a),
pemesananObat: Object.assign(pemesananObat, pemesananObat9fe4b4),
stokOpname: Object.assign(stokOpname, stokOpname219d7e),
mutasiDepo: Object.assign(mutasiDepo, mutasiDepo8ace3d),
monitoringStok: Object.assign(monitoringStok, monitoringStok4f1340),
farmasiKlinis: Object.assign(farmasiKlinis, farmasiKlinis4e50a0),
narkotikaSipnap: Object.assign(narkotikaSipnap, narkotikaSipnap29197d),
laporanPengeluaranObat: Object.assign(laporanPengeluaranObat, laporanPengeluaranObat48bb2e),
riwayatPengeluaranObat: Object.assign(riwayatPengeluaranObat, riwayatPengeluaranObatE84c97),
laporanObatPasien: Object.assign(laporanObatPasien, laporanObatPasien),
laporanResep: Object.assign(laporanResep, laporanResep),
}

export default farmasi
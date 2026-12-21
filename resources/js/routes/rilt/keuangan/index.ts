import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import transaksiKasir7c6ffc from './transaksi-kasir'
import manajemen7fef6d from './manajemen'
import kepegawaian016a33 from './kepegawaian'
/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::dashboard
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:34
 * @route '/rilt/keuangan/dashboard'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})

dashboard.definition = {
    methods: ["get","head"],
    url: '/rilt/keuangan/dashboard',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::dashboard
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:34
 * @route '/rilt/keuangan/dashboard'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::dashboard
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:34
 * @route '/rilt/keuangan/dashboard'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::dashboard
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:34
 * @route '/rilt/keuangan/dashboard'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::transaksiKasir
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:60
 * @route '/rilt/keuangan/transaksi-kasir'
 */
export const transaksiKasir = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: transaksiKasir.url(options),
    method: 'get',
})

transaksiKasir.definition = {
    methods: ["get","head"],
    url: '/rilt/keuangan/transaksi-kasir',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::transaksiKasir
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:60
 * @route '/rilt/keuangan/transaksi-kasir'
 */
transaksiKasir.url = (options?: RouteQueryOptions) => {
    return transaksiKasir.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::transaksiKasir
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:60
 * @route '/rilt/keuangan/transaksi-kasir'
 */
transaksiKasir.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: transaksiKasir.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::transaksiKasir
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:60
 * @route '/rilt/keuangan/transaksi-kasir'
 */
transaksiKasir.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: transaksiKasir.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::manajemen
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:277
 * @route '/rilt/keuangan/manajemen'
 */
export const manajemen = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: manajemen.url(options),
    method: 'get',
})

manajemen.definition = {
    methods: ["get","head"],
    url: '/rilt/keuangan/manajemen',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::manajemen
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:277
 * @route '/rilt/keuangan/manajemen'
 */
manajemen.url = (options?: RouteQueryOptions) => {
    return manajemen.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::manajemen
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:277
 * @route '/rilt/keuangan/manajemen'
 */
manajemen.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: manajemen.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::manajemen
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:277
 * @route '/rilt/keuangan/manajemen'
 */
manajemen.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: manajemen.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::kepegawaian
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:448
 * @route '/rilt/keuangan/kepegawaian'
 */
export const kepegawaian = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kepegawaian.url(options),
    method: 'get',
})

kepegawaian.definition = {
    methods: ["get","head"],
    url: '/rilt/keuangan/kepegawaian',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::kepegawaian
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:448
 * @route '/rilt/keuangan/kepegawaian'
 */
kepegawaian.url = (options?: RouteQueryOptions) => {
    return kepegawaian.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::kepegawaian
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:448
 * @route '/rilt/keuangan/kepegawaian'
 */
kepegawaian.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kepegawaian.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::kepegawaian
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:448
 * @route '/rilt/keuangan/kepegawaian'
 */
kepegawaian.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: kepegawaian.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::laporan
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:707
 * @route '/rilt/keuangan/laporan'
 */
export const laporan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporan.url(options),
    method: 'get',
})

laporan.definition = {
    methods: ["get","head"],
    url: '/rilt/keuangan/laporan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::laporan
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:707
 * @route '/rilt/keuangan/laporan'
 */
laporan.url = (options?: RouteQueryOptions) => {
    return laporan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::laporan
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:707
 * @route '/rilt/keuangan/laporan'
 */
laporan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::laporan
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:707
 * @route '/rilt/keuangan/laporan'
 */
laporan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: laporan.url(options),
    method: 'head',
})
const keuangan = {
    dashboard: Object.assign(dashboard, dashboard),
transaksiKasir: Object.assign(transaksiKasir, transaksiKasir7c6ffc),
manajemen: Object.assign(manajemen, manajemen7fef6d),
kepegawaian: Object.assign(kepegawaian, kepegawaian016a33),
laporan: Object.assign(laporan, laporan),
}

export default keuangan
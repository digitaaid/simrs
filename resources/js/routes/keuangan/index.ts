import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
import transaksi from './transaksi'
import print from './print'
import exportMethod from './export'
/**
* @see \App\Livewire\Keuangan\EksekutifDashboard::__invoke
 * @see app/Livewire/Keuangan/EksekutifDashboard.php:7
 * @route '/keuangan/dashboard'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})

dashboard.definition = {
    methods: ["get","head"],
    url: '/keuangan/dashboard',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Keuangan\EksekutifDashboard::__invoke
 * @see app/Livewire/Keuangan/EksekutifDashboard.php:7
 * @route '/keuangan/dashboard'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Keuangan\EksekutifDashboard::__invoke
 * @see app/Livewire/Keuangan/EksekutifDashboard.php:7
 * @route '/keuangan/dashboard'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Keuangan\EksekutifDashboard::__invoke
 * @see app/Livewire/Keuangan/EksekutifDashboard.php:7
 * @route '/keuangan/dashboard'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Keuangan\ManajemenKeuanganIndex::__invoke
 * @see app/Livewire/Keuangan/ManajemenKeuanganIndex.php:7
 * @route '/keuangan/manajemen'
 */
export const manajemen = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: manajemen.url(options),
    method: 'get',
})

manajemen.definition = {
    methods: ["get","head"],
    url: '/keuangan/manajemen',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Keuangan\ManajemenKeuanganIndex::__invoke
 * @see app/Livewire/Keuangan/ManajemenKeuanganIndex.php:7
 * @route '/keuangan/manajemen'
 */
manajemen.url = (options?: RouteQueryOptions) => {
    return manajemen.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Keuangan\ManajemenKeuanganIndex::__invoke
 * @see app/Livewire/Keuangan/ManajemenKeuanganIndex.php:7
 * @route '/keuangan/manajemen'
 */
manajemen.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: manajemen.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Keuangan\ManajemenKeuanganIndex::__invoke
 * @see app/Livewire/Keuangan/ManajemenKeuanganIndex.php:7
 * @route '/keuangan/manajemen'
 */
manajemen.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: manajemen.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Keuangan\PayrollKepegawaianIndex::__invoke
 * @see app/Livewire/Keuangan/PayrollKepegawaianIndex.php:7
 * @route '/keuangan/kepegawaian'
 */
export const kepegawaian = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kepegawaian.url(options),
    method: 'get',
})

kepegawaian.definition = {
    methods: ["get","head"],
    url: '/keuangan/kepegawaian',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Keuangan\PayrollKepegawaianIndex::__invoke
 * @see app/Livewire/Keuangan/PayrollKepegawaianIndex.php:7
 * @route '/keuangan/kepegawaian'
 */
kepegawaian.url = (options?: RouteQueryOptions) => {
    return kepegawaian.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Keuangan\PayrollKepegawaianIndex::__invoke
 * @see app/Livewire/Keuangan/PayrollKepegawaianIndex.php:7
 * @route '/keuangan/kepegawaian'
 */
kepegawaian.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kepegawaian.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Keuangan\PayrollKepegawaianIndex::__invoke
 * @see app/Livewire/Keuangan/PayrollKepegawaianIndex.php:7
 * @route '/keuangan/kepegawaian'
 */
kepegawaian.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: kepegawaian.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Keuangan\LaporanKeuanganIndex::__invoke
 * @see app/Livewire/Keuangan/LaporanKeuanganIndex.php:7
 * @route '/keuangan/laporan'
 */
export const laporan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporan.url(options),
    method: 'get',
})

laporan.definition = {
    methods: ["get","head"],
    url: '/keuangan/laporan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Keuangan\LaporanKeuanganIndex::__invoke
 * @see app/Livewire/Keuangan/LaporanKeuanganIndex.php:7
 * @route '/keuangan/laporan'
 */
laporan.url = (options?: RouteQueryOptions) => {
    return laporan.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Keuangan\LaporanKeuanganIndex::__invoke
 * @see app/Livewire/Keuangan/LaporanKeuanganIndex.php:7
 * @route '/keuangan/laporan'
 */
laporan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporan.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Keuangan\LaporanKeuanganIndex::__invoke
 * @see app/Livewire/Keuangan/LaporanKeuanganIndex.php:7
 * @route '/keuangan/laporan'
 */
laporan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: laporan.url(options),
    method: 'head',
})
const keuangan = {
    dashboard: Object.assign(dashboard, dashboard),
transaksi: Object.assign(transaksi, transaksi),
manajemen: Object.assign(manajemen, manajemen),
kepegawaian: Object.assign(kepegawaian, kepegawaian),
laporan: Object.assign(laporan, laporan),
print: Object.assign(print, print),
export: Object.assign(exportMethod, exportMethod),
}

export default keuangan
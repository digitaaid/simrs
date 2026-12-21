import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanAplikasiController::index
 * @see app/Http/Controllers/Rilt/Admin/PengetesanAplikasiController.php:35
 * @route '/rilt/pengetesan-aplikasi'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/pengetesan-aplikasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanAplikasiController::index
 * @see app/Http/Controllers/Rilt/Admin/PengetesanAplikasiController.php:35
 * @route '/rilt/pengetesan-aplikasi'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanAplikasiController::index
 * @see app/Http/Controllers/Rilt/Admin/PengetesanAplikasiController.php:35
 * @route '/rilt/pengetesan-aplikasi'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanAplikasiController::index
 * @see app/Http/Controllers/Rilt/Admin/PengetesanAplikasiController.php:35
 * @route '/rilt/pengetesan-aplikasi'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanAplikasiController::syncSidebarPermissions
 * @see app/Http/Controllers/Rilt/Admin/PengetesanAplikasiController.php:76
 * @route '/rilt/pengetesan-aplikasi/sync-permissions'
 */
export const syncSidebarPermissions = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncSidebarPermissions.url(options),
    method: 'post',
})

syncSidebarPermissions.definition = {
    methods: ["post"],
    url: '/rilt/pengetesan-aplikasi/sync-permissions',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanAplikasiController::syncSidebarPermissions
 * @see app/Http/Controllers/Rilt/Admin/PengetesanAplikasiController.php:76
 * @route '/rilt/pengetesan-aplikasi/sync-permissions'
 */
syncSidebarPermissions.url = (options?: RouteQueryOptions) => {
    return syncSidebarPermissions.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanAplikasiController::syncSidebarPermissions
 * @see app/Http/Controllers/Rilt/Admin/PengetesanAplikasiController.php:76
 * @route '/rilt/pengetesan-aplikasi/sync-permissions'
 */
syncSidebarPermissions.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncSidebarPermissions.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanAplikasiController::testBridging
 * @see app/Http/Controllers/Rilt/Admin/PengetesanAplikasiController.php:113
 * @route '/rilt/pengetesan-aplikasi/test-bridging'
 */
export const testBridging = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testBridging.url(options),
    method: 'post',
})

testBridging.definition = {
    methods: ["post"],
    url: '/rilt/pengetesan-aplikasi/test-bridging',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanAplikasiController::testBridging
 * @see app/Http/Controllers/Rilt/Admin/PengetesanAplikasiController.php:113
 * @route '/rilt/pengetesan-aplikasi/test-bridging'
 */
testBridging.url = (options?: RouteQueryOptions) => {
    return testBridging.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanAplikasiController::testBridging
 * @see app/Http/Controllers/Rilt/Admin/PengetesanAplikasiController.php:113
 * @route '/rilt/pengetesan-aplikasi/test-bridging'
 */
testBridging.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testBridging.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanAplikasiController::testPdf
 * @see app/Http/Controllers/Rilt/Admin/PengetesanAplikasiController.php:140
 * @route '/rilt/pengetesan-aplikasi/test-pdf'
 */
export const testPdf = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testPdf.url(options),
    method: 'post',
})

testPdf.definition = {
    methods: ["post"],
    url: '/rilt/pengetesan-aplikasi/test-pdf',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanAplikasiController::testPdf
 * @see app/Http/Controllers/Rilt/Admin/PengetesanAplikasiController.php:140
 * @route '/rilt/pengetesan-aplikasi/test-pdf'
 */
testPdf.url = (options?: RouteQueryOptions) => {
    return testPdf.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanAplikasiController::testPdf
 * @see app/Http/Controllers/Rilt/Admin/PengetesanAplikasiController.php:140
 * @route '/rilt/pengetesan-aplikasi/test-pdf'
 */
testPdf.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testPdf.url(options),
    method: 'post',
})
const PengetesanAplikasiController = { index, syncSidebarPermissions, testBridging, testPdf }

export default PengetesanAplikasiController
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::index
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:503
 * @route '/bpjs/antrian/pengaturan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/pengaturan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::index
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:503
 * @route '/bpjs/antrian/pengaturan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::index
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:503
 * @route '/bpjs/antrian/pengaturan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::index
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:503
 * @route '/bpjs/antrian/pengaturan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:534
 * @route '/bpjs/antrian/pengaturan'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/bpjs/antrian/pengaturan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:534
 * @route '/bpjs/antrian/pengaturan'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:534
 * @route '/bpjs/antrian/pengaturan'
 */
update.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:634
 * @route '/bpjs/antrian/pengaturan/test-koneksi'
 */
export const testKoneksi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

testKoneksi.definition = {
    methods: ["post"],
    url: '/bpjs/antrian/pengaturan/test-koneksi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:634
 * @route '/bpjs/antrian/pengaturan/test-koneksi'
 */
testKoneksi.url = (options?: RouteQueryOptions) => {
    return testKoneksi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:634
 * @route '/bpjs/antrian/pengaturan/test-koneksi'
 */
testKoneksi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::logKredensial
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:657
 * @route '/bpjs/antrian/pengaturan/log-kredensial'
 */
export const logKredensial = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logKredensial.url(options),
    method: 'post',
})

logKredensial.definition = {
    methods: ["post"],
    url: '/bpjs/antrian/pengaturan/log-kredensial',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::logKredensial
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:657
 * @route '/bpjs/antrian/pengaturan/log-kredensial'
 */
logKredensial.url = (options?: RouteQueryOptions) => {
    return logKredensial.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::logKredensial
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:657
 * @route '/bpjs/antrian/pengaturan/log-kredensial'
 */
logKredensial.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logKredensial.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::revealKredensial
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:575
 * @route '/bpjs/antrian/pengaturan/reveal-kredensial'
 */
export const revealKredensial = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: revealKredensial.url(options),
    method: 'post',
})

revealKredensial.definition = {
    methods: ["post"],
    url: '/bpjs/antrian/pengaturan/reveal-kredensial',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::revealKredensial
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:575
 * @route '/bpjs/antrian/pengaturan/reveal-kredensial'
 */
revealKredensial.url = (options?: RouteQueryOptions) => {
    return revealKredensial.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::revealKredensial
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:575
 * @route '/bpjs/antrian/pengaturan/reveal-kredensial'
 */
revealKredensial.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: revealKredensial.url(options),
    method: 'post',
})
const antrian = {
    index: Object.assign(index, index),
update: Object.assign(update, update),
testKoneksi: Object.assign(testKoneksi, testKoneksi),
logKredensial: Object.assign(logKredensial, logKredensial),
revealKredensial: Object.assign(revealKredensial, revealKredensial),
}

export default antrian
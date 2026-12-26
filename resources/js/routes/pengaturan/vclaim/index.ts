import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::index
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1465
 * @route '/bpjs/vclaim/pengaturan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/pengaturan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::index
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1465
 * @route '/bpjs/vclaim/pengaturan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::index
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1465
 * @route '/bpjs/vclaim/pengaturan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::index
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1465
 * @route '/bpjs/vclaim/pengaturan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1483
 * @route '/bpjs/vclaim/pengaturan'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/pengaturan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1483
 * @route '/bpjs/vclaim/pengaturan'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1483
 * @route '/bpjs/vclaim/pengaturan'
 */
update.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1513
 * @route '/bpjs/vclaim/pengaturan/test-koneksi'
 */
export const testKoneksi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

testKoneksi.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/pengaturan/test-koneksi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1513
 * @route '/bpjs/vclaim/pengaturan/test-koneksi'
 */
testKoneksi.url = (options?: RouteQueryOptions) => {
    return testKoneksi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1513
 * @route '/bpjs/vclaim/pengaturan/test-koneksi'
 */
testKoneksi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})
const vclaim = {
    index: Object.assign(index, index),
update: Object.assign(update, update),
testKoneksi: Object.assign(testKoneksi, testKoneksi),
}

export default vclaim
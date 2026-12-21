import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:560
 * @route '/rilt/bpjs/vclaim/pengaturan'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/rilt/bpjs/vclaim/pengaturan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:560
 * @route '/rilt/bpjs/vclaim/pengaturan'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:560
 * @route '/rilt/bpjs/vclaim/pengaturan'
 */
update.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:590
 * @route '/rilt/bpjs/vclaim/pengaturan/test-koneksi'
 */
export const testKoneksi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

testKoneksi.definition = {
    methods: ["post"],
    url: '/rilt/bpjs/vclaim/pengaturan/test-koneksi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:590
 * @route '/rilt/bpjs/vclaim/pengaturan/test-koneksi'
 */
testKoneksi.url = (options?: RouteQueryOptions) => {
    return testKoneksi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:590
 * @route '/rilt/bpjs/vclaim/pengaturan/test-koneksi'
 */
testKoneksi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})
const pengaturan = {
    update: Object.assign(update, update),
testKoneksi: Object.assign(testKoneksi, testKoneksi),
}

export default pengaturan
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::update
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2306
 * @route '/rilt/satusehat/pengaturan'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/pengaturan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::update
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2306
 * @route '/rilt/satusehat/pengaturan'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::update
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2306
 * @route '/rilt/satusehat/pengaturan'
 */
update.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::revealCredential
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2366
 * @route '/rilt/satusehat/pengaturan/reveal-credential'
 */
export const revealCredential = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: revealCredential.url(options),
    method: 'post',
})

revealCredential.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/pengaturan/reveal-credential',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::revealCredential
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2366
 * @route '/rilt/satusehat/pengaturan/reveal-credential'
 */
revealCredential.url = (options?: RouteQueryOptions) => {
    return revealCredential.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::revealCredential
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2366
 * @route '/rilt/satusehat/pengaturan/reveal-credential'
 */
revealCredential.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: revealCredential.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::wilayah
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2422
 * @route '/rilt/satusehat/pengaturan/wilayah'
 */
export const wilayah = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: wilayah.url(options),
    method: 'get',
})

wilayah.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/pengaturan/wilayah',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::wilayah
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2422
 * @route '/rilt/satusehat/pengaturan/wilayah'
 */
wilayah.url = (options?: RouteQueryOptions) => {
    return wilayah.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::wilayah
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2422
 * @route '/rilt/satusehat/pengaturan/wilayah'
 */
wilayah.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: wilayah.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::wilayah
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2422
 * @route '/rilt/satusehat/pengaturan/wilayah'
 */
wilayah.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: wilayah.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testToken
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2504
 * @route '/rilt/satusehat/pengaturan/test-token'
 */
export const testToken = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testToken.url(options),
    method: 'post',
})

testToken.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/pengaturan/test-token',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testToken
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2504
 * @route '/rilt/satusehat/pengaturan/test-token'
 */
testToken.url = (options?: RouteQueryOptions) => {
    return testToken.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testToken
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2504
 * @route '/rilt/satusehat/pengaturan/test-token'
 */
testToken.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testToken.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2550
 * @route '/rilt/satusehat/pengaturan/test-koneksi'
 */
export const testKoneksi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

testKoneksi.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/pengaturan/test-koneksi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2550
 * @route '/rilt/satusehat/pengaturan/test-koneksi'
 */
testKoneksi.url = (options?: RouteQueryOptions) => {
    return testKoneksi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2550
 * @route '/rilt/satusehat/pengaturan/test-koneksi'
 */
testKoneksi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testPatient
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2668
 * @route '/rilt/satusehat/pengaturan/test-patient'
 */
export const testPatient = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testPatient.url(options),
    method: 'post',
})

testPatient.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/pengaturan/test-patient',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testPatient
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2668
 * @route '/rilt/satusehat/pengaturan/test-patient'
 */
testPatient.url = (options?: RouteQueryOptions) => {
    return testPatient.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::testPatient
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:2668
 * @route '/rilt/satusehat/pengaturan/test-patient'
 */
testPatient.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testPatient.url(options),
    method: 'post',
})
const pengaturan = {
    update: Object.assign(update, update),
revealCredential: Object.assign(revealCredential, revealCredential),
wilayah: Object.assign(wilayah, wilayah),
testToken: Object.assign(testToken, testToken),
testKoneksi: Object.assign(testKoneksi, testKoneksi),
testPatient: Object.assign(testPatient, testPatient),
}

export default pengaturan
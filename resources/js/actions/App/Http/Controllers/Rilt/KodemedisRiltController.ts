import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::referensi
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:21
 * @route '/rilt/kodemedis/referensi'
 */
export const referensi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: referensi.url(options),
    method: 'get',
})

referensi.definition = {
    methods: ["get","head"],
    url: '/rilt/kodemedis/referensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::referensi
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:21
 * @route '/rilt/kodemedis/referensi'
 */
referensi.url = (options?: RouteQueryOptions) => {
    return referensi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::referensi
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:21
 * @route '/rilt/kodemedis/referensi'
 */
referensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: referensi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::referensi
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:21
 * @route '/rilt/kodemedis/referensi'
 */
referensi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: referensi.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::search
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:43
 * @route '/rilt/kodemedis/referensi/search'
 */
export const search = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: search.url(options),
    method: 'post',
})

search.definition = {
    methods: ["post"],
    url: '/rilt/kodemedis/referensi/search',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::search
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:43
 * @route '/rilt/kodemedis/referensi/search'
 */
search.url = (options?: RouteQueryOptions) => {
    return search.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::search
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:43
 * @route '/rilt/kodemedis/referensi/search'
 */
search.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: search.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::kptlDetail
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:246
 * @route '/rilt/kodemedis/referensi/kptl-detail'
 */
export const kptlDetail = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: kptlDetail.url(options),
    method: 'post',
})

kptlDetail.definition = {
    methods: ["post"],
    url: '/rilt/kodemedis/referensi/kptl-detail',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::kptlDetail
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:246
 * @route '/rilt/kodemedis/referensi/kptl-detail'
 */
kptlDetail.url = (options?: RouteQueryOptions) => {
    return kptlDetail.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::kptlDetail
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:246
 * @route '/rilt/kodemedis/referensi/kptl-detail'
 */
kptlDetail.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: kptlDetail.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:266
 * @route '/rilt/kodemedis/pengaturan'
 */
export const pengaturan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengaturan.url(options),
    method: 'get',
})

pengaturan.definition = {
    methods: ["get","head"],
    url: '/rilt/kodemedis/pengaturan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:266
 * @route '/rilt/kodemedis/pengaturan'
 */
pengaturan.url = (options?: RouteQueryOptions) => {
    return pengaturan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:266
 * @route '/rilt/kodemedis/pengaturan'
 */
pengaturan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengaturan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:266
 * @route '/rilt/kodemedis/pengaturan'
 */
pengaturan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pengaturan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:285
 * @route '/rilt/kodemedis/pengaturan'
 */
export const updatePengaturan = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePengaturan.url(options),
    method: 'post',
})

updatePengaturan.definition = {
    methods: ["post"],
    url: '/rilt/kodemedis/pengaturan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:285
 * @route '/rilt/kodemedis/pengaturan'
 */
updatePengaturan.url = (options?: RouteQueryOptions) => {
    return updatePengaturan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:285
 * @route '/rilt/kodemedis/pengaturan'
 */
updatePengaturan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePengaturan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:320
 * @route '/rilt/kodemedis/pengaturan/test-koneksi'
 */
export const testKoneksi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

testKoneksi.definition = {
    methods: ["post"],
    url: '/rilt/kodemedis/pengaturan/test-koneksi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:320
 * @route '/rilt/kodemedis/pengaturan/test-koneksi'
 */
testKoneksi.url = (options?: RouteQueryOptions) => {
    return testKoneksi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:320
 * @route '/rilt/kodemedis/pengaturan/test-koneksi'
 */
testKoneksi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})
const KodemedisRiltController = { referensi, search, kptlDetail, pengaturan, updatePengaturan, testKoneksi }

export default KodemedisRiltController
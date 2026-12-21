import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::index
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:21
 * @route '/rilt/kodemedis/referensi'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/kodemedis/referensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::index
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:21
 * @route '/rilt/kodemedis/referensi'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::index
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:21
 * @route '/rilt/kodemedis/referensi'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\KodemedisRiltController::index
 * @see app/Http/Controllers/Rilt/KodemedisRiltController.php:21
 * @route '/rilt/kodemedis/referensi'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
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
const referensi = {
    index: Object.assign(index, index),
search: Object.assign(search, search),
kptlDetail: Object.assign(kptlDetail, kptlDetail),
}

export default referensi
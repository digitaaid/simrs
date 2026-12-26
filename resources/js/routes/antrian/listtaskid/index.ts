import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::kirim
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:860
 * @route '/bpjs/antrian/listtaskid/kirim'
 */
export const kirim = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: kirim.url(options),
    method: 'post',
})

kirim.definition = {
    methods: ["post"],
    url: '/bpjs/antrian/listtaskid/kirim',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::kirim
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:860
 * @route '/bpjs/antrian/listtaskid/kirim'
 */
kirim.url = (options?: RouteQueryOptions) => {
    return kirim.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::kirim
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:860
 * @route '/bpjs/antrian/listtaskid/kirim'
 */
kirim.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: kirim.url(options),
    method: 'post',
})
const listtaskid = {
    kirim: Object.assign(kirim, kirim),
}

export default listtaskid
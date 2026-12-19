import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::store
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:200
 * @route '/rilt/rajal/pendaftaran/api/pasien'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/rilt/rajal/pendaftaran/api/pasien',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::store
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:200
 * @route '/rilt/rajal/pendaftaran/api/pasien'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::store
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:200
 * @route '/rilt/rajal/pendaftaran/api/pasien'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})
const pasien = {
    store: Object.assign(store, store),
}

export default pasien
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::kunjungan
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:108
 * @route '/rilt/upload-berkas/api/kunjungan'
 */
export const kunjungan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kunjungan.url(options),
    method: 'get',
})

kunjungan.definition = {
    methods: ["get","head"],
    url: '/rilt/upload-berkas/api/kunjungan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::kunjungan
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:108
 * @route '/rilt/upload-berkas/api/kunjungan'
 */
kunjungan.url = (options?: RouteQueryOptions) => {
    return kunjungan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::kunjungan
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:108
 * @route '/rilt/upload-berkas/api/kunjungan'
 */
kunjungan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kunjungan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::kunjungan
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:108
 * @route '/rilt/upload-berkas/api/kunjungan'
 */
kunjungan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: kunjungan.url(options),
    method: 'head',
})
const api = {
    kunjungan: Object.assign(kunjungan, kunjungan),
}

export default api
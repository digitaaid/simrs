import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::update
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:93
 * @route '/rilt/pengaturan-aplikasi/settings'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/rilt/pengaturan-aplikasi/settings',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::update
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:93
 * @route '/rilt/pengaturan-aplikasi/settings'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::update
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:93
 * @route '/rilt/pengaturan-aplikasi/settings'
 */
update.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})
const settings = {
    update: Object.assign(update, update),
}

export default settings
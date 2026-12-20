import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import method2fa from './2fa'
/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::update
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:58
 * @route '/rilt/profil'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/rilt/profil',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::update
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:58
 * @route '/rilt/profil'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::update
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:58
 * @route '/rilt/profil'
 */
update.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
})
const profil = {
    update: Object.assign(update, update),
2fa: Object.assign(method2fa, method2fa),
}

export default profil
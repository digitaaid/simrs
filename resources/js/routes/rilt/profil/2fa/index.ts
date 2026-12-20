import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::start
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:86
 * @route '/rilt/profil/2fa/start'
 */
export const start = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: start.url(options),
    method: 'post',
})

start.definition = {
    methods: ["post"],
    url: '/rilt/profil/2fa/start',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::start
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:86
 * @route '/rilt/profil/2fa/start'
 */
start.url = (options?: RouteQueryOptions) => {
    return start.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::start
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:86
 * @route '/rilt/profil/2fa/start'
 */
start.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: start.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::confirm
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:93
 * @route '/rilt/profil/2fa/confirm'
 */
export const confirm = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: confirm.url(options),
    method: 'post',
})

confirm.definition = {
    methods: ["post"],
    url: '/rilt/profil/2fa/confirm',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::confirm
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:93
 * @route '/rilt/profil/2fa/confirm'
 */
confirm.url = (options?: RouteQueryOptions) => {
    return confirm.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::confirm
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:93
 * @route '/rilt/profil/2fa/confirm'
 */
confirm.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: confirm.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::cancel
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:130
 * @route '/rilt/profil/2fa/cancel'
 */
export const cancel = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancel.url(options),
    method: 'post',
})

cancel.definition = {
    methods: ["post"],
    url: '/rilt/profil/2fa/cancel',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::cancel
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:130
 * @route '/rilt/profil/2fa/cancel'
 */
cancel.url = (options?: RouteQueryOptions) => {
    return cancel.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::cancel
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:130
 * @route '/rilt/profil/2fa/cancel'
 */
cancel.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancel.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::disable
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:137
 * @route '/rilt/profil/2fa/disable'
 */
export const disable = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: disable.url(options),
    method: 'post',
})

disable.definition = {
    methods: ["post"],
    url: '/rilt/profil/2fa/disable',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::disable
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:137
 * @route '/rilt/profil/2fa/disable'
 */
disable.url = (options?: RouteQueryOptions) => {
    return disable.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::disable
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:137
 * @route '/rilt/profil/2fa/disable'
 */
disable.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: disable.url(options),
    method: 'post',
})
const method2fa = {
    start: Object.assign(start, start),
confirm: Object.assign(confirm, confirm),
cancel: Object.assign(cancel, cancel),
disable: Object.assign(disable, disable),
}

export default method2fa
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::index
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:21
 * @route '/rilt/profil'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/profil',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::index
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:21
 * @route '/rilt/profil'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::index
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:21
 * @route '/rilt/profil'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::index
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:21
 * @route '/rilt/profil'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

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

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::startTwoFactor
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:86
 * @route '/rilt/profil/2fa/start'
 */
export const startTwoFactor = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: startTwoFactor.url(options),
    method: 'post',
})

startTwoFactor.definition = {
    methods: ["post"],
    url: '/rilt/profil/2fa/start',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::startTwoFactor
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:86
 * @route '/rilt/profil/2fa/start'
 */
startTwoFactor.url = (options?: RouteQueryOptions) => {
    return startTwoFactor.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::startTwoFactor
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:86
 * @route '/rilt/profil/2fa/start'
 */
startTwoFactor.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: startTwoFactor.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::confirmTwoFactor
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:93
 * @route '/rilt/profil/2fa/confirm'
 */
export const confirmTwoFactor = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: confirmTwoFactor.url(options),
    method: 'post',
})

confirmTwoFactor.definition = {
    methods: ["post"],
    url: '/rilt/profil/2fa/confirm',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::confirmTwoFactor
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:93
 * @route '/rilt/profil/2fa/confirm'
 */
confirmTwoFactor.url = (options?: RouteQueryOptions) => {
    return confirmTwoFactor.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::confirmTwoFactor
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:93
 * @route '/rilt/profil/2fa/confirm'
 */
confirmTwoFactor.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: confirmTwoFactor.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::cancelTwoFactor
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:130
 * @route '/rilt/profil/2fa/cancel'
 */
export const cancelTwoFactor = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelTwoFactor.url(options),
    method: 'post',
})

cancelTwoFactor.definition = {
    methods: ["post"],
    url: '/rilt/profil/2fa/cancel',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::cancelTwoFactor
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:130
 * @route '/rilt/profil/2fa/cancel'
 */
cancelTwoFactor.url = (options?: RouteQueryOptions) => {
    return cancelTwoFactor.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::cancelTwoFactor
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:130
 * @route '/rilt/profil/2fa/cancel'
 */
cancelTwoFactor.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cancelTwoFactor.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::disableTwoFactor
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:137
 * @route '/rilt/profil/2fa/disable'
 */
export const disableTwoFactor = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: disableTwoFactor.url(options),
    method: 'post',
})

disableTwoFactor.definition = {
    methods: ["post"],
    url: '/rilt/profil/2fa/disable',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::disableTwoFactor
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:137
 * @route '/rilt/profil/2fa/disable'
 */
disableTwoFactor.url = (options?: RouteQueryOptions) => {
    return disableTwoFactor.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\ProfilController::disableTwoFactor
 * @see app/Http/Controllers/Rilt/Admin/ProfilController.php:137
 * @route '/rilt/profil/2fa/disable'
 */
disableTwoFactor.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: disableTwoFactor.url(options),
    method: 'post',
})
const ProfilController = { index, update, startTwoFactor, confirmTwoFactor, cancelTwoFactor, disableTwoFactor }

export default ProfilController
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Auth\ConfirmPasswordController::showConfirmForm
 * @see app/Http/Controllers/Auth/ConfirmPasswordController.php:17
 * @route '/password/confirm'
 */
export const showConfirmForm = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showConfirmForm.url(options),
    method: 'get',
})

showConfirmForm.definition = {
    methods: ["get","head"],
    url: '/password/confirm',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Auth\ConfirmPasswordController::showConfirmForm
 * @see app/Http/Controllers/Auth/ConfirmPasswordController.php:17
 * @route '/password/confirm'
 */
showConfirmForm.url = (options?: RouteQueryOptions) => {
    return showConfirmForm.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Auth\ConfirmPasswordController::showConfirmForm
 * @see app/Http/Controllers/Auth/ConfirmPasswordController.php:17
 * @route '/password/confirm'
 */
showConfirmForm.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showConfirmForm.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Auth\ConfirmPasswordController::showConfirmForm
 * @see app/Http/Controllers/Auth/ConfirmPasswordController.php:17
 * @route '/password/confirm'
 */
showConfirmForm.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showConfirmForm.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Auth\ConfirmPasswordController::confirm
 * @see app/Http/Controllers/Auth/ConfirmPasswordController.php:28
 * @route '/password/confirm'
 */
export const confirm = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: confirm.url(options),
    method: 'post',
})

confirm.definition = {
    methods: ["post"],
    url: '/password/confirm',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Auth\ConfirmPasswordController::confirm
 * @see app/Http/Controllers/Auth/ConfirmPasswordController.php:28
 * @route '/password/confirm'
 */
confirm.url = (options?: RouteQueryOptions) => {
    return confirm.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Auth\ConfirmPasswordController::confirm
 * @see app/Http/Controllers/Auth/ConfirmPasswordController.php:28
 * @route '/password/confirm'
 */
confirm.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: confirm.url(options),
    method: 'post',
})
const ConfirmPasswordController = { showConfirmForm, confirm }

export default ConfirmPasswordController
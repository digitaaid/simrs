import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Auth\TwoFactorChallengeController::show
 * @see app/Http/Controllers/Auth/TwoFactorChallengeController.php:16
 * @route '/two-factor-challenge'
 */
export const show = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/two-factor-challenge',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Auth\TwoFactorChallengeController::show
 * @see app/Http/Controllers/Auth/TwoFactorChallengeController.php:16
 * @route '/two-factor-challenge'
 */
show.url = (options?: RouteQueryOptions) => {
    return show.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Auth\TwoFactorChallengeController::show
 * @see app/Http/Controllers/Auth/TwoFactorChallengeController.php:16
 * @route '/two-factor-challenge'
 */
show.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Auth\TwoFactorChallengeController::show
 * @see app/Http/Controllers/Auth/TwoFactorChallengeController.php:16
 * @route '/two-factor-challenge'
 */
show.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Auth\TwoFactorChallengeController::verify
 * @see app/Http/Controllers/Auth/TwoFactorChallengeController.php:26
 * @route '/two-factor-challenge'
 */
export const verify = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verify.url(options),
    method: 'post',
})

verify.definition = {
    methods: ["post"],
    url: '/two-factor-challenge',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Auth\TwoFactorChallengeController::verify
 * @see app/Http/Controllers/Auth/TwoFactorChallengeController.php:26
 * @route '/two-factor-challenge'
 */
verify.url = (options?: RouteQueryOptions) => {
    return verify.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Auth\TwoFactorChallengeController::verify
 * @see app/Http/Controllers/Auth/TwoFactorChallengeController.php:26
 * @route '/two-factor-challenge'
 */
verify.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verify.url(options),
    method: 'post',
})
const TwoFactorChallengeController = { show, verify }

export default TwoFactorChallengeController
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Auth\TwoFactorChallengeController::challenge
 * @see app/Http/Controllers/Auth/TwoFactorChallengeController.php:16
 * @route '/two-factor-challenge'
 */
export const challenge = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: challenge.url(options),
    method: 'get',
})

challenge.definition = {
    methods: ["get","head"],
    url: '/two-factor-challenge',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Auth\TwoFactorChallengeController::challenge
 * @see app/Http/Controllers/Auth/TwoFactorChallengeController.php:16
 * @route '/two-factor-challenge'
 */
challenge.url = (options?: RouteQueryOptions) => {
    return challenge.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Auth\TwoFactorChallengeController::challenge
 * @see app/Http/Controllers/Auth/TwoFactorChallengeController.php:16
 * @route '/two-factor-challenge'
 */
challenge.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: challenge.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Auth\TwoFactorChallengeController::challenge
 * @see app/Http/Controllers/Auth/TwoFactorChallengeController.php:16
 * @route '/two-factor-challenge'
 */
challenge.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: challenge.url(options),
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
const twoFactor = {
    challenge: Object.assign(challenge, challenge),
verify: Object.assign(verify, verify),
}

export default twoFactor
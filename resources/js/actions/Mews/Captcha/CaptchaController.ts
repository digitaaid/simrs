import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults, validateParameters } from './../../../wayfinder'
/**
* @see \Mews\Captcha\CaptchaController::getCaptchaApi
 * @see vendor/mews/captcha/src/CaptchaController.php:39
 * @route '/captcha/api/{config?}'
 */
export const getCaptchaApi = (args?: { config?: string | number } | [config: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getCaptchaApi.url(args, options),
    method: 'get',
})

getCaptchaApi.definition = {
    methods: ["get","head"],
    url: '/captcha/api/{config?}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Mews\Captcha\CaptchaController::getCaptchaApi
 * @see vendor/mews/captcha/src/CaptchaController.php:39
 * @route '/captcha/api/{config?}'
 */
getCaptchaApi.url = (args?: { config?: string | number } | [config: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { config: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    config: args[0],
                }
    }

    args = applyUrlDefaults(args)

    validateParameters(args, [
            "config",
        ])

    const parsedArgs = {
                        config: args?.config,
                }

    return getCaptchaApi.definition.url
            .replace('{config?}', parsedArgs.config?.toString() ?? '')
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Mews\Captcha\CaptchaController::getCaptchaApi
 * @see vendor/mews/captcha/src/CaptchaController.php:39
 * @route '/captcha/api/{config?}'
 */
getCaptchaApi.get = (args?: { config?: string | number } | [config: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getCaptchaApi.url(args, options),
    method: 'get',
})
/**
* @see \Mews\Captcha\CaptchaController::getCaptchaApi
 * @see vendor/mews/captcha/src/CaptchaController.php:39
 * @route '/captcha/api/{config?}'
 */
getCaptchaApi.head = (args?: { config?: string | number } | [config: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getCaptchaApi.url(args, options),
    method: 'head',
})

/**
* @see \Mews\Captcha\CaptchaController::getCaptcha
 * @see vendor/mews/captcha/src/CaptchaController.php:22
 * @route '/captcha/{config?}'
 */
export const getCaptcha = (args?: { config?: string | number } | [config: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getCaptcha.url(args, options),
    method: 'get',
})

getCaptcha.definition = {
    methods: ["get","head"],
    url: '/captcha/{config?}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Mews\Captcha\CaptchaController::getCaptcha
 * @see vendor/mews/captcha/src/CaptchaController.php:22
 * @route '/captcha/{config?}'
 */
getCaptcha.url = (args?: { config?: string | number } | [config: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { config: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    config: args[0],
                }
    }

    args = applyUrlDefaults(args)

    validateParameters(args, [
            "config",
        ])

    const parsedArgs = {
                        config: args?.config,
                }

    return getCaptcha.definition.url
            .replace('{config?}', parsedArgs.config?.toString() ?? '')
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \Mews\Captcha\CaptchaController::getCaptcha
 * @see vendor/mews/captcha/src/CaptchaController.php:22
 * @route '/captcha/{config?}'
 */
getCaptcha.get = (args?: { config?: string | number } | [config: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getCaptcha.url(args, options),
    method: 'get',
})
/**
* @see \Mews\Captcha\CaptchaController::getCaptcha
 * @see vendor/mews/captcha/src/CaptchaController.php:22
 * @route '/captcha/{config?}'
 */
getCaptcha.head = (args?: { config?: string | number } | [config: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getCaptcha.url(args, options),
    method: 'head',
})
const CaptchaController = { getCaptchaApi, getCaptcha }

export default CaptchaController
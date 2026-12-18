import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\UiModeController::switchMethod
 * @see app/Http/Controllers/UiModeController.php:15
 * @route '/ui-mode/switch'
 */
export const switchMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: switchMethod.url(options),
    method: 'post',
})

switchMethod.definition = {
    methods: ["post"],
    url: '/ui-mode/switch',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\UiModeController::switchMethod
 * @see app/Http/Controllers/UiModeController.php:15
 * @route '/ui-mode/switch'
 */
switchMethod.url = (options?: RouteQueryOptions) => {
    return switchMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\UiModeController::switchMethod
 * @see app/Http/Controllers/UiModeController.php:15
 * @route '/ui-mode/switch'
 */
switchMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: switchMethod.url(options),
    method: 'post',
})
const UiModeController = { switchMethod, switch: switchMethod }

export default UiModeController
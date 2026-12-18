import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \JeroenNoten\LaravelAdminLte\Http\Controllers\DarkModeController::toggle
 * @see vendor/jeroennoten/laravel-adminlte/src/Http/Controllers/DarkModeController.php:21
 * @route '/adminlte/darkmode/toggle'
 */
export const toggle = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggle.url(options),
    method: 'post',
})

toggle.definition = {
    methods: ["post"],
    url: '/adminlte/darkmode/toggle',
} satisfies RouteDefinition<["post"]>

/**
* @see \JeroenNoten\LaravelAdminLte\Http\Controllers\DarkModeController::toggle
 * @see vendor/jeroennoten/laravel-adminlte/src/Http/Controllers/DarkModeController.php:21
 * @route '/adminlte/darkmode/toggle'
 */
toggle.url = (options?: RouteQueryOptions) => {
    return toggle.definition.url + queryParams(options)
}

/**
* @see \JeroenNoten\LaravelAdminLte\Http\Controllers\DarkModeController::toggle
 * @see vendor/jeroennoten/laravel-adminlte/src/Http/Controllers/DarkModeController.php:21
 * @route '/adminlte/darkmode/toggle'
 */
toggle.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggle.url(options),
    method: 'post',
})
const darkmode = {
    toggle: Object.assign(toggle, toggle),
}

export default darkmode
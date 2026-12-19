import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\HomeController::landingpage
 * @see app/Http/Controllers/HomeController.php:13
 * @route '/'
 */
export const landingpage = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: landingpage.url(options),
    method: 'get',
})

landingpage.definition = {
    methods: ["get","head"],
    url: '/',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\HomeController::landingpage
 * @see app/Http/Controllers/HomeController.php:13
 * @route '/'
 */
landingpage.url = (options?: RouteQueryOptions) => {
    return landingpage.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\HomeController::landingpage
 * @see app/Http/Controllers/HomeController.php:13
 * @route '/'
 */
landingpage.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: landingpage.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\HomeController::landingpage
 * @see app/Http/Controllers/HomeController.php:13
 * @route '/'
 */
landingpage.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: landingpage.url(options),
    method: 'head',
})
const HomeController = { landingpage }

export default HomeController
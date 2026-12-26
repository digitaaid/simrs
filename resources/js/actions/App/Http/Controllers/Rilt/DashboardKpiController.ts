import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\DashboardKpiController::index
 * @see app/Http/Controllers/Rilt/DashboardKpiController.php:16
 * @route '/rilt/dashboard-kpi'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/dashboard-kpi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\DashboardKpiController::index
 * @see app/Http/Controllers/Rilt/DashboardKpiController.php:16
 * @route '/rilt/dashboard-kpi'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\DashboardKpiController::index
 * @see app/Http/Controllers/Rilt/DashboardKpiController.php:16
 * @route '/rilt/dashboard-kpi'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\DashboardKpiController::index
 * @see app/Http/Controllers/Rilt/DashboardKpiController.php:16
 * @route '/rilt/dashboard-kpi'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const DashboardKpiController = { index }

export default DashboardKpiController
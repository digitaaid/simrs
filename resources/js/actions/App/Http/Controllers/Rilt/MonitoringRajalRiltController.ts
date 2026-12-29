import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\MonitoringRajalRiltController::index
 * @see app/Http/Controllers/Rilt/MonitoringRajalRiltController.php:17
 * @route '/rilt/monitoring-rajal'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/monitoring-rajal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\MonitoringRajalRiltController::index
 * @see app/Http/Controllers/Rilt/MonitoringRajalRiltController.php:17
 * @route '/rilt/monitoring-rajal'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\MonitoringRajalRiltController::index
 * @see app/Http/Controllers/Rilt/MonitoringRajalRiltController.php:17
 * @route '/rilt/monitoring-rajal'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\MonitoringRajalRiltController::index
 * @see app/Http/Controllers/Rilt/MonitoringRajalRiltController.php:17
 * @route '/rilt/monitoring-rajal'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const MonitoringRajalRiltController = { index }

export default MonitoringRajalRiltController
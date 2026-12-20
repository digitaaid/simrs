import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Admin\HealthCheckController::index
 * @see app/Http/Controllers/Rilt/Admin/HealthCheckController.php:22
 * @route '/rilt/health-check'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/health-check',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\HealthCheckController::index
 * @see app/Http/Controllers/Rilt/Admin/HealthCheckController.php:22
 * @route '/rilt/health-check'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\HealthCheckController::index
 * @see app/Http/Controllers/Rilt/Admin/HealthCheckController.php:22
 * @route '/rilt/health-check'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\HealthCheckController::index
 * @see app/Http/Controllers/Rilt/Admin/HealthCheckController.php:22
 * @route '/rilt/health-check'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\HealthCheckController::run
 * @see app/Http/Controllers/Rilt/Admin/HealthCheckController.php:88
 * @route '/rilt/health-check/run'
 */
export const run = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: run.url(options),
    method: 'post',
})

run.definition = {
    methods: ["post"],
    url: '/rilt/health-check/run',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\HealthCheckController::run
 * @see app/Http/Controllers/Rilt/Admin/HealthCheckController.php:88
 * @route '/rilt/health-check/run'
 */
run.url = (options?: RouteQueryOptions) => {
    return run.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\HealthCheckController::run
 * @see app/Http/Controllers/Rilt/Admin/HealthCheckController.php:88
 * @route '/rilt/health-check/run'
 */
run.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: run.url(options),
    method: 'post',
})
const healthCheck = {
    index: Object.assign(index, index),
run: Object.assign(run, run),
}

export default healthCheck
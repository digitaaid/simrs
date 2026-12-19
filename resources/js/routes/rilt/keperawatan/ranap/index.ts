import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::index
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:31
 * @route '/rilt/ranap/keperawatan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/ranap/keperawatan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::index
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:31
 * @route '/rilt/ranap/keperawatan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::index
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:31
 * @route '/rilt/ranap/keperawatan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::index
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:31
 * @route '/rilt/ranap/keperawatan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const ranap = {
    index: Object.assign(index, index),
}

export default ranap
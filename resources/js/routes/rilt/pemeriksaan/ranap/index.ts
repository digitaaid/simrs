import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::index
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:36
 * @route '/rilt/ranap/pemeriksaan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/ranap/pemeriksaan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::index
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:36
 * @route '/rilt/ranap/pemeriksaan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::index
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:36
 * @route '/rilt/ranap/pemeriksaan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::index
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:36
 * @route '/rilt/ranap/pemeriksaan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const ranap = {
    index: Object.assign(index, index),
}

export default ranap
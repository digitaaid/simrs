import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::index
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:18
 * @route '/rilt/rajal/pemeriksaan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pemeriksaan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::index
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:18
 * @route '/rilt/rajal/pemeriksaan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::index
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:18
 * @route '/rilt/rajal/pemeriksaan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::index
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:18
 * @route '/rilt/rajal/pemeriksaan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const rajal = {
    index: Object.assign(index, index),
}

export default rajal
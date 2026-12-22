import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Admin\SbomController::index
 * @see app/Http/Controllers/Rilt/Admin/SbomController.php:15
 * @route '/sbom'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/sbom',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\SbomController::index
 * @see app/Http/Controllers/Rilt/Admin/SbomController.php:15
 * @route '/sbom'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\SbomController::index
 * @see app/Http/Controllers/Rilt/Admin/SbomController.php:15
 * @route '/sbom'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\SbomController::index
 * @see app/Http/Controllers/Rilt/Admin/SbomController.php:15
 * @route '/sbom'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const sbom = {
    index: Object.assign(index, index),
}

export default sbom
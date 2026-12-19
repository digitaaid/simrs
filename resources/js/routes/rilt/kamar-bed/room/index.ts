import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::store
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:77
 * @route '/rilt/kamar-bed/kamar'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/rilt/kamar-bed/kamar',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::store
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:77
 * @route '/rilt/kamar-bed/kamar'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::store
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:77
 * @route '/rilt/kamar-bed/kamar'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})
const room = {
    store: Object.assign(store, store),
}

export default room
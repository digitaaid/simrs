import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::index
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:41
 * @route '/rilt/ranap/pemakaian-bmhp'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/ranap/pemakaian-bmhp',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::index
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:41
 * @route '/rilt/ranap/pemakaian-bmhp'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::index
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:41
 * @route '/rilt/ranap/pemakaian-bmhp'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::index
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:41
 * @route '/rilt/ranap/pemakaian-bmhp'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::store
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:48
 * @route '/rilt/ranap/pemakaian-bmhp'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/rilt/ranap/pemakaian-bmhp',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::store
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:48
 * @route '/rilt/ranap/pemakaian-bmhp'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::store
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:48
 * @route '/rilt/ranap/pemakaian-bmhp'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::destroy
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:56
 * @route '/rilt/ranap/pemakaian-bmhp/{id}'
 */
export const destroy = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/ranap/pemakaian-bmhp/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::destroy
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:56
 * @route '/rilt/ranap/pemakaian-bmhp/{id}'
 */
destroy.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return destroy.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::destroy
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:56
 * @route '/rilt/ranap/pemakaian-bmhp/{id}'
 */
destroy.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const ranap = {
    index: Object.assign(index, index),
store: Object.assign(store, store),
destroy: Object.assign(destroy, destroy),
}

export default ranap
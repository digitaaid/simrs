import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::store
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:86
 * @route '/rilt/kamar-bed/bed'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/rilt/kamar-bed/bed',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::store
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:86
 * @route '/rilt/kamar-bed/bed'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::store
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:86
 * @route '/rilt/kamar-bed/bed'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::destroy
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:95
 * @route '/rilt/kamar-bed/bed/{bed}'
 */
export const destroy = (args: { bed: number | { id: number } } | [bed: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/kamar-bed/bed/{bed}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::destroy
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:95
 * @route '/rilt/kamar-bed/bed/{bed}'
 */
destroy.url = (args: { bed: number | { id: number } } | [bed: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { bed: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { bed: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    bed: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        bed: typeof args.bed === 'object'
                ? args.bed.id
                : args.bed,
                }

    return destroy.definition.url
            .replace('{bed}', parsedArgs.bed.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::destroy
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:95
 * @route '/rilt/kamar-bed/bed/{bed}'
 */
destroy.delete = (args: { bed: number | { id: number } } | [bed: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const bed = {
    store: Object.assign(store, store),
destroy: Object.assign(destroy, destroy),
}

export default bed
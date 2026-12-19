import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::index
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:31
 * @route '/rilt/unit'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/unit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::index
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:31
 * @route '/rilt/unit'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::index
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:31
 * @route '/rilt/unit'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::index
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:31
 * @route '/rilt/unit'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::store
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:38
 * @route '/rilt/unit'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/rilt/unit',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::store
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:38
 * @route '/rilt/unit'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::store
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:38
 * @route '/rilt/unit'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::destroy
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:51
 * @route '/rilt/unit/{unit}'
 */
export const destroy = (args: { unit: number | { id: number } } | [unit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/unit/{unit}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::destroy
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:51
 * @route '/rilt/unit/{unit}'
 */
destroy.url = (args: { unit: number | { id: number } } | [unit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { unit: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { unit: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    unit: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        unit: typeof args.unit === 'object'
                ? args.unit.id
                : args.unit,
                }

    return destroy.definition.url
            .replace('{unit}', parsedArgs.unit.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RajalMasterController::destroy
 * @see app/Http/Controllers/Rilt/RajalMasterController.php:51
 * @route '/rilt/unit/{unit}'
 */
destroy.delete = (args: { unit: number | { id: number } } | [unit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const unit = {
    index: Object.assign(index, index),
store: Object.assign(store, store),
destroy: Object.assign(destroy, destroy),
}

export default unit
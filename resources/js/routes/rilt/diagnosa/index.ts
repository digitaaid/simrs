import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::index
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:192
 * @route '/rilt/diagnosa'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/diagnosa',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::index
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:192
 * @route '/rilt/diagnosa'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::index
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:192
 * @route '/rilt/diagnosa'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::index
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:192
 * @route '/rilt/diagnosa'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::save
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:211
 * @route '/rilt/diagnosa'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/diagnosa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::save
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:211
 * @route '/rilt/diagnosa'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::save
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:211
 * @route '/rilt/diagnosa'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::destroy
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:225
 * @route '/rilt/diagnosa/{diagnosa}'
 */
export const destroy = (args: { diagnosa: number | { id: number } } | [diagnosa: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/diagnosa/{diagnosa}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::destroy
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:225
 * @route '/rilt/diagnosa/{diagnosa}'
 */
destroy.url = (args: { diagnosa: number | { id: number } } | [diagnosa: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { diagnosa: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { diagnosa: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    diagnosa: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        diagnosa: typeof args.diagnosa === 'object'
                ? args.diagnosa.id
                : args.diagnosa,
                }

    return destroy.definition.url
            .replace('{diagnosa}', parsedArgs.diagnosa.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PortalRiltController::destroy
 * @see app/Http/Controllers/Rilt/PortalRiltController.php:225
 * @route '/rilt/diagnosa/{diagnosa}'
 */
destroy.delete = (args: { diagnosa: number | { id: number } } | [diagnosa: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const diagnosa = {
    index: Object.assign(index, index),
save: Object.assign(save, save),
destroy: Object.assign(destroy, destroy),
}

export default diagnosa
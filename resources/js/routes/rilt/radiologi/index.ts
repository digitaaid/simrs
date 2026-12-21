import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:68
 * @route '/rilt/radiologi'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/radiologi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:68
 * @route '/rilt/radiologi'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:68
 * @route '/rilt/radiologi'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:68
 * @route '/rilt/radiologi'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:136
 * @route '/rilt/radiologi'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/rilt/radiologi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:136
 * @route '/rilt/radiologi'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:136
 * @route '/rilt/radiologi'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:182
 * @route '/rilt/radiologi/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/rilt/radiologi/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:182
 * @route '/rilt/radiologi/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:182
 * @route '/rilt/radiologi/export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:182
 * @route '/rilt/radiologi/export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:198
 * @route '/rilt/radiologi/import'
 */
export const importMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

importMethod.definition = {
    methods: ["post"],
    url: '/rilt/radiologi/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:198
 * @route '/rilt/radiologi/import'
 */
importMethod.url = (options?: RouteQueryOptions) => {
    return importMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:198
 * @route '/rilt/radiologi/import'
 */
importMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:141
 * @route '/rilt/radiologi/{id}'
 */
export const update = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/rilt/radiologi/{id}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:141
 * @route '/rilt/radiologi/{id}'
 */
update.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return update.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:141
 * @route '/rilt/radiologi/{id}'
 */
update.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:146
 * @route '/rilt/radiologi/{id}'
 */
export const destroy = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/radiologi/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:146
 * @route '/rilt/radiologi/{id}'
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
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:146
 * @route '/rilt/radiologi/{id}'
 */
destroy.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const radiologi = {
    index: Object.assign(index, index),
store: Object.assign(store, store),
export: Object.assign(exportMethod, exportMethod),
import: Object.assign(importMethod, importMethod),
update: Object.assign(update, update),
destroy: Object.assign(destroy, destroy),
}

export default radiologi
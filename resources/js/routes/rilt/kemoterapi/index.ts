import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
import api from './api'
/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:28
 * @route '/rilt/kemoterapi'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/kemoterapi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:28
 * @route '/rilt/kemoterapi'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:28
 * @route '/rilt/kemoterapi'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:28
 * @route '/rilt/kemoterapi'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:127
 * @route '/rilt/kemoterapi'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/rilt/kemoterapi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:127
 * @route '/rilt/kemoterapi'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:127
 * @route '/rilt/kemoterapi'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:132
 * @route '/rilt/kemoterapi/{id}'
 */
export const update = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/rilt/kemoterapi/{id}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:132
 * @route '/rilt/kemoterapi/{id}'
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
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:132
 * @route '/rilt/kemoterapi/{id}'
 */
update.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::status
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:137
 * @route '/rilt/kemoterapi/{id}/status'
 */
export const status = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: status.url(args, options),
    method: 'patch',
})

status.definition = {
    methods: ["patch"],
    url: '/rilt/kemoterapi/{id}/status',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::status
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:137
 * @route '/rilt/kemoterapi/{id}/status'
 */
status.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return status.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::status
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:137
 * @route '/rilt/kemoterapi/{id}/status'
 */
status.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: status.url(args, options),
    method: 'patch',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::serahkanObat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:157
 * @route '/rilt/kemoterapi/{id}/serahkan-obat'
 */
export const serahkanObat = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: serahkanObat.url(args, options),
    method: 'post',
})

serahkanObat.definition = {
    methods: ["post"],
    url: '/rilt/kemoterapi/{id}/serahkan-obat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::serahkanObat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:157
 * @route '/rilt/kemoterapi/{id}/serahkan-obat'
 */
serahkanObat.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return serahkanObat.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::serahkanObat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:157
 * @route '/rilt/kemoterapi/{id}/serahkan-obat'
 */
serahkanObat.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: serahkanObat.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::syncSatusehat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:199
 * @route '/rilt/kemoterapi/{id}/sync-satusehat'
 */
export const syncSatusehat = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncSatusehat.url(args, options),
    method: 'post',
})

syncSatusehat.definition = {
    methods: ["post"],
    url: '/rilt/kemoterapi/{id}/sync-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::syncSatusehat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:199
 * @route '/rilt/kemoterapi/{id}/sync-satusehat'
 */
syncSatusehat.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return syncSatusehat.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::syncSatusehat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:199
 * @route '/rilt/kemoterapi/{id}/sync-satusehat'
 */
syncSatusehat.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncSatusehat.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:211
 * @route '/rilt/kemoterapi/{id}'
 */
export const destroy = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/kemoterapi/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:211
 * @route '/rilt/kemoterapi/{id}'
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
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:211
 * @route '/rilt/kemoterapi/{id}'
 */
destroy.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const kemoterapi = {
    index: Object.assign(index, index),
store: Object.assign(store, store),
update: Object.assign(update, update),
status: Object.assign(status, status),
serahkanObat: Object.assign(serahkanObat, serahkanObat),
syncSatusehat: Object.assign(syncSatusehat, syncSatusehat),
destroy: Object.assign(destroy, destroy),
api: Object.assign(api, api),
}

export default kemoterapi
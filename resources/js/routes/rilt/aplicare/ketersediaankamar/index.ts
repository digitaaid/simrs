import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::save
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:81
 * @route '/rilt/bpjs/aplicare/ketersediaankamar/save'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/bpjs/aplicare/ketersediaankamar/save',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::save
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:81
 * @route '/rilt/bpjs/aplicare/ketersediaankamar/save'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::save
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:81
 * @route '/rilt/bpjs/aplicare/ketersediaankamar/save'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::destroy
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:126
 * @route '/rilt/bpjs/aplicare/ketersediaankamar'
 */
export const destroy = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/bpjs/aplicare/ketersediaankamar',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::destroy
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:126
 * @route '/rilt/bpjs/aplicare/ketersediaankamar'
 */
destroy.url = (options?: RouteQueryOptions) => {
    return destroy.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::destroy
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:126
 * @route '/rilt/bpjs/aplicare/ketersediaankamar'
 */
destroy.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::sync
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:148
 * @route '/rilt/bpjs/aplicare/ketersediaankamar/sync-bed'
 */
export const sync = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sync.url(options),
    method: 'post',
})

sync.definition = {
    methods: ["post"],
    url: '/rilt/bpjs/aplicare/ketersediaankamar/sync-bed',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::sync
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:148
 * @route '/rilt/bpjs/aplicare/ketersediaankamar/sync-bed'
 */
sync.url = (options?: RouteQueryOptions) => {
    return sync.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::sync
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:148
 * @route '/rilt/bpjs/aplicare/ketersediaankamar/sync-bed'
 */
sync.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sync.url(options),
    method: 'post',
})
const ketersediaankamar = {
    save: Object.assign(save, save),
destroy: Object.assign(destroy, destroy),
sync: Object.assign(sync, sync),
}

export default ketersediaankamar
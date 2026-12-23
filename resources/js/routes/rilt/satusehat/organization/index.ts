import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::lookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:666
 * @route '/rilt/satusehat/organization/lookup'
 */
export const lookup = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookup.url(options),
    method: 'post',
})

lookup.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/organization/lookup',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::lookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:666
 * @route '/rilt/satusehat/organization/lookup'
 */
lookup.url = (options?: RouteQueryOptions) => {
    return lookup.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::lookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:666
 * @route '/rilt/satusehat/organization/lookup'
 */
lookup.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookup.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::sync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:702
 * @route '/rilt/satusehat/organization/sync'
 */
export const sync = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sync.url(options),
    method: 'post',
})

sync.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/organization/sync',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::sync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:702
 * @route '/rilt/satusehat/organization/sync'
 */
sync.url = (options?: RouteQueryOptions) => {
    return sync.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::sync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:702
 * @route '/rilt/satusehat/organization/sync'
 */
sync.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sync.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::editPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:758
 * @route '/rilt/satusehat/organization/edit-payload'
 */
export const editPayload = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editPayload.url(options),
    method: 'get',
})

editPayload.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/organization/edit-payload',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::editPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:758
 * @route '/rilt/satusehat/organization/edit-payload'
 */
editPayload.url = (options?: RouteQueryOptions) => {
    return editPayload.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::editPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:758
 * @route '/rilt/satusehat/organization/edit-payload'
 */
editPayload.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editPayload.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::editPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:758
 * @route '/rilt/satusehat/organization/edit-payload'
 */
editPayload.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: editPayload.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::update
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:846
 * @route '/rilt/satusehat/organization/update'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/organization/update',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::update
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:846
 * @route '/rilt/satusehat/organization/update'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::update
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:846
 * @route '/rilt/satusehat/organization/update'
 */
update.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})
const organization = {
    lookup: Object.assign(lookup, lookup),
sync: Object.assign(sync, sync),
editPayload: Object.assign(editPayload, editPayload),
update: Object.assign(update, update),
}

export default organization
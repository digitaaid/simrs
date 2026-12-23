import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::lookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:145
 * @route '/rilt/satusehat/patient/lookup'
 */
export const lookup = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookup.url(options),
    method: 'post',
})

lookup.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/patient/lookup',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::lookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:145
 * @route '/rilt/satusehat/patient/lookup'
 */
lookup.url = (options?: RouteQueryOptions) => {
    return lookup.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::lookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:145
 * @route '/rilt/satusehat/patient/lookup'
 */
lookup.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookup.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::sync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:173
 * @route '/rilt/satusehat/patient/sync'
 */
export const sync = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sync.url(options),
    method: 'post',
})

sync.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/patient/sync',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::sync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:173
 * @route '/rilt/satusehat/patient/sync'
 */
sync.url = (options?: RouteQueryOptions) => {
    return sync.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::sync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:173
 * @route '/rilt/satusehat/patient/sync'
 */
sync.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sync.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::createPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:248
 * @route '/rilt/satusehat/patient/create-payload'
 */
export const createPayload = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: createPayload.url(options),
    method: 'get',
})

createPayload.definition = {
    methods: ["get","head"],
    url: '/rilt/satusehat/patient/create-payload',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::createPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:248
 * @route '/rilt/satusehat/patient/create-payload'
 */
createPayload.url = (options?: RouteQueryOptions) => {
    return createPayload.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::createPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:248
 * @route '/rilt/satusehat/patient/create-payload'
 */
createPayload.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: createPayload.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::createPayload
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:248
 * @route '/rilt/satusehat/patient/create-payload'
 */
createPayload.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: createPayload.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::create
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:314
 * @route '/rilt/satusehat/patient/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: create.url(options),
    method: 'post',
})

create.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/patient/create',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::create
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:314
 * @route '/rilt/satusehat/patient/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::create
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:314
 * @route '/rilt/satusehat/patient/create'
 */
create.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: create.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::logNikAccess
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:380
 * @route '/rilt/satusehat/patient/log-nik-access'
 */
export const logNikAccess = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logNikAccess.url(options),
    method: 'post',
})

logNikAccess.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/patient/log-nik-access',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::logNikAccess
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:380
 * @route '/rilt/satusehat/patient/log-nik-access'
 */
logNikAccess.url = (options?: RouteQueryOptions) => {
    return logNikAccess.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::logNikAccess
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:380
 * @route '/rilt/satusehat/patient/log-nik-access'
 */
logNikAccess.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logNikAccess.url(options),
    method: 'post',
})
const patient = {
    lookup: Object.assign(lookup, lookup),
sync: Object.assign(sync, sync),
createPayload: Object.assign(createPayload, createPayload),
create: Object.assign(create, create),
logNikAccess: Object.assign(logNikAccess, logNikAccess),
}

export default patient
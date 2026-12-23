import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::lookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:480
 * @route '/rilt/satusehat/practitioner/lookup'
 */
export const lookup = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookup.url(options),
    method: 'post',
})

lookup.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/practitioner/lookup',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::lookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:480
 * @route '/rilt/satusehat/practitioner/lookup'
 */
lookup.url = (options?: RouteQueryOptions) => {
    return lookup.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::lookup
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:480
 * @route '/rilt/satusehat/practitioner/lookup'
 */
lookup.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookup.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::sync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:506
 * @route '/rilt/satusehat/practitioner/sync'
 */
export const sync = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sync.url(options),
    method: 'post',
})

sync.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/practitioner/sync',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::sync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:506
 * @route '/rilt/satusehat/practitioner/sync'
 */
sync.url = (options?: RouteQueryOptions) => {
    return sync.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::sync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:506
 * @route '/rilt/satusehat/practitioner/sync'
 */
sync.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sync.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::logNikAccess
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:579
 * @route '/rilt/satusehat/practitioner/log-nik-access'
 */
export const logNikAccess = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logNikAccess.url(options),
    method: 'post',
})

logNikAccess.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/practitioner/log-nik-access',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::logNikAccess
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:579
 * @route '/rilt/satusehat/practitioner/log-nik-access'
 */
logNikAccess.url = (options?: RouteQueryOptions) => {
    return logNikAccess.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::logNikAccess
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:579
 * @route '/rilt/satusehat/practitioner/log-nik-access'
 */
logNikAccess.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logNikAccess.url(options),
    method: 'post',
})
const practitioner = {
    lookup: Object.assign(lookup, lookup),
sync: Object.assign(sync, sync),
logNikAccess: Object.assign(logNikAccess, logNikAccess),
}

export default practitioner
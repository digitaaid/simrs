import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::sync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:313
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
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:313
 * @route '/rilt/satusehat/organization/sync'
 */
sync.url = (options?: RouteQueryOptions) => {
    return sync.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::sync
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:313
 * @route '/rilt/satusehat/organization/sync'
 */
sync.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sync.url(options),
    method: 'post',
})
const organization = {
    sync: Object.assign(sync, sync),
}

export default organization
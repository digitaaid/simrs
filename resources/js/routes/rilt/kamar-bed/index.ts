import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import room from './room'
import bed from './bed'
/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::index
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:70
 * @route '/rilt/kamar-bed'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/kamar-bed',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::index
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:70
 * @route '/rilt/kamar-bed'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::index
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:70
 * @route '/rilt/kamar-bed'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RanapWorkflowController::index
 * @see app/Http/Controllers/Rilt/RanapWorkflowController.php:70
 * @route '/rilt/kamar-bed'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const kamarBed = {
    index: Object.assign(index, index),
room: Object.assign(room, room),
bed: Object.assign(bed, bed),
}

export default kamarBed
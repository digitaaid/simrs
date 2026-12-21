import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::action
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:240
 * @route '/rilt/vclaim/prb/action'
 */
export const action = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action.url(options),
    method: 'post',
})

action.definition = {
    methods: ["post"],
    url: '/rilt/vclaim/prb/action',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::action
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:240
 * @route '/rilt/vclaim/prb/action'
 */
action.url = (options?: RouteQueryOptions) => {
    return action.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::action
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:240
 * @route '/rilt/vclaim/prb/action'
 */
action.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action.url(options),
    method: 'post',
})
const prb = {
    action: Object.assign(action, action),
}

export default prb
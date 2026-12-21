import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::execute
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:46
 * @route '/rilt/satusehat/master-resource/execute'
 */
export const execute = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: execute.url(options),
    method: 'post',
})

execute.definition = {
    methods: ["post"],
    url: '/rilt/satusehat/master-resource/execute',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::execute
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:46
 * @route '/rilt/satusehat/master-resource/execute'
 */
execute.url = (options?: RouteQueryOptions) => {
    return execute.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\SatusehatRiltController::execute
 * @see app/Http/Controllers/Rilt/SatusehatRiltController.php:46
 * @route '/rilt/satusehat/master-resource/execute'
 */
execute.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: execute.url(options),
    method: 'post',
})
const master = {
    execute: Object.assign(execute, execute),
}

export default master
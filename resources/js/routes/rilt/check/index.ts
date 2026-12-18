import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\RiltCheckController::submit
 * @see app/Http/Controllers/RiltCheckController.php:61
 * @route '/rilt/check'
 */
export const submit = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit.url(options),
    method: 'post',
})

submit.definition = {
    methods: ["post"],
    url: '/rilt/check',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\RiltCheckController::submit
 * @see app/Http/Controllers/RiltCheckController.php:61
 * @route '/rilt/check'
 */
submit.url = (options?: RouteQueryOptions) => {
    return submit.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\RiltCheckController::submit
 * @see app/Http/Controllers/RiltCheckController.php:61
 * @route '/rilt/check'
 */
submit.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit.url(options),
    method: 'post',
})
const check = {
    submit: Object.assign(submit, submit),
}

export default check
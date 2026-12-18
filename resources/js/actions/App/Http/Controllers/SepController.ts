import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\SepController::sep_print
 * @see app/Http/Controllers/SepController.php:11
 * @route '/bpjs/vclaim/sep_print'
 */
export const sep_print = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sep_print.url(options),
    method: 'get',
})

sep_print.definition = {
    methods: ["get","head"],
    url: '/bpjs/vclaim/sep_print',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\SepController::sep_print
 * @see app/Http/Controllers/SepController.php:11
 * @route '/bpjs/vclaim/sep_print'
 */
sep_print.url = (options?: RouteQueryOptions) => {
    return sep_print.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\SepController::sep_print
 * @see app/Http/Controllers/SepController.php:11
 * @route '/bpjs/vclaim/sep_print'
 */
sep_print.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sep_print.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\SepController::sep_print
 * @see app/Http/Controllers/SepController.php:11
 * @route '/bpjs/vclaim/sep_print'
 */
sep_print.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: sep_print.url(options),
    method: 'head',
})
const SepController = { sep_print }

export default SepController
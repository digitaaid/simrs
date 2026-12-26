import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::list
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1742
 * @route '/bpjs/vclaim/sep/update-pulang/list'
 */
export const list = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: list.url(options),
    method: 'post',
})

list.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/update-pulang/list',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::list
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1742
 * @route '/bpjs/vclaim/sep/update-pulang/list'
 */
list.url = (options?: RouteQueryOptions) => {
    return list.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::list
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1742
 * @route '/bpjs/vclaim/sep/update-pulang/list'
 */
list.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: list.url(options),
    method: 'post',
})
const updatePulang = {
    list: Object.assign(list, list),
}

export default updatePulang
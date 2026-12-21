import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::detail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:473
 * @route '/rilt/bpjs/vclaim/sep/detail'
 */
export const detail = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: detail.url(options),
    method: 'post',
})

detail.definition = {
    methods: ["post"],
    url: '/rilt/bpjs/vclaim/sep/detail',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::detail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:473
 * @route '/rilt/bpjs/vclaim/sep/detail'
 */
detail.url = (options?: RouteQueryOptions) => {
    return detail.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::detail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:473
 * @route '/rilt/bpjs/vclaim/sep/detail'
 */
detail.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: detail.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::updatePulang
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:491
 * @route '/rilt/bpjs/vclaim/sep/update-pulang'
 */
export const updatePulang = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePulang.url(options),
    method: 'post',
})

updatePulang.definition = {
    methods: ["post"],
    url: '/rilt/bpjs/vclaim/sep/update-pulang',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::updatePulang
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:491
 * @route '/rilt/bpjs/vclaim/sep/update-pulang'
 */
updatePulang.url = (options?: RouteQueryOptions) => {
    return updatePulang.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::updatePulang
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:491
 * @route '/rilt/bpjs/vclaim/sep/update-pulang'
 */
updatePulang.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePulang.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:521
 * @route '/rilt/bpjs/vclaim/sep'
 */
export const deleteMethod = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(options),
    method: 'delete',
})

deleteMethod.definition = {
    methods: ["delete"],
    url: '/rilt/bpjs/vclaim/sep',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:521
 * @route '/rilt/bpjs/vclaim/sep'
 */
deleteMethod.url = (options?: RouteQueryOptions) => {
    return deleteMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:521
 * @route '/rilt/bpjs/vclaim/sep'
 */
deleteMethod.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(options),
    method: 'delete',
})
const sep = {
    detail: Object.assign(detail, detail),
updatePulang: Object.assign(updatePulang, updatePulang),
delete: Object.assign(deleteMethod, deleteMethod),
}

export default sep
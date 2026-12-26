import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::list
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2240
 * @route '/bpjs/vclaim/sep/persetujuan/list'
 */
export const list = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: list.url(options),
    method: 'post',
})

list.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/persetujuan/list',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::list
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2240
 * @route '/bpjs/vclaim/sep/persetujuan/list'
 */
list.url = (options?: RouteQueryOptions) => {
    return list.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::list
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2240
 * @route '/bpjs/vclaim/sep/persetujuan/list'
 */
list.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: list.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pengajuan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2277
 * @route '/bpjs/vclaim/sep/persetujuan/pengajuan'
 */
export const pengajuan = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: pengajuan.url(options),
    method: 'post',
})

pengajuan.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/persetujuan/pengajuan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pengajuan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2277
 * @route '/bpjs/vclaim/sep/persetujuan/pengajuan'
 */
pengajuan.url = (options?: RouteQueryOptions) => {
    return pengajuan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::pengajuan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2277
 * @route '/bpjs/vclaim/sep/persetujuan/pengajuan'
 */
pengajuan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: pengajuan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::approval
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2313
 * @route '/bpjs/vclaim/sep/persetujuan/approval'
 */
export const approval = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approval.url(options),
    method: 'post',
})

approval.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/persetujuan/approval',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::approval
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2313
 * @route '/bpjs/vclaim/sep/persetujuan/approval'
 */
approval.url = (options?: RouteQueryOptions) => {
    return approval.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::approval
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2313
 * @route '/bpjs/vclaim/sep/persetujuan/approval'
 */
approval.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: approval.url(options),
    method: 'post',
})
const persetujuan = {
    list: Object.assign(list, list),
pengajuan: Object.assign(pengajuan, pengajuan),
approval: Object.assign(approval, approval),
}

export default persetujuan
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:797
 * @route '/bpjs/antrian/refjadwaldokter/update'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/bpjs/antrian/refjadwaldokter/update',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:797
 * @route '/bpjs/antrian/refjadwaldokter/update'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:797
 * @route '/bpjs/antrian/refjadwaldokter/update'
 */
update.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})
const refjadwaldokter = {
    update: Object.assign(update, update),
}

export default refjadwaldokter
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::list
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1195
 * @route '/bpjs/vclaim/rujukan/khusus/list'
 */
export const list = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: list.url(options),
    method: 'post',
})

list.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/rujukan/khusus/list',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::list
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1195
 * @route '/bpjs/vclaim/rujukan/khusus/list'
 */
list.url = (options?: RouteQueryOptions) => {
    return list.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::list
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1195
 * @route '/bpjs/vclaim/rujukan/khusus/list'
 */
list.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: list.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::insert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1230
 * @route '/bpjs/vclaim/rujukan/khusus/insert'
 */
export const insert = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: insert.url(options),
    method: 'post',
})

insert.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/rujukan/khusus/insert',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::insert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1230
 * @route '/bpjs/vclaim/rujukan/khusus/insert'
 */
insert.url = (options?: RouteQueryOptions) => {
    return insert.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::insert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1230
 * @route '/bpjs/vclaim/rujukan/khusus/insert'
 */
insert.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: insert.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1266
 * @route '/bpjs/vclaim/rujukan/khusus'
 */
export const deleteMethod = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(options),
    method: 'delete',
})

deleteMethod.definition = {
    methods: ["delete"],
    url: '/bpjs/vclaim/rujukan/khusus',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1266
 * @route '/bpjs/vclaim/rujukan/khusus'
 */
deleteMethod.url = (options?: RouteQueryOptions) => {
    return deleteMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1266
 * @route '/bpjs/vclaim/rujukan/khusus'
 */
deleteMethod.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(options),
    method: 'delete',
})
const khusus = {
    list: Object.assign(list, list),
insert: Object.assign(insert, insert),
delete: Object.assign(deleteMethod, deleteMethod),
}

export default khusus
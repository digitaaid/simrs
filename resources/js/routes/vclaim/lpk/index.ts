import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::insert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:63
 * @route '/lpk/insert'
 */
export const insert = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: insert.url(options),
    method: 'post',
})

insert.definition = {
    methods: ["post"],
    url: '/lpk/insert',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::insert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:63
 * @route '/lpk/insert'
 */
insert.url = (options?: RouteQueryOptions) => {
    return insert.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::insert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:63
 * @route '/lpk/insert'
 */
insert.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: insert.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:122
 * @route '/lpk/update'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/lpk/update',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:122
 * @route '/lpk/update'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:122
 * @route '/lpk/update'
 */
update.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:181
 * @route '/lpk'
 */
export const deleteMethod = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(options),
    method: 'delete',
})

deleteMethod.definition = {
    methods: ["delete"],
    url: '/lpk',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:181
 * @route '/lpk'
 */
deleteMethod.url = (options?: RouteQueryOptions) => {
    return deleteMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:181
 * @route '/lpk'
 */
deleteMethod.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(options),
    method: 'delete',
})
const lpk = {
    insert: Object.assign(insert, insert),
update: Object.assign(update, update),
delete: Object.assign(deleteMethod, deleteMethod),
}

export default lpk
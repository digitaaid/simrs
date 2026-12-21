import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanDatabaseController::index
 * @see app/Http/Controllers/Rilt/Admin/PengetesanDatabaseController.php:42
 * @route '/rilt/pengetesan-database'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/pengetesan-database',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanDatabaseController::index
 * @see app/Http/Controllers/Rilt/Admin/PengetesanDatabaseController.php:42
 * @route '/rilt/pengetesan-database'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanDatabaseController::index
 * @see app/Http/Controllers/Rilt/Admin/PengetesanDatabaseController.php:42
 * @route '/rilt/pengetesan-database'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanDatabaseController::index
 * @see app/Http/Controllers/Rilt/Admin/PengetesanDatabaseController.php:42
 * @route '/rilt/pengetesan-database'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanDatabaseController::testRollback
 * @see app/Http/Controllers/Rilt/Admin/PengetesanDatabaseController.php:59
 * @route '/rilt/pengetesan-database/test-rollback'
 */
export const testRollback = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testRollback.url(options),
    method: 'post',
})

testRollback.definition = {
    methods: ["post"],
    url: '/rilt/pengetesan-database/test-rollback',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanDatabaseController::testRollback
 * @see app/Http/Controllers/Rilt/Admin/PengetesanDatabaseController.php:59
 * @route '/rilt/pengetesan-database/test-rollback'
 */
testRollback.url = (options?: RouteQueryOptions) => {
    return testRollback.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanDatabaseController::testRollback
 * @see app/Http/Controllers/Rilt/Admin/PengetesanDatabaseController.php:59
 * @route '/rilt/pengetesan-database/test-rollback'
 */
testRollback.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testRollback.url(options),
    method: 'post',
})
const pengetesanDatabase = {
    index: Object.assign(index, index),
testRollback: Object.assign(testRollback, testRollback),
}

export default pengetesanDatabase
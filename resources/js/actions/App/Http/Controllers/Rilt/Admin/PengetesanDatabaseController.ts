import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../../wayfinder'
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
* @see \App\Http\Controllers\Rilt\Admin\PengetesanDatabaseController::testTransactionRollback
 * @see app/Http/Controllers/Rilt/Admin/PengetesanDatabaseController.php:59
 * @route '/rilt/pengetesan-database/test-rollback'
 */
export const testTransactionRollback = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testTransactionRollback.url(options),
    method: 'post',
})

testTransactionRollback.definition = {
    methods: ["post"],
    url: '/rilt/pengetesan-database/test-rollback',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanDatabaseController::testTransactionRollback
 * @see app/Http/Controllers/Rilt/Admin/PengetesanDatabaseController.php:59
 * @route '/rilt/pengetesan-database/test-rollback'
 */
testTransactionRollback.url = (options?: RouteQueryOptions) => {
    return testTransactionRollback.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\PengetesanDatabaseController::testTransactionRollback
 * @see app/Http/Controllers/Rilt/Admin/PengetesanDatabaseController.php:59
 * @route '/rilt/pengetesan-database/test-rollback'
 */
testTransactionRollback.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testTransactionRollback.url(options),
    method: 'post',
})
const PengetesanDatabaseController = { index, testTransactionRollback }

export default PengetesanDatabaseController
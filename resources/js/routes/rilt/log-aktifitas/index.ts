import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Admin\LogAktifitasController::index
 * @see app/Http/Controllers/Rilt/Admin/LogAktifitasController.php:21
 * @route '/log-aktifitas'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/log-aktifitas',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\LogAktifitasController::index
 * @see app/Http/Controllers/Rilt/Admin/LogAktifitasController.php:21
 * @route '/log-aktifitas'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\LogAktifitasController::index
 * @see app/Http/Controllers/Rilt/Admin/LogAktifitasController.php:21
 * @route '/log-aktifitas'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\LogAktifitasController::index
 * @see app/Http/Controllers/Rilt/Admin/LogAktifitasController.php:21
 * @route '/log-aktifitas'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\LogAktifitasController::exportMethod
 * @see app/Http/Controllers/Rilt/Admin/LogAktifitasController.php:57
 * @route '/log-aktifitas/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/log-aktifitas/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\LogAktifitasController::exportMethod
 * @see app/Http/Controllers/Rilt/Admin/LogAktifitasController.php:57
 * @route '/log-aktifitas/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\LogAktifitasController::exportMethod
 * @see app/Http/Controllers/Rilt/Admin/LogAktifitasController.php:57
 * @route '/log-aktifitas/export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\LogAktifitasController::exportMethod
 * @see app/Http/Controllers/Rilt/Admin/LogAktifitasController.php:57
 * @route '/log-aktifitas/export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})
const logAktifitas = {
    index: Object.assign(index, index),
export: Object.assign(exportMethod, exportMethod),
}

export default logAktifitas
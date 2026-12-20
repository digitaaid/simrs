import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Admin\LogViewerController::index
 * @see app/Http/Controllers/Rilt/Admin/LogViewerController.php:24
 * @route '/rilt/log-viewer'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/log-viewer',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\LogViewerController::index
 * @see app/Http/Controllers/Rilt/Admin/LogViewerController.php:24
 * @route '/rilt/log-viewer'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\LogViewerController::index
 * @see app/Http/Controllers/Rilt/Admin/LogViewerController.php:24
 * @route '/rilt/log-viewer'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\LogViewerController::index
 * @see app/Http/Controllers/Rilt/Admin/LogViewerController.php:24
 * @route '/rilt/log-viewer'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\LogViewerController::download
 * @see app/Http/Controllers/Rilt/Admin/LogViewerController.php:52
 * @route '/rilt/log-viewer/download'
 */
export const download = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(options),
    method: 'get',
})

download.definition = {
    methods: ["get","head"],
    url: '/rilt/log-viewer/download',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\LogViewerController::download
 * @see app/Http/Controllers/Rilt/Admin/LogViewerController.php:52
 * @route '/rilt/log-viewer/download'
 */
download.url = (options?: RouteQueryOptions) => {
    return download.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\LogViewerController::download
 * @see app/Http/Controllers/Rilt/Admin/LogViewerController.php:52
 * @route '/rilt/log-viewer/download'
 */
download.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\LogViewerController::download
 * @see app/Http/Controllers/Rilt/Admin/LogViewerController.php:52
 * @route '/rilt/log-viewer/download'
 */
download.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: download.url(options),
    method: 'head',
})
const logViewer = {
    index: Object.assign(index, index),
download: Object.assign(download, download),
}

export default logViewer
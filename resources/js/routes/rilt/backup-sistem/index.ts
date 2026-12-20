import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Admin\BackupManagerController::index
 * @see app/Http/Controllers/Rilt/Admin/BackupManagerController.php:20
 * @route '/rilt/backup-sistem'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/backup-sistem',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\BackupManagerController::index
 * @see app/Http/Controllers/Rilt/Admin/BackupManagerController.php:20
 * @route '/rilt/backup-sistem'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\BackupManagerController::index
 * @see app/Http/Controllers/Rilt/Admin/BackupManagerController.php:20
 * @route '/rilt/backup-sistem'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\BackupManagerController::index
 * @see app/Http/Controllers/Rilt/Admin/BackupManagerController.php:20
 * @route '/rilt/backup-sistem'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\BackupManagerController::run
 * @see app/Http/Controllers/Rilt/Admin/BackupManagerController.php:59
 * @route '/rilt/backup-sistem/run'
 */
export const run = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: run.url(options),
    method: 'post',
})

run.definition = {
    methods: ["post"],
    url: '/rilt/backup-sistem/run',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\BackupManagerController::run
 * @see app/Http/Controllers/Rilt/Admin/BackupManagerController.php:59
 * @route '/rilt/backup-sistem/run'
 */
run.url = (options?: RouteQueryOptions) => {
    return run.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\BackupManagerController::run
 * @see app/Http/Controllers/Rilt/Admin/BackupManagerController.php:59
 * @route '/rilt/backup-sistem/run'
 */
run.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: run.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\BackupManagerController::cleanup
 * @see app/Http/Controllers/Rilt/Admin/BackupManagerController.php:88
 * @route '/rilt/backup-sistem/cleanup'
 */
export const cleanup = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cleanup.url(options),
    method: 'post',
})

cleanup.definition = {
    methods: ["post"],
    url: '/rilt/backup-sistem/cleanup',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\BackupManagerController::cleanup
 * @see app/Http/Controllers/Rilt/Admin/BackupManagerController.php:88
 * @route '/rilt/backup-sistem/cleanup'
 */
cleanup.url = (options?: RouteQueryOptions) => {
    return cleanup.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\BackupManagerController::cleanup
 * @see app/Http/Controllers/Rilt/Admin/BackupManagerController.php:88
 * @route '/rilt/backup-sistem/cleanup'
 */
cleanup.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cleanup.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\BackupManagerController::download
 * @see app/Http/Controllers/Rilt/Admin/BackupManagerController.php:109
 * @route '/rilt/backup-sistem/download'
 */
export const download = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(options),
    method: 'get',
})

download.definition = {
    methods: ["get","head"],
    url: '/rilt/backup-sistem/download',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\BackupManagerController::download
 * @see app/Http/Controllers/Rilt/Admin/BackupManagerController.php:109
 * @route '/rilt/backup-sistem/download'
 */
download.url = (options?: RouteQueryOptions) => {
    return download.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\BackupManagerController::download
 * @see app/Http/Controllers/Rilt/Admin/BackupManagerController.php:109
 * @route '/rilt/backup-sistem/download'
 */
download.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: download.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\BackupManagerController::download
 * @see app/Http/Controllers/Rilt/Admin/BackupManagerController.php:109
 * @route '/rilt/backup-sistem/download'
 */
download.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: download.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\BackupManagerController::destroy
 * @see app/Http/Controllers/Rilt/Admin/BackupManagerController.php:127
 * @route '/rilt/backup-sistem'
 */
export const destroy = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/backup-sistem',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\BackupManagerController::destroy
 * @see app/Http/Controllers/Rilt/Admin/BackupManagerController.php:127
 * @route '/rilt/backup-sistem'
 */
destroy.url = (options?: RouteQueryOptions) => {
    return destroy.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\BackupManagerController::destroy
 * @see app/Http/Controllers/Rilt/Admin/BackupManagerController.php:127
 * @route '/rilt/backup-sistem'
 */
destroy.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(options),
    method: 'delete',
})
const backupSistem = {
    index: Object.assign(index, index),
run: Object.assign(run, run),
cleanup: Object.assign(cleanup, cleanup),
download: Object.assign(download, download),
destroy: Object.assign(destroy, destroy),
}

export default backupSistem
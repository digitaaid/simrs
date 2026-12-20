import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Admin\MonitoringPerformaController::index
 * @see app/Http/Controllers/Rilt/Admin/MonitoringPerformaController.php:19
 * @route '/rilt/monitoring-performa'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/monitoring-performa',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\MonitoringPerformaController::index
 * @see app/Http/Controllers/Rilt/Admin/MonitoringPerformaController.php:19
 * @route '/rilt/monitoring-performa'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\MonitoringPerformaController::index
 * @see app/Http/Controllers/Rilt/Admin/MonitoringPerformaController.php:19
 * @route '/rilt/monitoring-performa'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\MonitoringPerformaController::index
 * @see app/Http/Controllers/Rilt/Admin/MonitoringPerformaController.php:19
 * @route '/rilt/monitoring-performa'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\MonitoringPerformaController::show
 * @see app/Http/Controllers/Rilt/Admin/MonitoringPerformaController.php:97
 * @route '/rilt/monitoring-performa/log/{log}'
 */
export const show = (args: { log: string | number } | [log: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/rilt/monitoring-performa/log/{log}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\MonitoringPerformaController::show
 * @see app/Http/Controllers/Rilt/Admin/MonitoringPerformaController.php:97
 * @route '/rilt/monitoring-performa/log/{log}'
 */
show.url = (args: { log: string | number } | [log: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { log: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    log: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        log: args.log,
                }

    return show.definition.url
            .replace('{log}', parsedArgs.log.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\MonitoringPerformaController::show
 * @see app/Http/Controllers/Rilt/Admin/MonitoringPerformaController.php:97
 * @route '/rilt/monitoring-performa/log/{log}'
 */
show.get = (args: { log: string | number } | [log: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\MonitoringPerformaController::show
 * @see app/Http/Controllers/Rilt/Admin/MonitoringPerformaController.php:97
 * @route '/rilt/monitoring-performa/log/{log}'
 */
show.head = (args: { log: string | number } | [log: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\MonitoringPerformaController::prune
 * @see app/Http/Controllers/Rilt/Admin/MonitoringPerformaController.php:127
 * @route '/rilt/monitoring-performa/prune'
 */
export const prune = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: prune.url(options),
    method: 'post',
})

prune.definition = {
    methods: ["post"],
    url: '/rilt/monitoring-performa/prune',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\MonitoringPerformaController::prune
 * @see app/Http/Controllers/Rilt/Admin/MonitoringPerformaController.php:127
 * @route '/rilt/monitoring-performa/prune'
 */
prune.url = (options?: RouteQueryOptions) => {
    return prune.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\MonitoringPerformaController::prune
 * @see app/Http/Controllers/Rilt/Admin/MonitoringPerformaController.php:127
 * @route '/rilt/monitoring-performa/prune'
 */
prune.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: prune.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\MonitoringPerformaController::clear
 * @see app/Http/Controllers/Rilt/Admin/MonitoringPerformaController.php:149
 * @route '/rilt/monitoring-performa/clear'
 */
export const clear = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: clear.url(options),
    method: 'delete',
})

clear.definition = {
    methods: ["delete"],
    url: '/rilt/monitoring-performa/clear',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\MonitoringPerformaController::clear
 * @see app/Http/Controllers/Rilt/Admin/MonitoringPerformaController.php:149
 * @route '/rilt/monitoring-performa/clear'
 */
clear.url = (options?: RouteQueryOptions) => {
    return clear.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\MonitoringPerformaController::clear
 * @see app/Http/Controllers/Rilt/Admin/MonitoringPerformaController.php:149
 * @route '/rilt/monitoring-performa/clear'
 */
clear.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: clear.url(options),
    method: 'delete',
})
const monitoringPerforma = {
    index: Object.assign(index, index),
show: Object.assign(show, show),
prune: Object.assign(prune, prune),
clear: Object.assign(clear, clear),
}

export default monitoringPerforma
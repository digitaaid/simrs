import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::edit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:317
 * @route '/rilt/rekam-medis/rajal/edit/{kodebooking}'
 */
export const edit = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal/edit/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::edit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:317
 * @route '/rilt/rekam-medis/rajal/edit/{kodebooking}'
 */
edit.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return edit.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::edit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:317
 * @route '/rilt/rekam-medis/rajal/edit/{kodebooking}'
 */
edit.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::edit
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:317
 * @route '/rilt/rekam-medis/rajal/edit/{kodebooking}'
 */
edit.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::taskid
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:366
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/taskid'
 */
export const taskid = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: taskid.url(args, options),
    method: 'post',
})

taskid.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/taskid',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::taskid
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:366
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/taskid'
 */
taskid.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return taskid.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::taskid
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:366
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/taskid'
 */
taskid.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: taskid.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::sync
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:606
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/sync'
 */
export const sync = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sync.url(args, options),
    method: 'post',
})

sync.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/sync',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::sync
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:606
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/sync'
 */
sync.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return sync.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::sync
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:606
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/sync'
 */
sync.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sync.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::action
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:397
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/action'
 */
export const action = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action.url(args, options),
    method: 'post',
})

action.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/action',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::action
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:397
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/action'
 */
action.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return action.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::action
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:397
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/action'
 */
action.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action.url(args, options),
    method: 'post',
})
const rajal = {
    edit: Object.assign(edit, edit),
taskid: Object.assign(taskid, taskid),
sync: Object.assign(sync, sync),
action: Object.assign(action, action),
}

export default rajal
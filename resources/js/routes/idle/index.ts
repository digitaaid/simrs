import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Auth\IdleTimeoutController::lockScreen
 * @see app/Http/Controllers/Auth/IdleTimeoutController.php:19
 * @route '/idle/lock-screen'
 */
export const lockScreen = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lockScreen.url(options),
    method: 'get',
})

lockScreen.definition = {
    methods: ["get","head"],
    url: '/idle/lock-screen',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Auth\IdleTimeoutController::lockScreen
 * @see app/Http/Controllers/Auth/IdleTimeoutController.php:19
 * @route '/idle/lock-screen'
 */
lockScreen.url = (options?: RouteQueryOptions) => {
    return lockScreen.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Auth\IdleTimeoutController::lockScreen
 * @see app/Http/Controllers/Auth/IdleTimeoutController.php:19
 * @route '/idle/lock-screen'
 */
lockScreen.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lockScreen.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Auth\IdleTimeoutController::lockScreen
 * @see app/Http/Controllers/Auth/IdleTimeoutController.php:19
 * @route '/idle/lock-screen'
 */
lockScreen.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: lockScreen.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Auth\IdleTimeoutController::heartbeat
 * @see app/Http/Controllers/Auth/IdleTimeoutController.php:48
 * @route '/idle/heartbeat'
 */
export const heartbeat = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: heartbeat.url(options),
    method: 'post',
})

heartbeat.definition = {
    methods: ["post"],
    url: '/idle/heartbeat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Auth\IdleTimeoutController::heartbeat
 * @see app/Http/Controllers/Auth/IdleTimeoutController.php:48
 * @route '/idle/heartbeat'
 */
heartbeat.url = (options?: RouteQueryOptions) => {
    return heartbeat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Auth\IdleTimeoutController::heartbeat
 * @see app/Http/Controllers/Auth/IdleTimeoutController.php:48
 * @route '/idle/heartbeat'
 */
heartbeat.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: heartbeat.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Auth\IdleTimeoutController::lock
 * @see app/Http/Controllers/Auth/IdleTimeoutController.php:80
 * @route '/idle/lock'
 */
export const lock = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lock.url(options),
    method: 'post',
})

lock.definition = {
    methods: ["post"],
    url: '/idle/lock',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Auth\IdleTimeoutController::lock
 * @see app/Http/Controllers/Auth/IdleTimeoutController.php:80
 * @route '/idle/lock'
 */
lock.url = (options?: RouteQueryOptions) => {
    return lock.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Auth\IdleTimeoutController::lock
 * @see app/Http/Controllers/Auth/IdleTimeoutController.php:80
 * @route '/idle/lock'
 */
lock.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lock.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Auth\IdleTimeoutController::unlock
 * @see app/Http/Controllers/Auth/IdleTimeoutController.php:96
 * @route '/idle/unlock'
 */
export const unlock = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: unlock.url(options),
    method: 'post',
})

unlock.definition = {
    methods: ["post"],
    url: '/idle/unlock',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Auth\IdleTimeoutController::unlock
 * @see app/Http/Controllers/Auth/IdleTimeoutController.php:96
 * @route '/idle/unlock'
 */
unlock.url = (options?: RouteQueryOptions) => {
    return unlock.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Auth\IdleTimeoutController::unlock
 * @see app/Http/Controllers/Auth/IdleTimeoutController.php:96
 * @route '/idle/unlock'
 */
unlock.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: unlock.url(options),
    method: 'post',
})
const idle = {
    lockScreen: Object.assign(lockScreen, lockScreen),
heartbeat: Object.assign(heartbeat, heartbeat),
lock: Object.assign(lock, lock),
unlock: Object.assign(unlock, unlock),
}

export default idle
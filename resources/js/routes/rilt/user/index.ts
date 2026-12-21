import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::index
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:32
 * @route '/rilt/user'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/user',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::index
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:32
 * @route '/rilt/user'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::index
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:32
 * @route '/rilt/user'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::index
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:32
 * @route '/rilt/user'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::save
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:121
 * @route '/rilt/user'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/user',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::save
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:121
 * @route '/rilt/user'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::save
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:121
 * @route '/rilt/user'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::importMethod
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:218
 * @route '/rilt/user/import'
 */
export const importMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

importMethod.definition = {
    methods: ["post"],
    url: '/rilt/user/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::importMethod
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:218
 * @route '/rilt/user/import'
 */
importMethod.url = (options?: RouteQueryOptions) => {
    return importMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::importMethod
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:218
 * @route '/rilt/user/import'
 */
importMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::exportMethod
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:207
 * @route '/rilt/user/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/rilt/user/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::exportMethod
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:207
 * @route '/rilt/user/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::exportMethod
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:207
 * @route '/rilt/user/export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::exportMethod
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:207
 * @route '/rilt/user/export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::verify
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:168
 * @route '/rilt/user/{user}/verify'
 */
export const verify = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verify.url(args, options),
    method: 'post',
})

verify.definition = {
    methods: ["post"],
    url: '/rilt/user/{user}/verify',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::verify
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:168
 * @route '/rilt/user/{user}/verify'
 */
verify.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { user: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    user: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        user: typeof args.user === 'object'
                ? args.user.id
                : args.user,
                }

    return verify.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::verify
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:168
 * @route '/rilt/user/{user}/verify'
 */
verify.post = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: verify.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::destroy
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:193
 * @route '/rilt/user/{user}'
 */
export const destroy = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/user/{user}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::destroy
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:193
 * @route '/rilt/user/{user}'
 */
destroy.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { user: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    user: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        user: typeof args.user === 'object'
                ? args.user.id
                : args.user,
                }

    return destroy.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::destroy
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:193
 * @route '/rilt/user/{user}'
 */
destroy.delete = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const user = {
    index: Object.assign(index, index),
save: Object.assign(save, save),
import: Object.assign(importMethod, importMethod),
export: Object.assign(exportMethod, exportMethod),
verify: Object.assign(verify, verify),
destroy: Object.assign(destroy, destroy),
}

export default user
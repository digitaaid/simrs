import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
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
* @see \App\Http\Controllers\Rilt\Admin\UserController::toggleVerify
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:168
 * @route '/rilt/user/{user}/verify'
 */
export const toggleVerify = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggleVerify.url(args, options),
    method: 'post',
})

toggleVerify.definition = {
    methods: ["post"],
    url: '/rilt/user/{user}/verify',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::toggleVerify
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:168
 * @route '/rilt/user/{user}/verify'
 */
toggleVerify.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return toggleVerify.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::toggleVerify
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:168
 * @route '/rilt/user/{user}/verify'
 */
toggleVerify.post = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggleVerify.url(args, options),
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

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::saveRole
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:233
 * @route '/rilt/role'
 */
export const saveRole = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveRole.url(options),
    method: 'post',
})

saveRole.definition = {
    methods: ["post"],
    url: '/rilt/role',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::saveRole
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:233
 * @route '/rilt/role'
 */
saveRole.url = (options?: RouteQueryOptions) => {
    return saveRole.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::saveRole
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:233
 * @route '/rilt/role'
 */
saveRole.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveRole.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::destroyRole
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:254
 * @route '/rilt/role/{role}'
 */
export const destroyRole = (args: { role: number | { id: number } } | [role: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyRole.url(args, options),
    method: 'delete',
})

destroyRole.definition = {
    methods: ["delete"],
    url: '/rilt/role/{role}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::destroyRole
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:254
 * @route '/rilt/role/{role}'
 */
destroyRole.url = (args: { role: number | { id: number } } | [role: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { role: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { role: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    role: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        role: typeof args.role === 'object'
                ? args.role.id
                : args.role,
                }

    return destroyRole.definition.url
            .replace('{role}', parsedArgs.role.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::destroyRole
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:254
 * @route '/rilt/role/{role}'
 */
destroyRole.delete = (args: { role: number | { id: number } } | [role: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyRole.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::exportRole
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:271
 * @route '/rilt/role/export'
 */
export const exportRole = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportRole.url(options),
    method: 'get',
})

exportRole.definition = {
    methods: ["get","head"],
    url: '/rilt/role/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::exportRole
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:271
 * @route '/rilt/role/export'
 */
exportRole.url = (options?: RouteQueryOptions) => {
    return exportRole.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::exportRole
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:271
 * @route '/rilt/role/export'
 */
exportRole.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportRole.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::exportRole
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:271
 * @route '/rilt/role/export'
 */
exportRole.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportRole.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::importRole
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:282
 * @route '/rilt/role/import'
 */
export const importRole = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importRole.url(options),
    method: 'post',
})

importRole.definition = {
    methods: ["post"],
    url: '/rilt/role/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::importRole
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:282
 * @route '/rilt/role/import'
 */
importRole.url = (options?: RouteQueryOptions) => {
    return importRole.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::importRole
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:282
 * @route '/rilt/role/import'
 */
importRole.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importRole.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::savePermission
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:297
 * @route '/rilt/permission'
 */
export const savePermission = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: savePermission.url(options),
    method: 'post',
})

savePermission.definition = {
    methods: ["post"],
    url: '/rilt/permission',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::savePermission
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:297
 * @route '/rilt/permission'
 */
savePermission.url = (options?: RouteQueryOptions) => {
    return savePermission.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::savePermission
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:297
 * @route '/rilt/permission'
 */
savePermission.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: savePermission.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::destroyPermission
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:318
 * @route '/rilt/permission/{permission}'
 */
export const destroyPermission = (args: { permission: number | { id: number } } | [permission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyPermission.url(args, options),
    method: 'delete',
})

destroyPermission.definition = {
    methods: ["delete"],
    url: '/rilt/permission/{permission}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::destroyPermission
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:318
 * @route '/rilt/permission/{permission}'
 */
destroyPermission.url = (args: { permission: number | { id: number } } | [permission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { permission: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { permission: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    permission: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        permission: typeof args.permission === 'object'
                ? args.permission.id
                : args.permission,
                }

    return destroyPermission.definition.url
            .replace('{permission}', parsedArgs.permission.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::destroyPermission
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:318
 * @route '/rilt/permission/{permission}'
 */
destroyPermission.delete = (args: { permission: number | { id: number } } | [permission: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyPermission.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::exportPermission
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:335
 * @route '/rilt/permission/export'
 */
export const exportPermission = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportPermission.url(options),
    method: 'get',
})

exportPermission.definition = {
    methods: ["get","head"],
    url: '/rilt/permission/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::exportPermission
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:335
 * @route '/rilt/permission/export'
 */
exportPermission.url = (options?: RouteQueryOptions) => {
    return exportPermission.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::exportPermission
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:335
 * @route '/rilt/permission/export'
 */
exportPermission.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportPermission.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::exportPermission
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:335
 * @route '/rilt/permission/export'
 */
exportPermission.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportPermission.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::importPermission
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:346
 * @route '/rilt/permission/import'
 */
export const importPermission = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importPermission.url(options),
    method: 'post',
})

importPermission.definition = {
    methods: ["post"],
    url: '/rilt/permission/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::importPermission
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:346
 * @route '/rilt/permission/import'
 */
importPermission.url = (options?: RouteQueryOptions) => {
    return importPermission.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\UserController::importPermission
 * @see app/Http/Controllers/Rilt/Admin/UserController.php:346
 * @route '/rilt/permission/import'
 */
importPermission.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importPermission.url(options),
    method: 'post',
})
const UserController = { index, save, importMethod, exportMethod, toggleVerify, destroy, saveRole, destroyRole, exportRole, importRole, savePermission, destroyPermission, exportPermission, importPermission, import: importMethod, export: exportMethod }

export default UserController
import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\PegawaiController::index
 * @see app/Http/Controllers/Rilt/Kepegawaian/PegawaiController.php:30
 * @route '/rilt/pegawai'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/pegawai',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\PegawaiController::index
 * @see app/Http/Controllers/Rilt/Kepegawaian/PegawaiController.php:30
 * @route '/rilt/pegawai'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\PegawaiController::index
 * @see app/Http/Controllers/Rilt/Kepegawaian/PegawaiController.php:30
 * @route '/rilt/pegawai'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\PegawaiController::index
 * @see app/Http/Controllers/Rilt/Kepegawaian/PegawaiController.php:30
 * @route '/rilt/pegawai'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\PegawaiController::create
 * @see app/Http/Controllers/Rilt/Kepegawaian/PegawaiController.php:106
 * @route '/rilt/pegawai/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/rilt/pegawai/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\PegawaiController::create
 * @see app/Http/Controllers/Rilt/Kepegawaian/PegawaiController.php:106
 * @route '/rilt/pegawai/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\PegawaiController::create
 * @see app/Http/Controllers/Rilt/Kepegawaian/PegawaiController.php:106
 * @route '/rilt/pegawai/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\PegawaiController::create
 * @see app/Http/Controllers/Rilt/Kepegawaian/PegawaiController.php:106
 * @route '/rilt/pegawai/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\PegawaiController::edit
 * @see app/Http/Controllers/Rilt/Kepegawaian/PegawaiController.php:116
 * @route '/rilt/pegawai/edit/{user}'
 */
export const edit = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/rilt/pegawai/edit/{user}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\PegawaiController::edit
 * @see app/Http/Controllers/Rilt/Kepegawaian/PegawaiController.php:116
 * @route '/rilt/pegawai/edit/{user}'
 */
edit.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return edit.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\PegawaiController::edit
 * @see app/Http/Controllers/Rilt/Kepegawaian/PegawaiController.php:116
 * @route '/rilt/pegawai/edit/{user}'
 */
edit.get = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\PegawaiController::edit
 * @see app/Http/Controllers/Rilt/Kepegawaian/PegawaiController.php:116
 * @route '/rilt/pegawai/edit/{user}'
 */
edit.head = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\PegawaiController::save
 * @see app/Http/Controllers/Rilt/Kepegawaian/PegawaiController.php:187
 * @route '/rilt/pegawai'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/pegawai',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\PegawaiController::save
 * @see app/Http/Controllers/Rilt/Kepegawaian/PegawaiController.php:187
 * @route '/rilt/pegawai'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\PegawaiController::save
 * @see app/Http/Controllers/Rilt/Kepegawaian/PegawaiController.php:187
 * @route '/rilt/pegawai'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\PegawaiController::destroy
 * @see app/Http/Controllers/Rilt/Kepegawaian/PegawaiController.php:264
 * @route '/rilt/pegawai/{user}'
 */
export const destroy = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/pegawai/{user}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\PegawaiController::destroy
 * @see app/Http/Controllers/Rilt/Kepegawaian/PegawaiController.php:264
 * @route '/rilt/pegawai/{user}'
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
* @see \App\Http\Controllers\Rilt\Kepegawaian\PegawaiController::destroy
 * @see app/Http/Controllers/Rilt/Kepegawaian/PegawaiController.php:264
 * @route '/rilt/pegawai/{user}'
 */
destroy.delete = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const pegawai = {
    index: Object.assign(index, index),
create: Object.assign(create, create),
edit: Object.assign(edit, edit),
save: Object.assign(save, save),
destroy: Object.assign(destroy, destroy),
}

export default pegawai
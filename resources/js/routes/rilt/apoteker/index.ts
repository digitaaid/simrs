import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::index
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:142
 * @route '/rilt/apoteker'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/apoteker',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::index
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:142
 * @route '/rilt/apoteker'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::index
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:142
 * @route '/rilt/apoteker'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::index
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:142
 * @route '/rilt/apoteker'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::save
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:150
 * @route '/rilt/apoteker'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/apoteker',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::save
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:150
 * @route '/rilt/apoteker'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::save
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:150
 * @route '/rilt/apoteker'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::toggle
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:158
 * @route '/rilt/apoteker/{apoteker}/toggle-status'
 */
export const toggle = (args: { apoteker: number | { id: number } } | [apoteker: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggle.url(args, options),
    method: 'post',
})

toggle.definition = {
    methods: ["post"],
    url: '/rilt/apoteker/{apoteker}/toggle-status',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::toggle
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:158
 * @route '/rilt/apoteker/{apoteker}/toggle-status'
 */
toggle.url = (args: { apoteker: number | { id: number } } | [apoteker: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { apoteker: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { apoteker: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    apoteker: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        apoteker: typeof args.apoteker === 'object'
                ? args.apoteker.id
                : args.apoteker,
                }

    return toggle.definition.url
            .replace('{apoteker}', parsedArgs.apoteker.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::toggle
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:158
 * @route '/rilt/apoteker/{apoteker}/toggle-status'
 */
toggle.post = (args: { apoteker: number | { id: number } } | [apoteker: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggle.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::sync
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:177
 * @route '/rilt/apoteker/sync-satusehat'
 */
export const sync = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sync.url(options),
    method: 'post',
})

sync.definition = {
    methods: ["post"],
    url: '/rilt/apoteker/sync-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::sync
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:177
 * @route '/rilt/apoteker/sync-satusehat'
 */
sync.url = (options?: RouteQueryOptions) => {
    return sync.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::sync
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:177
 * @route '/rilt/apoteker/sync-satusehat'
 */
sync.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sync.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::lookup
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:185
 * @route '/rilt/apoteker/lookup-practitioner'
 */
export const lookup = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookup.url(options),
    method: 'post',
})

lookup.definition = {
    methods: ["post"],
    url: '/rilt/apoteker/lookup-practitioner',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::lookup
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:185
 * @route '/rilt/apoteker/lookup-practitioner'
 */
lookup.url = (options?: RouteQueryOptions) => {
    return lookup.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::lookup
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:185
 * @route '/rilt/apoteker/lookup-practitioner'
 */
lookup.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookup.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::destroy
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:166
 * @route '/rilt/apoteker/{apoteker}'
 */
export const destroy = (args: { apoteker: number | { id: number } } | [apoteker: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/apoteker/{apoteker}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::destroy
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:166
 * @route '/rilt/apoteker/{apoteker}'
 */
destroy.url = (args: { apoteker: number | { id: number } } | [apoteker: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { apoteker: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { apoteker: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    apoteker: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        apoteker: typeof args.apoteker === 'object'
                ? args.apoteker.id
                : args.apoteker,
                }

    return destroy.definition.url
            .replace('{apoteker}', parsedArgs.apoteker.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::destroy
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:166
 * @route '/rilt/apoteker/{apoteker}'
 */
destroy.delete = (args: { apoteker: number | { id: number } } | [apoteker: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const apoteker = {
    index: Object.assign(index, index),
save: Object.assign(save, save),
toggle: Object.assign(toggle, toggle),
sync: Object.assign(sync, sync),
lookup: Object.assign(lookup, lookup),
destroy: Object.assign(destroy, destroy),
}

export default apoteker
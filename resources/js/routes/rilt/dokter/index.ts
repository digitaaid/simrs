import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::index
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:31
 * @route '/rilt/dokter'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/dokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::index
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:31
 * @route '/rilt/dokter'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::index
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:31
 * @route '/rilt/dokter'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::index
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:31
 * @route '/rilt/dokter'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::save
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:39
 * @route '/rilt/dokter'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/dokter',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::save
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:39
 * @route '/rilt/dokter'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::save
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:39
 * @route '/rilt/dokter'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::toggle
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:47
 * @route '/rilt/dokter/{dokter}/toggle-status'
 */
export const toggle = (args: { dokter: number | { id: number } } | [dokter: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggle.url(args, options),
    method: 'post',
})

toggle.definition = {
    methods: ["post"],
    url: '/rilt/dokter/{dokter}/toggle-status',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::toggle
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:47
 * @route '/rilt/dokter/{dokter}/toggle-status'
 */
toggle.url = (args: { dokter: number | { id: number } } | [dokter: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { dokter: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { dokter: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    dokter: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        dokter: typeof args.dokter === 'object'
                ? args.dokter.id
                : args.dokter,
                }

    return toggle.definition.url
            .replace('{dokter}', parsedArgs.dokter.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::toggle
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:47
 * @route '/rilt/dokter/{dokter}/toggle-status'
 */
toggle.post = (args: { dokter: number | { id: number } } | [dokter: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggle.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::sync
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:66
 * @route '/rilt/dokter/sync-satusehat'
 */
export const sync = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sync.url(options),
    method: 'post',
})

sync.definition = {
    methods: ["post"],
    url: '/rilt/dokter/sync-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::sync
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:66
 * @route '/rilt/dokter/sync-satusehat'
 */
sync.url = (options?: RouteQueryOptions) => {
    return sync.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::sync
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:66
 * @route '/rilt/dokter/sync-satusehat'
 */
sync.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sync.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::lookup
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:185
 * @route '/rilt/dokter/lookup-practitioner'
 */
export const lookup = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookup.url(options),
    method: 'post',
})

lookup.definition = {
    methods: ["post"],
    url: '/rilt/dokter/lookup-practitioner',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::lookup
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:185
 * @route '/rilt/dokter/lookup-practitioner'
 */
lookup.url = (options?: RouteQueryOptions) => {
    return lookup.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::lookup
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:185
 * @route '/rilt/dokter/lookup-practitioner'
 */
lookup.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookup.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::importMethod
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:74
 * @route '/rilt/dokter/import'
 */
export const importMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

importMethod.definition = {
    methods: ["post"],
    url: '/rilt/dokter/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::importMethod
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:74
 * @route '/rilt/dokter/import'
 */
importMethod.url = (options?: RouteQueryOptions) => {
    return importMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::importMethod
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:74
 * @route '/rilt/dokter/import'
 */
importMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::exportMethod
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:91
 * @route '/rilt/dokter/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/rilt/dokter/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::exportMethod
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:91
 * @route '/rilt/dokter/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::exportMethod
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:91
 * @route '/rilt/dokter/export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::exportMethod
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:91
 * @route '/rilt/dokter/export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::destroy
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:55
 * @route '/rilt/dokter/{dokter}'
 */
export const destroy = (args: { dokter: number | { id: number } } | [dokter: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/dokter/{dokter}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::destroy
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:55
 * @route '/rilt/dokter/{dokter}'
 */
destroy.url = (args: { dokter: number | { id: number } } | [dokter: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { dokter: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { dokter: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    dokter: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        dokter: typeof args.dokter === 'object'
                ? args.dokter.id
                : args.dokter,
                }

    return destroy.definition.url
            .replace('{dokter}', parsedArgs.dokter.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::destroy
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:55
 * @route '/rilt/dokter/{dokter}'
 */
destroy.delete = (args: { dokter: number | { id: number } } | [dokter: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const dokter = {
    index: Object.assign(index, index),
save: Object.assign(save, save),
toggle: Object.assign(toggle, toggle),
sync: Object.assign(sync, sync),
lookup: Object.assign(lookup, lookup),
import: Object.assign(importMethod, importMethod),
export: Object.assign(exportMethod, exportMethod),
destroy: Object.assign(destroy, destroy),
}

export default dokter
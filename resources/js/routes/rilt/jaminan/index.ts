import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::index
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:116
 * @route '/rilt/jaminan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/jaminan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::index
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:116
 * @route '/rilt/jaminan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::index
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:116
 * @route '/rilt/jaminan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::index
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:116
 * @route '/rilt/jaminan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::save
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:138
 * @route '/rilt/jaminan'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/jaminan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::save
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:138
 * @route '/rilt/jaminan'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::save
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:138
 * @route '/rilt/jaminan'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:169
 * @route '/rilt/jaminan/import'
 */
export const importMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

importMethod.definition = {
    methods: ["post"],
    url: '/rilt/jaminan/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:169
 * @route '/rilt/jaminan/import'
 */
importMethod.url = (options?: RouteQueryOptions) => {
    return importMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:169
 * @route '/rilt/jaminan/import'
 */
importMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:177
 * @route '/rilt/jaminan/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/rilt/jaminan/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:177
 * @route '/rilt/jaminan/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:177
 * @route '/rilt/jaminan/export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:177
 * @route '/rilt/jaminan/export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::destroy
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:162
 * @route '/rilt/jaminan/{jaminan}'
 */
export const destroy = (args: { jaminan: number | { id: number } } | [jaminan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/jaminan/{jaminan}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::destroy
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:162
 * @route '/rilt/jaminan/{jaminan}'
 */
destroy.url = (args: { jaminan: number | { id: number } } | [jaminan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { jaminan: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { jaminan: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    jaminan: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        jaminan: typeof args.jaminan === 'object'
                ? args.jaminan.id
                : args.jaminan,
                }

    return destroy.definition.url
            .replace('{jaminan}', parsedArgs.jaminan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::destroy
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:162
 * @route '/rilt/jaminan/{jaminan}'
 */
destroy.delete = (args: { jaminan: number | { id: number } } | [jaminan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const jaminan = {
    index: Object.assign(index, index),
save: Object.assign(save, save),
import: Object.assign(importMethod, importMethod),
export: Object.assign(exportMethod, exportMethod),
destroy: Object.assign(destroy, destroy),
}

export default jaminan
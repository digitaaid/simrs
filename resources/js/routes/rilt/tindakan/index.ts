import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::index
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:26
 * @route '/rilt/tindakan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/tindakan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::index
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:26
 * @route '/rilt/tindakan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::index
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:26
 * @route '/rilt/tindakan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::index
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:26
 * @route '/rilt/tindakan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::save
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:67
 * @route '/rilt/tindakan'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/tindakan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::save
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:67
 * @route '/rilt/tindakan'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::save
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:67
 * @route '/rilt/tindakan'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:114
 * @route '/rilt/tindakan/import'
 */
export const importMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

importMethod.definition = {
    methods: ["post"],
    url: '/rilt/tindakan/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:114
 * @route '/rilt/tindakan/import'
 */
importMethod.url = (options?: RouteQueryOptions) => {
    return importMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:114
 * @route '/rilt/tindakan/import'
 */
importMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:122
 * @route '/rilt/tindakan/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/rilt/tindakan/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:122
 * @route '/rilt/tindakan/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:122
 * @route '/rilt/tindakan/export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:122
 * @route '/rilt/tindakan/export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::destroy
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:107
 * @route '/rilt/tindakan/{tindakan}'
 */
export const destroy = (args: { tindakan: number | { id: number } } | [tindakan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/tindakan/{tindakan}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::destroy
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:107
 * @route '/rilt/tindakan/{tindakan}'
 */
destroy.url = (args: { tindakan: number | { id: number } } | [tindakan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { tindakan: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { tindakan: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    tindakan: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        tindakan: typeof args.tindakan === 'object'
                ? args.tindakan.id
                : args.tindakan,
                }

    return destroy.definition.url
            .replace('{tindakan}', parsedArgs.tindakan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::destroy
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:107
 * @route '/rilt/tindakan/{tindakan}'
 */
destroy.delete = (args: { tindakan: number | { id: number } } | [tindakan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const tindakan = {
    index: Object.assign(index, index),
save: Object.assign(save, save),
import: Object.assign(importMethod, importMethod),
export: Object.assign(exportMethod, exportMethod),
destroy: Object.assign(destroy, destroy),
}

export default tindakan
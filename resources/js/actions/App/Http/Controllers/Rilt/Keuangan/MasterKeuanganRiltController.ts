import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::tindakan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:26
 * @route '/rilt/tindakan'
 */
export const tindakan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: tindakan.url(options),
    method: 'get',
})

tindakan.definition = {
    methods: ["get","head"],
    url: '/rilt/tindakan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::tindakan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:26
 * @route '/rilt/tindakan'
 */
tindakan.url = (options?: RouteQueryOptions) => {
    return tindakan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::tindakan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:26
 * @route '/rilt/tindakan'
 */
tindakan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: tindakan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::tindakan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:26
 * @route '/rilt/tindakan'
 */
tindakan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: tindakan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::saveTindakan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:67
 * @route '/rilt/tindakan'
 */
export const saveTindakan = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveTindakan.url(options),
    method: 'post',
})

saveTindakan.definition = {
    methods: ["post"],
    url: '/rilt/tindakan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::saveTindakan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:67
 * @route '/rilt/tindakan'
 */
saveTindakan.url = (options?: RouteQueryOptions) => {
    return saveTindakan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::saveTindakan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:67
 * @route '/rilt/tindakan'
 */
saveTindakan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveTindakan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::importTindakan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:114
 * @route '/rilt/tindakan/import'
 */
export const importTindakan = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importTindakan.url(options),
    method: 'post',
})

importTindakan.definition = {
    methods: ["post"],
    url: '/rilt/tindakan/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::importTindakan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:114
 * @route '/rilt/tindakan/import'
 */
importTindakan.url = (options?: RouteQueryOptions) => {
    return importTindakan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::importTindakan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:114
 * @route '/rilt/tindakan/import'
 */
importTindakan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importTindakan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::exportTindakan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:122
 * @route '/rilt/tindakan/export'
 */
export const exportTindakan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportTindakan.url(options),
    method: 'get',
})

exportTindakan.definition = {
    methods: ["get","head"],
    url: '/rilt/tindakan/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::exportTindakan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:122
 * @route '/rilt/tindakan/export'
 */
exportTindakan.url = (options?: RouteQueryOptions) => {
    return exportTindakan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::exportTindakan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:122
 * @route '/rilt/tindakan/export'
 */
exportTindakan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportTindakan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::exportTindakan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:122
 * @route '/rilt/tindakan/export'
 */
exportTindakan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportTindakan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::destroyTindakan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:107
 * @route '/rilt/tindakan/{tindakan}'
 */
export const destroyTindakan = (args: { tindakan: number | { id: number } } | [tindakan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyTindakan.url(args, options),
    method: 'delete',
})

destroyTindakan.definition = {
    methods: ["delete"],
    url: '/rilt/tindakan/{tindakan}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::destroyTindakan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:107
 * @route '/rilt/tindakan/{tindakan}'
 */
destroyTindakan.url = (args: { tindakan: number | { id: number } } | [tindakan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return destroyTindakan.definition.url
            .replace('{tindakan}', parsedArgs.tindakan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::destroyTindakan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:107
 * @route '/rilt/tindakan/{tindakan}'
 */
destroyTindakan.delete = (args: { tindakan: number | { id: number } } | [tindakan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyTindakan.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::jaminan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:130
 * @route '/rilt/jaminan'
 */
export const jaminan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: jaminan.url(options),
    method: 'get',
})

jaminan.definition = {
    methods: ["get","head"],
    url: '/rilt/jaminan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::jaminan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:130
 * @route '/rilt/jaminan'
 */
jaminan.url = (options?: RouteQueryOptions) => {
    return jaminan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::jaminan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:130
 * @route '/rilt/jaminan'
 */
jaminan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: jaminan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::jaminan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:130
 * @route '/rilt/jaminan'
 */
jaminan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: jaminan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::saveJaminan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:154
 * @route '/rilt/jaminan'
 */
export const saveJaminan = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveJaminan.url(options),
    method: 'post',
})

saveJaminan.definition = {
    methods: ["post"],
    url: '/rilt/jaminan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::saveJaminan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:154
 * @route '/rilt/jaminan'
 */
saveJaminan.url = (options?: RouteQueryOptions) => {
    return saveJaminan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::saveJaminan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:154
 * @route '/rilt/jaminan'
 */
saveJaminan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveJaminan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::importJaminan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:185
 * @route '/rilt/jaminan/import'
 */
export const importJaminan = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importJaminan.url(options),
    method: 'post',
})

importJaminan.definition = {
    methods: ["post"],
    url: '/rilt/jaminan/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::importJaminan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:185
 * @route '/rilt/jaminan/import'
 */
importJaminan.url = (options?: RouteQueryOptions) => {
    return importJaminan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::importJaminan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:185
 * @route '/rilt/jaminan/import'
 */
importJaminan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importJaminan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::exportJaminan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:193
 * @route '/rilt/jaminan/export'
 */
export const exportJaminan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportJaminan.url(options),
    method: 'get',
})

exportJaminan.definition = {
    methods: ["get","head"],
    url: '/rilt/jaminan/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::exportJaminan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:193
 * @route '/rilt/jaminan/export'
 */
exportJaminan.url = (options?: RouteQueryOptions) => {
    return exportJaminan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::exportJaminan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:193
 * @route '/rilt/jaminan/export'
 */
exportJaminan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportJaminan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::exportJaminan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:193
 * @route '/rilt/jaminan/export'
 */
exportJaminan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportJaminan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::destroyJaminan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:178
 * @route '/rilt/jaminan/{jaminan}'
 */
export const destroyJaminan = (args: { jaminan: number | { id: number } } | [jaminan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyJaminan.url(args, options),
    method: 'delete',
})

destroyJaminan.definition = {
    methods: ["delete"],
    url: '/rilt/jaminan/{jaminan}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::destroyJaminan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:178
 * @route '/rilt/jaminan/{jaminan}'
 */
destroyJaminan.url = (args: { jaminan: number | { id: number } } | [jaminan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return destroyJaminan.definition.url
            .replace('{jaminan}', parsedArgs.jaminan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\MasterKeuanganRiltController::destroyJaminan
 * @see app/Http/Controllers/Rilt/Keuangan/MasterKeuanganRiltController.php:178
 * @route '/rilt/jaminan/{jaminan}'
 */
destroyJaminan.delete = (args: { jaminan: number | { id: number } } | [jaminan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyJaminan.url(args, options),
    method: 'delete',
})
const MasterKeuanganRiltController = { tindakan, saveTindakan, importTindakan, exportTindakan, destroyTindakan, jaminan, saveJaminan, importJaminan, exportJaminan, destroyJaminan }

export default MasterKeuanganRiltController
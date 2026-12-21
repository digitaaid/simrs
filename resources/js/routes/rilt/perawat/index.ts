import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::index
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:99
 * @route '/rilt/perawat'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/perawat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::index
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:99
 * @route '/rilt/perawat'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::index
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:99
 * @route '/rilt/perawat'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::index
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:99
 * @route '/rilt/perawat'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::save
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:107
 * @route '/rilt/perawat'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/perawat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::save
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:107
 * @route '/rilt/perawat'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::save
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:107
 * @route '/rilt/perawat'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::toggle
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:115
 * @route '/rilt/perawat/{perawat}/toggle-status'
 */
export const toggle = (args: { perawat: number | { id: number } } | [perawat: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggle.url(args, options),
    method: 'post',
})

toggle.definition = {
    methods: ["post"],
    url: '/rilt/perawat/{perawat}/toggle-status',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::toggle
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:115
 * @route '/rilt/perawat/{perawat}/toggle-status'
 */
toggle.url = (args: { perawat: number | { id: number } } | [perawat: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { perawat: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { perawat: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    perawat: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        perawat: typeof args.perawat === 'object'
                ? args.perawat.id
                : args.perawat,
                }

    return toggle.definition.url
            .replace('{perawat}', parsedArgs.perawat.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::toggle
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:115
 * @route '/rilt/perawat/{perawat}/toggle-status'
 */
toggle.post = (args: { perawat: number | { id: number } } | [perawat: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: toggle.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::sync
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:134
 * @route '/rilt/perawat/sync-satusehat'
 */
export const sync = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sync.url(options),
    method: 'post',
})

sync.definition = {
    methods: ["post"],
    url: '/rilt/perawat/sync-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::sync
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:134
 * @route '/rilt/perawat/sync-satusehat'
 */
sync.url = (options?: RouteQueryOptions) => {
    return sync.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::sync
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:134
 * @route '/rilt/perawat/sync-satusehat'
 */
sync.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sync.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::lookup
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:185
 * @route '/rilt/perawat/lookup-practitioner'
 */
export const lookup = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookup.url(options),
    method: 'post',
})

lookup.definition = {
    methods: ["post"],
    url: '/rilt/perawat/lookup-practitioner',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::lookup
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:185
 * @route '/rilt/perawat/lookup-practitioner'
 */
lookup.url = (options?: RouteQueryOptions) => {
    return lookup.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::lookup
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:185
 * @route '/rilt/perawat/lookup-practitioner'
 */
lookup.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookup.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::destroy
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:123
 * @route '/rilt/perawat/{perawat}'
 */
export const destroy = (args: { perawat: number | { id: number } } | [perawat: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/perawat/{perawat}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::destroy
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:123
 * @route '/rilt/perawat/{perawat}'
 */
destroy.url = (args: { perawat: number | { id: number } } | [perawat: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { perawat: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { perawat: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    perawat: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        perawat: typeof args.perawat === 'object'
                ? args.perawat.id
                : args.perawat,
                }

    return destroy.definition.url
            .replace('{perawat}', parsedArgs.perawat.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Kepegawaian\TenagaMedisController::destroy
 * @see app/Http/Controllers/Rilt/Kepegawaian/TenagaMedisController.php:123
 * @route '/rilt/perawat/{perawat}'
 */
destroy.delete = (args: { perawat: number | { id: number } } | [perawat: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const perawat = {
    index: Object.assign(index, index),
save: Object.assign(save, save),
toggle: Object.assign(toggle, toggle),
sync: Object.assign(sync, sync),
lookup: Object.assign(lookup, lookup),
destroy: Object.assign(destroy, destroy),
}

export default perawat
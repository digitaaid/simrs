import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::index
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:31
 * @route '/rilt/kunjungan-pasien'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/kunjungan-pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::index
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:31
 * @route '/rilt/kunjungan-pasien'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::index
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:31
 * @route '/rilt/kunjungan-pasien'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::index
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:31
 * @route '/rilt/kunjungan-pasien'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::create
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:111
 * @route '/rilt/kunjungan-pasien/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/rilt/kunjungan-pasien/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::create
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:111
 * @route '/rilt/kunjungan-pasien/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::create
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:111
 * @route '/rilt/kunjungan-pasien/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::create
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:111
 * @route '/rilt/kunjungan-pasien/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::edit
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:127
 * @route '/rilt/kunjungan-pasien/edit/{kunjungan}'
 */
export const edit = (args: { kunjungan: number | { id: number } } | [kunjungan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/rilt/kunjungan-pasien/edit/{kunjungan}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::edit
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:127
 * @route '/rilt/kunjungan-pasien/edit/{kunjungan}'
 */
edit.url = (args: { kunjungan: number | { id: number } } | [kunjungan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kunjungan: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { kunjungan: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    kunjungan: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kunjungan: typeof args.kunjungan === 'object'
                ? args.kunjungan.id
                : args.kunjungan,
                }

    return edit.definition.url
            .replace('{kunjungan}', parsedArgs.kunjungan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::edit
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:127
 * @route '/rilt/kunjungan-pasien/edit/{kunjungan}'
 */
edit.get = (args: { kunjungan: number | { id: number } } | [kunjungan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::edit
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:127
 * @route '/rilt/kunjungan-pasien/edit/{kunjungan}'
 */
edit.head = (args: { kunjungan: number | { id: number } } | [kunjungan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::save
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:169
 * @route '/rilt/kunjungan-pasien'
 */
export const save = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

save.definition = {
    methods: ["post"],
    url: '/rilt/kunjungan-pasien',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::save
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:169
 * @route '/rilt/kunjungan-pasien'
 */
save.url = (options?: RouteQueryOptions) => {
    return save.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::save
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:169
 * @route '/rilt/kunjungan-pasien'
 */
save.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: save.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::destroy
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:252
 * @route '/rilt/kunjungan-pasien/{kunjungan}'
 */
export const destroy = (args: { kunjungan: number | { id: number } } | [kunjungan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/kunjungan-pasien/{kunjungan}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::destroy
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:252
 * @route '/rilt/kunjungan-pasien/{kunjungan}'
 */
destroy.url = (args: { kunjungan: number | { id: number } } | [kunjungan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kunjungan: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { kunjungan: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    kunjungan: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kunjungan: typeof args.kunjungan === 'object'
                ? args.kunjungan.id
                : args.kunjungan,
                }

    return destroy.definition.url
            .replace('{kunjungan}', parsedArgs.kunjungan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::destroy
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:252
 * @route '/rilt/kunjungan-pasien/{kunjungan}'
 */
destroy.delete = (args: { kunjungan: number | { id: number } } | [kunjungan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::cariPasien
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:263
 * @route '/rilt/kunjungan-pasien/cari-pasien'
 */
export const cariPasien = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariPasien.url(options),
    method: 'get',
})

cariPasien.definition = {
    methods: ["get","head"],
    url: '/rilt/kunjungan-pasien/cari-pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::cariPasien
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:263
 * @route '/rilt/kunjungan-pasien/cari-pasien'
 */
cariPasien.url = (options?: RouteQueryOptions) => {
    return cariPasien.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::cariPasien
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:263
 * @route '/rilt/kunjungan-pasien/cari-pasien'
 */
cariPasien.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariPasien.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Pasien\KunjunganRiltController::cariPasien
 * @see app/Http/Controllers/Rilt/Pasien/KunjunganRiltController.php:263
 * @route '/rilt/kunjungan-pasien/cari-pasien'
 */
cariPasien.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariPasien.url(options),
    method: 'head',
})
const kunjunganPasien = {
    index: Object.assign(index, index),
create: Object.assign(create, create),
edit: Object.assign(edit, edit),
save: Object.assign(save, save),
destroy: Object.assign(destroy, destroy),
cariPasien: Object.assign(cariPasien, cariPasien),
}

export default kunjunganPasien
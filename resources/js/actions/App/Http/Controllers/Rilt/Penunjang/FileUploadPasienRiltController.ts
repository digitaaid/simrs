import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:20
 * @route '/rilt/upload-berkas'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/upload-berkas',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:20
 * @route '/rilt/upload-berkas'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:20
 * @route '/rilt/upload-berkas'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:20
 * @route '/rilt/upload-berkas'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:87
 * @route '/rilt/upload-berkas'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/rilt/upload-berkas',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:87
 * @route '/rilt/upload-berkas'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:87
 * @route '/rilt/upload-berkas'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::cariKunjungan
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:108
 * @route '/rilt/upload-berkas/api/kunjungan'
 */
export const cariKunjungan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariKunjungan.url(options),
    method: 'get',
})

cariKunjungan.definition = {
    methods: ["get","head"],
    url: '/rilt/upload-berkas/api/kunjungan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::cariKunjungan
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:108
 * @route '/rilt/upload-berkas/api/kunjungan'
 */
cariKunjungan.url = (options?: RouteQueryOptions) => {
    return cariKunjungan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::cariKunjungan
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:108
 * @route '/rilt/upload-berkas/api/kunjungan'
 */
cariKunjungan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariKunjungan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::cariKunjungan
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:108
 * @route '/rilt/upload-berkas/api/kunjungan'
 */
cariKunjungan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariKunjungan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:92
 * @route '/rilt/upload-berkas/{id}'
 */
export const update = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/rilt/upload-berkas/{id}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:92
 * @route '/rilt/upload-berkas/{id}'
 */
update.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return update.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:92
 * @route '/rilt/upload-berkas/{id}'
 */
update.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:97
 * @route '/rilt/upload-berkas/{id}'
 */
export const destroy = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/upload-berkas/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:97
 * @route '/rilt/upload-berkas/{id}'
 */
destroy.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return destroy.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\FileUploadPasienRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/FileUploadPasienRiltController.php:97
 * @route '/rilt/upload-berkas/{id}'
 */
destroy.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const FileUploadPasienRiltController = { index, store, cariKunjungan, update, destroy }

export default FileUploadPasienRiltController
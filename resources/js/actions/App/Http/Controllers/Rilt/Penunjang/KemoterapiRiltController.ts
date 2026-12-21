import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:28
 * @route '/rilt/kemoterapi'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/kemoterapi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:28
 * @route '/rilt/kemoterapi'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:28
 * @route '/rilt/kemoterapi'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:28
 * @route '/rilt/kemoterapi'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:127
 * @route '/rilt/kemoterapi'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/rilt/kemoterapi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:127
 * @route '/rilt/kemoterapi'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:127
 * @route '/rilt/kemoterapi'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:132
 * @route '/rilt/kemoterapi/{id}'
 */
export const update = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/rilt/kemoterapi/{id}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:132
 * @route '/rilt/kemoterapi/{id}'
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
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:132
 * @route '/rilt/kemoterapi/{id}'
 */
update.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::updateStatus
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:137
 * @route '/rilt/kemoterapi/{id}/status'
 */
export const updateStatus = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateStatus.url(args, options),
    method: 'patch',
})

updateStatus.definition = {
    methods: ["patch"],
    url: '/rilt/kemoterapi/{id}/status',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::updateStatus
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:137
 * @route '/rilt/kemoterapi/{id}/status'
 */
updateStatus.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return updateStatus.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::updateStatus
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:137
 * @route '/rilt/kemoterapi/{id}/status'
 */
updateStatus.patch = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateStatus.url(args, options),
    method: 'patch',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::serahkanObat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:157
 * @route '/rilt/kemoterapi/{id}/serahkan-obat'
 */
export const serahkanObat = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: serahkanObat.url(args, options),
    method: 'post',
})

serahkanObat.definition = {
    methods: ["post"],
    url: '/rilt/kemoterapi/{id}/serahkan-obat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::serahkanObat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:157
 * @route '/rilt/kemoterapi/{id}/serahkan-obat'
 */
serahkanObat.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return serahkanObat.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::serahkanObat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:157
 * @route '/rilt/kemoterapi/{id}/serahkan-obat'
 */
serahkanObat.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: serahkanObat.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::syncSatuSehat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:199
 * @route '/rilt/kemoterapi/{id}/sync-satusehat'
 */
export const syncSatuSehat = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncSatuSehat.url(args, options),
    method: 'post',
})

syncSatuSehat.definition = {
    methods: ["post"],
    url: '/rilt/kemoterapi/{id}/sync-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::syncSatuSehat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:199
 * @route '/rilt/kemoterapi/{id}/sync-satusehat'
 */
syncSatuSehat.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return syncSatuSehat.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::syncSatuSehat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:199
 * @route '/rilt/kemoterapi/{id}/sync-satusehat'
 */
syncSatuSehat.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncSatuSehat.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:211
 * @route '/rilt/kemoterapi/{id}'
 */
export const destroy = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/kemoterapi/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:211
 * @route '/rilt/kemoterapi/{id}'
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
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:211
 * @route '/rilt/kemoterapi/{id}'
 */
destroy.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::cariKunjungan
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:233
 * @route '/rilt/kemoterapi/api/kunjungan'
 */
export const cariKunjungan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariKunjungan.url(options),
    method: 'get',
})

cariKunjungan.definition = {
    methods: ["get","head"],
    url: '/rilt/kemoterapi/api/kunjungan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::cariKunjungan
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:233
 * @route '/rilt/kemoterapi/api/kunjungan'
 */
cariKunjungan.url = (options?: RouteQueryOptions) => {
    return cariKunjungan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::cariKunjungan
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:233
 * @route '/rilt/kemoterapi/api/kunjungan'
 */
cariKunjungan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariKunjungan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::cariKunjungan
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:233
 * @route '/rilt/kemoterapi/api/kunjungan'
 */
cariKunjungan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariKunjungan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::cariPasien
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:263
 * @route '/rilt/kemoterapi/api/pasien'
 */
export const cariPasien = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariPasien.url(options),
    method: 'get',
})

cariPasien.definition = {
    methods: ["get","head"],
    url: '/rilt/kemoterapi/api/pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::cariPasien
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:263
 * @route '/rilt/kemoterapi/api/pasien'
 */
cariPasien.url = (options?: RouteQueryOptions) => {
    return cariPasien.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::cariPasien
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:263
 * @route '/rilt/kemoterapi/api/pasien'
 */
cariPasien.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariPasien.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::cariPasien
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:263
 * @route '/rilt/kemoterapi/api/pasien'
 */
cariPasien.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariPasien.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::cariIcd10
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:280
 * @route '/rilt/kemoterapi/api/icd10'
 */
export const cariIcd10 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariIcd10.url(options),
    method: 'get',
})

cariIcd10.definition = {
    methods: ["get","head"],
    url: '/rilt/kemoterapi/api/icd10',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::cariIcd10
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:280
 * @route '/rilt/kemoterapi/api/icd10'
 */
cariIcd10.url = (options?: RouteQueryOptions) => {
    return cariIcd10.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::cariIcd10
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:280
 * @route '/rilt/kemoterapi/api/icd10'
 */
cariIcd10.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariIcd10.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::cariIcd10
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:280
 * @route '/rilt/kemoterapi/api/icd10'
 */
cariIcd10.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariIcd10.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::cariObat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:306
 * @route '/rilt/kemoterapi/api/obat'
 */
export const cariObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariObat.url(options),
    method: 'get',
})

cariObat.definition = {
    methods: ["get","head"],
    url: '/rilt/kemoterapi/api/obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::cariObat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:306
 * @route '/rilt/kemoterapi/api/obat'
 */
cariObat.url = (options?: RouteQueryOptions) => {
    return cariObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::cariObat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:306
 * @route '/rilt/kemoterapi/api/obat'
 */
cariObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\KemoterapiRiltController::cariObat
 * @see app/Http/Controllers/Rilt/Penunjang/KemoterapiRiltController.php:306
 * @route '/rilt/kemoterapi/api/obat'
 */
cariObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariObat.url(options),
    method: 'head',
})
const KemoterapiRiltController = { index, store, update, updateStatus, serahkanObat, syncSatuSehat, destroy, cariKunjungan, cariPasien, cariIcd10, cariObat }

export default KemoterapiRiltController
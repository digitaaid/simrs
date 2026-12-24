import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::index
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2119
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan'
 */
export const index = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/layanan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::index
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2119
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan'
 */
index.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return index.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::index
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2119
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan'
 */
index.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::index
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2119
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan'
 */
index.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariTindakan
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2158
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan/cari-tindakan'
 */
export const cariTindakan = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariTindakan.url(args, options),
    method: 'get',
})

cariTindakan.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/layanan/cari-tindakan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariTindakan
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2158
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan/cari-tindakan'
 */
cariTindakan.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return cariTindakan.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariTindakan
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2158
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan/cari-tindakan'
 */
cariTindakan.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariTindakan.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariTindakan
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2158
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan/cari-tindakan'
 */
cariTindakan.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariTindakan.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariBmhp
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2183
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan/cari-bmhp'
 */
export const cariBmhp = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariBmhp.url(args, options),
    method: 'get',
})

cariBmhp.definition = {
    methods: ["get","head"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/layanan/cari-bmhp',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariBmhp
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2183
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan/cari-bmhp'
 */
cariBmhp.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return cariBmhp.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariBmhp
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2183
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan/cari-bmhp'
 */
cariBmhp.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariBmhp.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::cariBmhp
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2183
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan/cari-bmhp'
 */
cariBmhp.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariBmhp.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::store
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2209
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan'
 */
export const store = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/layanan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::store
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2209
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan'
 */
store.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return store.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::store
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2209
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan'
 */
store.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::update
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2339
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan/{layanan}'
 */
export const update = (args: { kodebooking: string | number, layanan: number | { id: number } } | [kodebooking: string | number, layanan: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

update.definition = {
    methods: ["patch"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/layanan/{layanan}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::update
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2339
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan/{layanan}'
 */
update.url = (args: { kodebooking: string | number, layanan: number | { id: number } } | [kodebooking: string | number, layanan: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                    layanan: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                                layanan: typeof args.layanan === 'object'
                ? args.layanan.id
                : args.layanan,
                }

    return update.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace('{layanan}', parsedArgs.layanan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::update
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2339
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan/{layanan}'
 */
update.patch = (args: { kodebooking: string | number, layanan: number | { id: number } } | [kodebooking: string | number, layanan: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::destroy
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2429
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan/{layanan}'
 */
export const destroy = (args: { kodebooking: string | number, layanan: number | { id: number } } | [kodebooking: string | number, layanan: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/rekam-medis/rajal/{kodebooking}/layanan/{layanan}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::destroy
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2429
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan/{layanan}'
 */
destroy.url = (args: { kodebooking: string | number, layanan: number | { id: number } } | [kodebooking: string | number, layanan: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                    layanan: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                                layanan: typeof args.layanan === 'object'
                ? args.layanan.id
                : args.layanan,
                }

    return destroy.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace('{layanan}', parsedArgs.layanan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\RekamMedis\RekamMedisRiltController::destroy
 * @see app/Http/Controllers/Rilt/RekamMedis/RekamMedisRiltController.php:2429
 * @route '/rilt/rekam-medis/rajal/{kodebooking}/layanan/{layanan}'
 */
destroy.delete = (args: { kodebooking: string | number, layanan: number | { id: number } } | [kodebooking: string | number, layanan: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const layanan = {
    index: Object.assign(index, index),
cariTindakan: Object.assign(cariTindakan, cariTindakan),
cariBmhp: Object.assign(cariBmhp, cariBmhp),
store: Object.assign(store, store),
update: Object.assign(update, update),
destroy: Object.assign(destroy, destroy),
}

export default layanan
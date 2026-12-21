import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::pendaftaran
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:23
 * @route '/rilt/igd/pendaftaran'
 */
export const pendaftaran = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pendaftaran.url(options),
    method: 'get',
})

pendaftaran.definition = {
    methods: ["get","head"],
    url: '/rilt/igd/pendaftaran',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::pendaftaran
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:23
 * @route '/rilt/igd/pendaftaran'
 */
pendaftaran.url = (options?: RouteQueryOptions) => {
    return pendaftaran.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::pendaftaran
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:23
 * @route '/rilt/igd/pendaftaran'
 */
pendaftaran.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pendaftaran.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::pendaftaran
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:23
 * @route '/rilt/igd/pendaftaran'
 */
pendaftaran.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pendaftaran.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::pendaftaranProses
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:38
 * @route '/rilt/igd/pendaftaran/proses/{kodebooking}'
 */
export const pendaftaranProses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pendaftaranProses.url(args, options),
    method: 'get',
})

pendaftaranProses.definition = {
    methods: ["get","head"],
    url: '/rilt/igd/pendaftaran/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::pendaftaranProses
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:38
 * @route '/rilt/igd/pendaftaran/proses/{kodebooking}'
 */
pendaftaranProses.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return pendaftaranProses.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::pendaftaranProses
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:38
 * @route '/rilt/igd/pendaftaran/proses/{kodebooking}'
 */
pendaftaranProses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pendaftaranProses.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::pendaftaranProses
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:38
 * @route '/rilt/igd/pendaftaran/proses/{kodebooking}'
 */
pendaftaranProses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pendaftaranProses.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::batalPendaftaran
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:55
 * @route '/rilt/igd/pendaftaran/proses/{kodebooking}/batal'
 */
export const batalPendaftaran = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batalPendaftaran.url(args, options),
    method: 'post',
})

batalPendaftaran.definition = {
    methods: ["post"],
    url: '/rilt/igd/pendaftaran/proses/{kodebooking}/batal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::batalPendaftaran
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:55
 * @route '/rilt/igd/pendaftaran/proses/{kodebooking}/batal'
 */
batalPendaftaran.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return batalPendaftaran.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::batalPendaftaran
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:55
 * @route '/rilt/igd/pendaftaran/proses/{kodebooking}/batal'
 */
batalPendaftaran.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batalPendaftaran.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::keperawatan
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:28
 * @route '/rilt/igd/keperawatan'
 */
export const keperawatan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: keperawatan.url(options),
    method: 'get',
})

keperawatan.definition = {
    methods: ["get","head"],
    url: '/rilt/igd/keperawatan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::keperawatan
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:28
 * @route '/rilt/igd/keperawatan'
 */
keperawatan.url = (options?: RouteQueryOptions) => {
    return keperawatan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::keperawatan
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:28
 * @route '/rilt/igd/keperawatan'
 */
keperawatan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: keperawatan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::keperawatan
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:28
 * @route '/rilt/igd/keperawatan'
 */
keperawatan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: keperawatan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::keperawatanProses
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:64
 * @route '/rilt/igd/keperawatan/proses/{kodebooking}'
 */
export const keperawatanProses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: keperawatanProses.url(args, options),
    method: 'get',
})

keperawatanProses.definition = {
    methods: ["get","head"],
    url: '/rilt/igd/keperawatan/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::keperawatanProses
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:64
 * @route '/rilt/igd/keperawatan/proses/{kodebooking}'
 */
keperawatanProses.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return keperawatanProses.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::keperawatanProses
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:64
 * @route '/rilt/igd/keperawatan/proses/{kodebooking}'
 */
keperawatanProses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: keperawatanProses.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::keperawatanProses
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:64
 * @route '/rilt/igd/keperawatan/proses/{kodebooking}'
 */
keperawatanProses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: keperawatanProses.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::saveKeperawatan
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:89
 * @route '/rilt/igd/keperawatan/proses/{kodebooking}'
 */
export const saveKeperawatan = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveKeperawatan.url(args, options),
    method: 'post',
})

saveKeperawatan.definition = {
    methods: ["post"],
    url: '/rilt/igd/keperawatan/proses/{kodebooking}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::saveKeperawatan
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:89
 * @route '/rilt/igd/keperawatan/proses/{kodebooking}'
 */
saveKeperawatan.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return saveKeperawatan.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::saveKeperawatan
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:89
 * @route '/rilt/igd/keperawatan/proses/{kodebooking}'
 */
saveKeperawatan.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveKeperawatan.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::bmhp
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:182
 * @route '/rilt/igd/pemakaian-bmhp'
 */
export const bmhp = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: bmhp.url(options),
    method: 'get',
})

bmhp.definition = {
    methods: ["get","head"],
    url: '/rilt/igd/pemakaian-bmhp',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::bmhp
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:182
 * @route '/rilt/igd/pemakaian-bmhp'
 */
bmhp.url = (options?: RouteQueryOptions) => {
    return bmhp.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::bmhp
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:182
 * @route '/rilt/igd/pemakaian-bmhp'
 */
bmhp.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: bmhp.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::bmhp
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:182
 * @route '/rilt/igd/pemakaian-bmhp'
 */
bmhp.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: bmhp.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::storeBmhp
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:217
 * @route '/rilt/igd/pemakaian-bmhp'
 */
export const storeBmhp = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeBmhp.url(options),
    method: 'post',
})

storeBmhp.definition = {
    methods: ["post"],
    url: '/rilt/igd/pemakaian-bmhp',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::storeBmhp
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:217
 * @route '/rilt/igd/pemakaian-bmhp'
 */
storeBmhp.url = (options?: RouteQueryOptions) => {
    return storeBmhp.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::storeBmhp
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:217
 * @route '/rilt/igd/pemakaian-bmhp'
 */
storeBmhp.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeBmhp.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::destroyBmhp
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:232
 * @route '/rilt/igd/pemakaian-bmhp/{id}'
 */
export const destroyBmhp = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyBmhp.url(args, options),
    method: 'delete',
})

destroyBmhp.definition = {
    methods: ["delete"],
    url: '/rilt/igd/pemakaian-bmhp/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::destroyBmhp
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:232
 * @route '/rilt/igd/pemakaian-bmhp/{id}'
 */
destroyBmhp.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroyBmhp.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::destroyBmhp
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:232
 * @route '/rilt/igd/pemakaian-bmhp/{id}'
 */
destroyBmhp.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyBmhp.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::pemeriksaan
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:33
 * @route '/rilt/igd/pemeriksaan'
 */
export const pemeriksaan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pemeriksaan.url(options),
    method: 'get',
})

pemeriksaan.definition = {
    methods: ["get","head"],
    url: '/rilt/igd/pemeriksaan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::pemeriksaan
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:33
 * @route '/rilt/igd/pemeriksaan'
 */
pemeriksaan.url = (options?: RouteQueryOptions) => {
    return pemeriksaan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::pemeriksaan
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:33
 * @route '/rilt/igd/pemeriksaan'
 */
pemeriksaan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pemeriksaan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::pemeriksaan
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:33
 * @route '/rilt/igd/pemeriksaan'
 */
pemeriksaan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pemeriksaan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::pemeriksaanProses
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:133
 * @route '/rilt/igd/pemeriksaan/proses/{kodebooking}'
 */
export const pemeriksaanProses = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pemeriksaanProses.url(args, options),
    method: 'get',
})

pemeriksaanProses.definition = {
    methods: ["get","head"],
    url: '/rilt/igd/pemeriksaan/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::pemeriksaanProses
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:133
 * @route '/rilt/igd/pemeriksaan/proses/{kodebooking}'
 */
pemeriksaanProses.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return pemeriksaanProses.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::pemeriksaanProses
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:133
 * @route '/rilt/igd/pemeriksaan/proses/{kodebooking}'
 */
pemeriksaanProses.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pemeriksaanProses.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::pemeriksaanProses
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:133
 * @route '/rilt/igd/pemeriksaan/proses/{kodebooking}'
 */
pemeriksaanProses.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pemeriksaanProses.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::savePemeriksaan
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:155
 * @route '/rilt/igd/pemeriksaan/proses/{kodebooking}'
 */
export const savePemeriksaan = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: savePemeriksaan.url(args, options),
    method: 'post',
})

savePemeriksaan.definition = {
    methods: ["post"],
    url: '/rilt/igd/pemeriksaan/proses/{kodebooking}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::savePemeriksaan
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:155
 * @route '/rilt/igd/pemeriksaan/proses/{kodebooking}'
 */
savePemeriksaan.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return savePemeriksaan.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Igd\IgdRiltController::savePemeriksaan
 * @see app/Http/Controllers/Rilt/Igd/IgdRiltController.php:155
 * @route '/rilt/igd/pemeriksaan/proses/{kodebooking}'
 */
savePemeriksaan.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: savePemeriksaan.url(args, options),
    method: 'post',
})
const IgdRiltController = { pendaftaran, pendaftaranProses, batalPendaftaran, keperawatan, keperawatanProses, saveKeperawatan, bmhp, storeBmhp, destroyBmhp, pemeriksaan, pemeriksaanProses, savePemeriksaan }

export default IgdRiltController
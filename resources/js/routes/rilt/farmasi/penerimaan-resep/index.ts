import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
import iterasi5b46cd from './iterasi'
import kemoterapi from './kemoterapi'
import bmhp from './bmhp'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::poll
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:580
 * @route '/rilt/farmasi/penerimaan-resep/poll'
 */
export const poll = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: poll.url(options),
    method: 'get',
})

poll.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/penerimaan-resep/poll',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::poll
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:580
 * @route '/rilt/farmasi/penerimaan-resep/poll'
 */
poll.url = (options?: RouteQueryOptions) => {
    return poll.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::poll
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:580
 * @route '/rilt/farmasi/penerimaan-resep/poll'
 */
poll.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: poll.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::poll
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:580
 * @route '/rilt/farmasi/penerimaan-resep/poll'
 */
poll.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: poll.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::iterasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1030
 * @route '/rilt/farmasi/penerimaan-resep/iterasi'
 */
export const iterasi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: iterasi.url(options),
    method: 'get',
})

iterasi.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/penerimaan-resep/iterasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::iterasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1030
 * @route '/rilt/farmasi/penerimaan-resep/iterasi'
 */
iterasi.url = (options?: RouteQueryOptions) => {
    return iterasi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::iterasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1030
 * @route '/rilt/farmasi/penerimaan-resep/iterasi'
 */
iterasi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: iterasi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::iterasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1030
 * @route '/rilt/farmasi/penerimaan-resep/iterasi'
 */
iterasi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: iterasi.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::riwayat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1134
 * @route '/rilt/farmasi/penerimaan-resep/riwayat/{norm}'
 */
export const riwayat = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: riwayat.url(args, options),
    method: 'get',
})

riwayat.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/penerimaan-resep/riwayat/{norm}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::riwayat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1134
 * @route '/rilt/farmasi/penerimaan-resep/riwayat/{norm}'
 */
riwayat.url = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { norm: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    norm: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        norm: args.norm,
                }

    return riwayat.definition.url
            .replace('{norm}', parsedArgs.norm.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::riwayat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1134
 * @route '/rilt/farmasi/penerimaan-resep/riwayat/{norm}'
 */
riwayat.get = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: riwayat.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::riwayat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1134
 * @route '/rilt/farmasi/penerimaan-resep/riwayat/{norm}'
 */
riwayat.head = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: riwayat.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::detail
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:648
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/detail'
 */
export const detail = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: detail.url(args, options),
    method: 'get',
})

detail.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/penerimaan-resep/{resep}/detail',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::detail
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:648
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/detail'
 */
detail.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { resep: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { resep: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    resep: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        resep: typeof args.resep === 'object'
                ? args.resep.id
                : args.resep,
                }

    return detail.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::detail
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:648
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/detail'
 */
detail.get = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: detail.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::detail
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:648
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/detail'
 */
detail.head = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: detail.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::proses
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1230
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/proses'
 */
export const proses = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: proses.url(args, options),
    method: 'post',
})

proses.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/{resep}/proses',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::proses
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1230
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/proses'
 */
proses.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { resep: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { resep: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    resep: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        resep: typeof args.resep === 'object'
                ? args.resep.id
                : args.resep,
                }

    return proses.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::proses
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1230
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/proses'
 */
proses.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: proses.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::terima
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:599
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/terima'
 */
export const terima = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: terima.url(args, options),
    method: 'post',
})

terima.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/{resep}/terima',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::terima
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:599
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/terima'
 */
terima.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { resep: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { resep: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    resep: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        resep: typeof args.resep === 'object'
                ? args.resep.id
                : args.resep,
                }

    return terima.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::terima
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:599
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/terima'
 */
terima.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: terima.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::serahkan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:616
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/serahkan'
 */
export const serahkan = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: serahkan.url(args, options),
    method: 'post',
})

serahkan.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/{resep}/serahkan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::serahkan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:616
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/serahkan'
 */
serahkan.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { resep: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { resep: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    resep: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        resep: typeof args.resep === 'object'
                ? args.resep.id
                : args.resep,
                }

    return serahkan.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::serahkan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:616
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/serahkan'
 */
serahkan.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: serahkan.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::panggil
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:634
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/panggil'
 */
export const panggil = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: panggil.url(args, options),
    method: 'post',
})

panggil.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/{resep}/panggil',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::panggil
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:634
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/panggil'
 */
panggil.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { resep: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { resep: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    resep: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        resep: typeof args.resep === 'object'
                ? args.resep.id
                : args.resep,
                }

    return panggil.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::panggil
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:634
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/panggil'
 */
panggil.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: panggil.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::simpanVerifikasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:732
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/simpan-verifikasi'
 */
export const simpanVerifikasi = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanVerifikasi.url(args, options),
    method: 'post',
})

simpanVerifikasi.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/{resep}/simpan-verifikasi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::simpanVerifikasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:732
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/simpan-verifikasi'
 */
simpanVerifikasi.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { resep: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { resep: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    resep: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        resep: typeof args.resep === 'object'
                ? args.resep.id
                : args.resep,
                }

    return simpanVerifikasi.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::simpanVerifikasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:732
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/simpan-verifikasi'
 */
simpanVerifikasi.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanVerifikasi.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::syncSatusehat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:907
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/sync-satusehat'
 */
export const syncSatusehat = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncSatusehat.url(args, options),
    method: 'post',
})

syncSatusehat.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/{resep}/sync-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::syncSatusehat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:907
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/sync-satusehat'
 */
syncSatusehat.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { resep: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { resep: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    resep: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        resep: typeof args.resep === 'object'
                ? args.resep.id
                : args.resep,
                }

    return syncSatusehat.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::syncSatusehat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:907
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/sync-satusehat'
 */
syncSatusehat.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncSatusehat.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariKfa
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:930
 * @route '/rilt/farmasi/penerimaan-resep/cari-kfa'
 */
export const cariKfa = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariKfa.url(options),
    method: 'get',
})

cariKfa.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/penerimaan-resep/cari-kfa',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariKfa
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:930
 * @route '/rilt/farmasi/penerimaan-resep/cari-kfa'
 */
cariKfa.url = (options?: RouteQueryOptions) => {
    return cariKfa.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariKfa
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:930
 * @route '/rilt/farmasi/penerimaan-resep/cari-kfa'
 */
cariKfa.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariKfa.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariKfa
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:930
 * @route '/rilt/farmasi/penerimaan-resep/cari-kfa'
 */
cariKfa.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariKfa.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::mappingKfa
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:998
 * @route '/rilt/farmasi/penerimaan-resep/mapping-kfa'
 */
export const mappingKfa = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: mappingKfa.url(options),
    method: 'post',
})

mappingKfa.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/mapping-kfa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::mappingKfa
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:998
 * @route '/rilt/farmasi/penerimaan-resep/mapping-kfa'
 */
mappingKfa.url = (options?: RouteQueryOptions) => {
    return mappingKfa.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::mappingKfa
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:998
 * @route '/rilt/farmasi/penerimaan-resep/mapping-kfa'
 */
mappingKfa.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: mappingKfa.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::telaah
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1241
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/telaah'
 */
export const telaah = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: telaah.url(args, options),
    method: 'post',
})

telaah.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/{resep}/telaah',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::telaah
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1241
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/telaah'
 */
telaah.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { resep: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { resep: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    resep: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        resep: typeof args.resep === 'object'
                ? args.resep.id
                : args.resep,
                }

    return telaah.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::telaah
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1241
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/telaah'
 */
telaah.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: telaah.url(args, options),
    method: 'post',
})
const penerimaanResep = {
    poll: Object.assign(poll, poll),
iterasi: Object.assign(iterasi, iterasi5b46cd),
riwayat: Object.assign(riwayat, riwayat),
detail: Object.assign(detail, detail),
proses: Object.assign(proses, proses),
terima: Object.assign(terima, terima),
serahkan: Object.assign(serahkan, serahkan),
panggil: Object.assign(panggil, panggil),
simpanVerifikasi: Object.assign(simpanVerifikasi, simpanVerifikasi),
syncSatusehat: Object.assign(syncSatusehat, syncSatusehat),
cariKfa: Object.assign(cariKfa, cariKfa),
mappingKfa: Object.assign(mappingKfa, mappingKfa),
telaah: Object.assign(telaah, telaah),
kemoterapi: Object.assign(kemoterapi, kemoterapi),
bmhp: Object.assign(bmhp, bmhp),
}

export default penerimaanResep
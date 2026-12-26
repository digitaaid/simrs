import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penerimaanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:312
 * @route '/rilt/farmasi/penerimaan-resep'
 */
export const penerimaanResep = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: penerimaanResep.url(options),
    method: 'get',
})

penerimaanResep.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/penerimaan-resep',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penerimaanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:312
 * @route '/rilt/farmasi/penerimaan-resep'
 */
penerimaanResep.url = (options?: RouteQueryOptions) => {
    return penerimaanResep.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penerimaanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:312
 * @route '/rilt/farmasi/penerimaan-resep'
 */
penerimaanResep.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: penerimaanResep.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penerimaanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:312
 * @route '/rilt/farmasi/penerimaan-resep'
 */
penerimaanResep.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: penerimaanResep.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::pollResepBaru
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:580
 * @route '/rilt/farmasi/penerimaan-resep/poll'
 */
export const pollResepBaru = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pollResepBaru.url(options),
    method: 'get',
})

pollResepBaru.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/penerimaan-resep/poll',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::pollResepBaru
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:580
 * @route '/rilt/farmasi/penerimaan-resep/poll'
 */
pollResepBaru.url = (options?: RouteQueryOptions) => {
    return pollResepBaru.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::pollResepBaru
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:580
 * @route '/rilt/farmasi/penerimaan-resep/poll'
 */
pollResepBaru.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pollResepBaru.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::pollResepBaru
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:580
 * @route '/rilt/farmasi/penerimaan-resep/poll'
 */
pollResepBaru.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pollResepBaru.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::daftarIterasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1030
 * @route '/rilt/farmasi/penerimaan-resep/iterasi'
 */
export const daftarIterasi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: daftarIterasi.url(options),
    method: 'get',
})

daftarIterasi.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/penerimaan-resep/iterasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::daftarIterasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1030
 * @route '/rilt/farmasi/penerimaan-resep/iterasi'
 */
daftarIterasi.url = (options?: RouteQueryOptions) => {
    return daftarIterasi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::daftarIterasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1030
 * @route '/rilt/farmasi/penerimaan-resep/iterasi'
 */
daftarIterasi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: daftarIterasi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::daftarIterasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1030
 * @route '/rilt/farmasi/penerimaan-resep/iterasi'
 */
daftarIterasi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: daftarIterasi.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::prosesIterasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1060
 * @route '/rilt/farmasi/penerimaan-resep/iterasi/{resep}'
 */
export const prosesIterasi = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: prosesIterasi.url(args, options),
    method: 'post',
})

prosesIterasi.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/iterasi/{resep}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::prosesIterasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1060
 * @route '/rilt/farmasi/penerimaan-resep/iterasi/{resep}'
 */
prosesIterasi.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return prosesIterasi.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::prosesIterasi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1060
 * @route '/rilt/farmasi/penerimaan-resep/iterasi/{resep}'
 */
prosesIterasi.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: prosesIterasi.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::riwayatResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1134
 * @route '/rilt/farmasi/penerimaan-resep/riwayat/{norm}'
 */
export const riwayatResep = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: riwayatResep.url(args, options),
    method: 'get',
})

riwayatResep.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/penerimaan-resep/riwayat/{norm}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::riwayatResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1134
 * @route '/rilt/farmasi/penerimaan-resep/riwayat/{norm}'
 */
riwayatResep.url = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return riwayatResep.definition.url
            .replace('{norm}', parsedArgs.norm.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::riwayatResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1134
 * @route '/rilt/farmasi/penerimaan-resep/riwayat/{norm}'
 */
riwayatResep.get = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: riwayatResep.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::riwayatResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1134
 * @route '/rilt/farmasi/penerimaan-resep/riwayat/{norm}'
 */
riwayatResep.head = (args: { norm: string | number } | [norm: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: riwayatResep.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::detailResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:648
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/detail'
 */
export const detailResep = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: detailResep.url(args, options),
    method: 'get',
})

detailResep.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/penerimaan-resep/{resep}/detail',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::detailResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:648
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/detail'
 */
detailResep.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return detailResep.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::detailResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:648
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/detail'
 */
detailResep.get = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: detailResep.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::detailResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:648
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/detail'
 */
detailResep.head = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: detailResep.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::prosesResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1230
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/proses'
 */
export const prosesResep = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: prosesResep.url(args, options),
    method: 'post',
})

prosesResep.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/{resep}/proses',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::prosesResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1230
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/proses'
 */
prosesResep.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return prosesResep.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::prosesResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1230
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/proses'
 */
prosesResep.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: prosesResep.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::terimaResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:599
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/terima'
 */
export const terimaResep = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: terimaResep.url(args, options),
    method: 'post',
})

terimaResep.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/{resep}/terima',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::terimaResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:599
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/terima'
 */
terimaResep.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return terimaResep.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::terimaResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:599
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/terima'
 */
terimaResep.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: terimaResep.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::serahkanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:616
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/serahkan'
 */
export const serahkanResep = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: serahkanResep.url(args, options),
    method: 'post',
})

serahkanResep.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/{resep}/serahkan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::serahkanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:616
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/serahkan'
 */
serahkanResep.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return serahkanResep.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::serahkanResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:616
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/serahkan'
 */
serahkanResep.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: serahkanResep.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::panggilResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:634
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/panggil'
 */
export const panggilResep = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: panggilResep.url(args, options),
    method: 'post',
})

panggilResep.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/{resep}/panggil',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::panggilResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:634
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/panggil'
 */
panggilResep.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return panggilResep.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::panggilResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:634
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/panggil'
 */
panggilResep.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: panggilResep.url(args, options),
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
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::syncSatuSehatResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:907
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/sync-satusehat'
 */
export const syncSatuSehatResep = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncSatuSehatResep.url(args, options),
    method: 'post',
})

syncSatuSehatResep.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/{resep}/sync-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::syncSatuSehatResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:907
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/sync-satusehat'
 */
syncSatuSehatResep.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return syncSatuSehatResep.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::syncSatuSehatResep
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:907
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/sync-satusehat'
 */
syncSatuSehatResep.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncSatuSehatResep.url(args, options),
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
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::simpanMappingKfa
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:998
 * @route '/rilt/farmasi/penerimaan-resep/mapping-kfa'
 */
export const simpanMappingKfa = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanMappingKfa.url(options),
    method: 'post',
})

simpanMappingKfa.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/mapping-kfa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::simpanMappingKfa
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:998
 * @route '/rilt/farmasi/penerimaan-resep/mapping-kfa'
 */
simpanMappingKfa.url = (options?: RouteQueryOptions) => {
    return simpanMappingKfa.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::simpanMappingKfa
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:998
 * @route '/rilt/farmasi/penerimaan-resep/mapping-kfa'
 */
simpanMappingKfa.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanMappingKfa.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::simpanTelaah
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1241
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/telaah'
 */
export const simpanTelaah = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanTelaah.url(args, options),
    method: 'post',
})

simpanTelaah.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/{resep}/telaah',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::simpanTelaah
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1241
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/telaah'
 */
simpanTelaah.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return simpanTelaah.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::simpanTelaah
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1241
 * @route '/rilt/farmasi/penerimaan-resep/{resep}/telaah'
 */
simpanTelaah.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanTelaah.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::aksiKemoterapi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1166
 * @route '/rilt/farmasi/penerimaan-resep/kemoterapi/{kemoterapi}/aksi'
 */
export const aksiKemoterapi = (args: { kemoterapi: number | { id: number } } | [kemoterapi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: aksiKemoterapi.url(args, options),
    method: 'post',
})

aksiKemoterapi.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/kemoterapi/{kemoterapi}/aksi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::aksiKemoterapi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1166
 * @route '/rilt/farmasi/penerimaan-resep/kemoterapi/{kemoterapi}/aksi'
 */
aksiKemoterapi.url = (args: { kemoterapi: number | { id: number } } | [kemoterapi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kemoterapi: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { kemoterapi: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    kemoterapi: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kemoterapi: typeof args.kemoterapi === 'object'
                ? args.kemoterapi.id
                : args.kemoterapi,
                }

    return aksiKemoterapi.definition.url
            .replace('{kemoterapi}', parsedArgs.kemoterapi.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::aksiKemoterapi
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1166
 * @route '/rilt/farmasi/penerimaan-resep/kemoterapi/{kemoterapi}/aksi'
 */
aksiKemoterapi.post = (args: { kemoterapi: number | { id: number } } | [kemoterapi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: aksiKemoterapi.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::syncKemoterapiSatuSehat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:921
 * @route '/rilt/farmasi/penerimaan-resep/kemoterapi/{kemoterapi}/sync-satusehat'
 */
export const syncKemoterapiSatuSehat = (args: { kemoterapi: number | { id: number } } | [kemoterapi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncKemoterapiSatuSehat.url(args, options),
    method: 'post',
})

syncKemoterapiSatuSehat.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/kemoterapi/{kemoterapi}/sync-satusehat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::syncKemoterapiSatuSehat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:921
 * @route '/rilt/farmasi/penerimaan-resep/kemoterapi/{kemoterapi}/sync-satusehat'
 */
syncKemoterapiSatuSehat.url = (args: { kemoterapi: number | { id: number } } | [kemoterapi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kemoterapi: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { kemoterapi: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    kemoterapi: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kemoterapi: typeof args.kemoterapi === 'object'
                ? args.kemoterapi.id
                : args.kemoterapi,
                }

    return syncKemoterapiSatuSehat.definition.url
            .replace('{kemoterapi}', parsedArgs.kemoterapi.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::syncKemoterapiSatuSehat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:921
 * @route '/rilt/farmasi/penerimaan-resep/kemoterapi/{kemoterapi}/sync-satusehat'
 */
syncKemoterapiSatuSehat.post = (args: { kemoterapi: number | { id: number } } | [kemoterapi: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncKemoterapiSatuSehat.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::telaahBmhp
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1202
 * @route '/rilt/farmasi/penerimaan-resep/bmhp/{layanan}/telaah'
 */
export const telaahBmhp = (args: { layanan: number | { id: number } } | [layanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: telaahBmhp.url(args, options),
    method: 'post',
})

telaahBmhp.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/penerimaan-resep/bmhp/{layanan}/telaah',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::telaahBmhp
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1202
 * @route '/rilt/farmasi/penerimaan-resep/bmhp/{layanan}/telaah'
 */
telaahBmhp.url = (args: { layanan: number | { id: number } } | [layanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { layanan: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { layanan: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    layanan: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        layanan: typeof args.layanan === 'object'
                ? args.layanan.id
                : args.layanan,
                }

    return telaahBmhp.definition.url
            .replace('{layanan}', parsedArgs.layanan.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::telaahBmhp
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1202
 * @route '/rilt/farmasi/penerimaan-resep/bmhp/{layanan}/telaah'
 */
telaahBmhp.post = (args: { layanan: number | { id: number } } | [layanan: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: telaahBmhp.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1393
 * @route '/rilt/farmasi/cari-obat'
 */
export const cariObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariObat.url(options),
    method: 'get',
})

cariObat.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/cari-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1393
 * @route '/rilt/farmasi/cari-obat'
 */
cariObat.url = (options?: RouteQueryOptions) => {
    return cariObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1393
 * @route '/rilt/farmasi/cari-obat'
 */
cariObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1393
 * @route '/rilt/farmasi/cari-obat'
 */
cariObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:38
 * @route '/rilt/apotek/penjualan_obat'
 */
export const penjualanObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: penjualanObat.url(options),
    method: 'get',
})

penjualanObat.definition = {
    methods: ["get","head"],
    url: '/rilt/apotek/penjualan_obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:38
 * @route '/rilt/apotek/penjualan_obat'
 */
penjualanObat.url = (options?: RouteQueryOptions) => {
    return penjualanObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:38
 * @route '/rilt/apotek/penjualan_obat'
 */
penjualanObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: penjualanObat.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::penjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:38
 * @route '/rilt/apotek/penjualan_obat'
 */
penjualanObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: penjualanObat.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::simpanPenjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:141
 * @route '/rilt/apotek/penjualan_obat'
 */
export const simpanPenjualanObat = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanPenjualanObat.url(options),
    method: 'post',
})

simpanPenjualanObat.definition = {
    methods: ["post"],
    url: '/rilt/apotek/penjualan_obat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::simpanPenjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:141
 * @route '/rilt/apotek/penjualan_obat'
 */
simpanPenjualanObat.url = (options?: RouteQueryOptions) => {
    return simpanPenjualanObat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::simpanPenjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:141
 * @route '/rilt/apotek/penjualan_obat'
 */
simpanPenjualanObat.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanPenjualanObat.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariPasienOtc
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:101
 * @route '/rilt/apotek/penjualan_obat/cari-pasien'
 */
export const cariPasienOtc = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariPasienOtc.url(options),
    method: 'get',
})

cariPasienOtc.definition = {
    methods: ["get","head"],
    url: '/rilt/apotek/penjualan_obat/cari-pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariPasienOtc
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:101
 * @route '/rilt/apotek/penjualan_obat/cari-pasien'
 */
cariPasienOtc.url = (options?: RouteQueryOptions) => {
    return cariPasienOtc.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariPasienOtc
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:101
 * @route '/rilt/apotek/penjualan_obat/cari-pasien'
 */
cariPasienOtc.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariPasienOtc.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::cariPasienOtc
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:101
 * @route '/rilt/apotek/penjualan_obat/cari-pasien'
 */
cariPasienOtc.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariPasienOtc.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::detailPenjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:109
 * @route '/rilt/apotek/penjualan_obat/{resep}/detail'
 */
export const detailPenjualanObat = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: detailPenjualanObat.url(args, options),
    method: 'get',
})

detailPenjualanObat.definition = {
    methods: ["get","head"],
    url: '/rilt/apotek/penjualan_obat/{resep}/detail',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::detailPenjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:109
 * @route '/rilt/apotek/penjualan_obat/{resep}/detail'
 */
detailPenjualanObat.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return detailPenjualanObat.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::detailPenjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:109
 * @route '/rilt/apotek/penjualan_obat/{resep}/detail'
 */
detailPenjualanObat.get = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: detailPenjualanObat.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::detailPenjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:109
 * @route '/rilt/apotek/penjualan_obat/{resep}/detail'
 */
detailPenjualanObat.head = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: detailPenjualanObat.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::updateStatusPenjualan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:301
 * @route '/rilt/apotek/penjualan_obat/{resep}/status'
 */
export const updateStatusPenjualan = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateStatusPenjualan.url(args, options),
    method: 'post',
})

updateStatusPenjualan.definition = {
    methods: ["post"],
    url: '/rilt/apotek/penjualan_obat/{resep}/status',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::updateStatusPenjualan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:301
 * @route '/rilt/apotek/penjualan_obat/{resep}/status'
 */
updateStatusPenjualan.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return updateStatusPenjualan.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::updateStatusPenjualan
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:301
 * @route '/rilt/apotek/penjualan_obat/{resep}/status'
 */
updateStatusPenjualan.post = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateStatusPenjualan.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::hapusPenjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:270
 * @route '/rilt/apotek/penjualan_obat/{resep}'
 */
export const hapusPenjualanObat = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: hapusPenjualanObat.url(args, options),
    method: 'delete',
})

hapusPenjualanObat.definition = {
    methods: ["delete"],
    url: '/rilt/apotek/penjualan_obat/{resep}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::hapusPenjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:270
 * @route '/rilt/apotek/penjualan_obat/{resep}'
 */
hapusPenjualanObat.url = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return hapusPenjualanObat.definition.url
            .replace('{resep}', parsedArgs.resep.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::hapusPenjualanObat
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:270
 * @route '/rilt/apotek/penjualan_obat/{resep}'
 */
hapusPenjualanObat.delete = (args: { resep: number | { id: number } } | [resep: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: hapusPenjualanObat.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::farmasiKlinis
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1285
 * @route '/rilt/farmasi/farmasi-klinis'
 */
export const farmasiKlinis = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: farmasiKlinis.url(options),
    method: 'get',
})

farmasiKlinis.definition = {
    methods: ["get","head"],
    url: '/rilt/farmasi/farmasi-klinis',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::farmasiKlinis
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1285
 * @route '/rilt/farmasi/farmasi-klinis'
 */
farmasiKlinis.url = (options?: RouteQueryOptions) => {
    return farmasiKlinis.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::farmasiKlinis
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1285
 * @route '/rilt/farmasi/farmasi-klinis'
 */
farmasiKlinis.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: farmasiKlinis.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::farmasiKlinis
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1285
 * @route '/rilt/farmasi/farmasi-klinis'
 */
farmasiKlinis.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: farmasiKlinis.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::simpanMeso
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1356
 * @route '/rilt/farmasi/farmasi-klinis/meso'
 */
export const simpanMeso = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanMeso.url(options),
    method: 'post',
})

simpanMeso.definition = {
    methods: ["post"],
    url: '/rilt/farmasi/farmasi-klinis/meso',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::simpanMeso
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1356
 * @route '/rilt/farmasi/farmasi-klinis/meso'
 */
simpanMeso.url = (options?: RouteQueryOptions) => {
    return simpanMeso.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::simpanMeso
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1356
 * @route '/rilt/farmasi/farmasi-klinis/meso'
 */
simpanMeso.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanMeso.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::hapusMeso
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1383
 * @route '/rilt/farmasi/farmasi-klinis/meso/{meso}'
 */
export const hapusMeso = (args: { meso: string | number | { id: string | number } } | [meso: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: hapusMeso.url(args, options),
    method: 'delete',
})

hapusMeso.definition = {
    methods: ["delete"],
    url: '/rilt/farmasi/farmasi-klinis/meso/{meso}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::hapusMeso
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1383
 * @route '/rilt/farmasi/farmasi-klinis/meso/{meso}'
 */
hapusMeso.url = (args: { meso: string | number | { id: string | number } } | [meso: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { meso: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { meso: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    meso: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        meso: typeof args.meso === 'object'
                ? args.meso.id
                : args.meso,
                }

    return hapusMeso.definition.url
            .replace('{meso}', parsedArgs.meso.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Farmasi\FarmasiPelayananRiltController::hapusMeso
 * @see app/Http/Controllers/Rilt/Farmasi/FarmasiPelayananRiltController.php:1383
 * @route '/rilt/farmasi/farmasi-klinis/meso/{meso}'
 */
hapusMeso.delete = (args: { meso: string | number | { id: string | number } } | [meso: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: hapusMeso.url(args, options),
    method: 'delete',
})
const FarmasiPelayananRiltController = { penerimaanResep, pollResepBaru, daftarIterasi, prosesIterasi, riwayatResep, detailResep, prosesResep, terimaResep, serahkanResep, panggilResep, simpanVerifikasi, syncSatuSehatResep, cariKfa, simpanMappingKfa, simpanTelaah, aksiKemoterapi, syncKemoterapiSatuSehat, telaahBmhp, cariObat, penjualanObat, simpanPenjualanObat, cariPasienOtc, detailPenjualanObat, updateStatusPenjualan, hapusPenjualanObat, farmasiKlinis, simpanMeso, hapusMeso }

export default FarmasiPelayananRiltController
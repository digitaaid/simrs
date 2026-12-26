import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../wayfinder'
import laporan from './laporan'
import label from './label'
import riwayat from './riwayat'
import triase from './triase'
import asesmen from './asesmen'
import berkas from './berkas'
import observasi from './observasi'
import discharge from './discharge'
import resume from './resume'
import spri from './spri'
import implementasi from './implementasi'
import grafik from './grafik'
import perintah from './perintah'
/**
* @see \App\Http\Controllers\KemoterapiController::kemoterapi
 * @see app/Http/Controllers/KemoterapiController.php:10
 * @route '/kemoterapi/print/{kode}'
 */
export const kemoterapi = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kemoterapi.url(args, options),
    method: 'get',
})

kemoterapi.definition = {
    methods: ["get","head"],
    url: '/kemoterapi/print/{kode}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\KemoterapiController::kemoterapi
 * @see app/Http/Controllers/KemoterapiController.php:10
 * @route '/kemoterapi/print/{kode}'
 */
kemoterapi.url = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kode: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kode: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kode: args.kode,
                }

    return kemoterapi.definition.url
            .replace('{kode}', parsedArgs.kode.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\KemoterapiController::kemoterapi
 * @see app/Http/Controllers/KemoterapiController.php:10
 * @route '/kemoterapi/print/{kode}'
 */
kemoterapi.get = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kemoterapi.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\KemoterapiController::kemoterapi
 * @see app/Http/Controllers/KemoterapiController.php:10
 * @route '/kemoterapi/print/{kode}'
 */
kemoterapi.head = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: kemoterapi.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\FarmasiController::resep
 * @see app/Http/Controllers/FarmasiController.php:15
 * @route '/farmasi/print_resep/{kodebooking}'
 */
export const resep = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: resep.url(args, options),
    method: 'get',
})

resep.definition = {
    methods: ["get","head"],
    url: '/farmasi/print_resep/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\FarmasiController::resep
 * @see app/Http/Controllers/FarmasiController.php:15
 * @route '/farmasi/print_resep/{kodebooking}'
 */
resep.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return resep.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\FarmasiController::resep
 * @see app/Http/Controllers/FarmasiController.php:15
 * @route '/farmasi/print_resep/{kodebooking}'
 */
resep.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: resep.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\FarmasiController::resep
 * @see app/Http/Controllers/FarmasiController.php:15
 * @route '/farmasi/print_resep/{kodebooking}'
 */
resep.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: resep.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\FarmasiController::resepfarmasi
 * @see app/Http/Controllers/FarmasiController.php:20
 * @route '/farmasi/print_resepfarmasi/{kodebooking}'
 */
export const resepfarmasi = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: resepfarmasi.url(args, options),
    method: 'get',
})

resepfarmasi.definition = {
    methods: ["get","head"],
    url: '/farmasi/print_resepfarmasi/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\FarmasiController::resepfarmasi
 * @see app/Http/Controllers/FarmasiController.php:20
 * @route '/farmasi/print_resepfarmasi/{kodebooking}'
 */
resepfarmasi.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return resepfarmasi.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\FarmasiController::resepfarmasi
 * @see app/Http/Controllers/FarmasiController.php:20
 * @route '/farmasi/print_resepfarmasi/{kodebooking}'
 */
resepfarmasi.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: resepfarmasi.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\FarmasiController::resepfarmasi
 * @see app/Http/Controllers/FarmasiController.php:20
 * @route '/farmasi/print_resepfarmasi/{kodebooking}'
 */
resepfarmasi.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: resepfarmasi.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\FarmasiController::copy_resep
 * @see app/Http/Controllers/FarmasiController.php:25
 * @route '/farmasi/print_copy_resep/{kodebooking}'
 */
export const copy_resep = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: copy_resep.url(args, options),
    method: 'get',
})

copy_resep.definition = {
    methods: ["get","head"],
    url: '/farmasi/print_copy_resep/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\FarmasiController::copy_resep
 * @see app/Http/Controllers/FarmasiController.php:25
 * @route '/farmasi/print_copy_resep/{kodebooking}'
 */
copy_resep.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return copy_resep.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\FarmasiController::copy_resep
 * @see app/Http/Controllers/FarmasiController.php:25
 * @route '/farmasi/print_copy_resep/{kodebooking}'
 */
copy_resep.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: copy_resep.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\FarmasiController::copy_resep
 * @see app/Http/Controllers/FarmasiController.php:25
 * @route '/farmasi/print_copy_resep/{kodebooking}'
 */
copy_resep.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: copy_resep.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\FarmasiController::penjualanobat
 * @see app/Http/Controllers/FarmasiController.php:144
 * @route '/apoteker/print_penjualan_obat/{kode}'
 */
export const penjualanobat = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: penjualanobat.url(args, options),
    method: 'get',
})

penjualanobat.definition = {
    methods: ["get","head"],
    url: '/apoteker/print_penjualan_obat/{kode}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\FarmasiController::penjualanobat
 * @see app/Http/Controllers/FarmasiController.php:144
 * @route '/apoteker/print_penjualan_obat/{kode}'
 */
penjualanobat.url = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kode: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kode: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kode: args.kode,
                }

    return penjualanobat.definition.url
            .replace('{kode}', parsedArgs.kode.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\FarmasiController::penjualanobat
 * @see app/Http/Controllers/FarmasiController.php:144
 * @route '/apoteker/print_penjualan_obat/{kode}'
 */
penjualanobat.get = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: penjualanobat.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\FarmasiController::penjualanobat
 * @see app/Http/Controllers/FarmasiController.php:144
 * @route '/apoteker/print_penjualan_obat/{kode}'
 */
penjualanobat.head = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: penjualanobat.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\FarmasiController::etiket
 * @see app/Http/Controllers/FarmasiController.php:157
 * @route '/farmasi/print_etiket'
 */
export const etiket = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: etiket.url(options),
    method: 'get',
})

etiket.definition = {
    methods: ["get","head"],
    url: '/farmasi/print_etiket',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\FarmasiController::etiket
 * @see app/Http/Controllers/FarmasiController.php:157
 * @route '/farmasi/print_etiket'
 */
etiket.url = (options?: RouteQueryOptions) => {
    return etiket.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\FarmasiController::etiket
 * @see app/Http/Controllers/FarmasiController.php:157
 * @route '/farmasi/print_etiket'
 */
etiket.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: etiket.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\FarmasiController::etiket
 * @see app/Http/Controllers/FarmasiController.php:157
 * @route '/farmasi/print_etiket'
 */
etiket.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: etiket.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\FarmasiController::gelang
 * @see app/Http/Controllers/FarmasiController.php:221
 * @route '/farmasi/print_gelang'
 */
export const gelang = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: gelang.url(options),
    method: 'get',
})

gelang.definition = {
    methods: ["get","head"],
    url: '/farmasi/print_gelang',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\FarmasiController::gelang
 * @see app/Http/Controllers/FarmasiController.php:221
 * @route '/farmasi/print_gelang'
 */
gelang.url = (options?: RouteQueryOptions) => {
    return gelang.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\FarmasiController::gelang
 * @see app/Http/Controllers/FarmasiController.php:221
 * @route '/farmasi/print_gelang'
 */
gelang.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: gelang.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\FarmasiController::gelang
 * @see app/Http/Controllers/FarmasiController.php:221
 * @route '/farmasi/print_gelang'
 */
gelang.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: gelang.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\KasirController::notapenjualanobat
 * @see app/Http/Controllers/KasirController.php:213
 * @route '/apoteker/print_nota_penjualanobat/{kode}'
 */
export const notapenjualanobat = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: notapenjualanobat.url(args, options),
    method: 'get',
})

notapenjualanobat.definition = {
    methods: ["get","head"],
    url: '/apoteker/print_nota_penjualanobat/{kode}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\KasirController::notapenjualanobat
 * @see app/Http/Controllers/KasirController.php:213
 * @route '/apoteker/print_nota_penjualanobat/{kode}'
 */
notapenjualanobat.url = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kode: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kode: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kode: args.kode,
                }

    return notapenjualanobat.definition.url
            .replace('{kode}', parsedArgs.kode.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\KasirController::notapenjualanobat
 * @see app/Http/Controllers/KasirController.php:213
 * @route '/apoteker/print_nota_penjualanobat/{kode}'
 */
notapenjualanobat.get = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: notapenjualanobat.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\KasirController::notapenjualanobat
 * @see app/Http/Controllers/KasirController.php:213
 * @route '/apoteker/print_nota_penjualanobat/{kode}'
 */
notapenjualanobat.head = (args: { kode: string | number } | [kode: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: notapenjualanobat.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\KasirController::notarajal
 * @see app/Http/Controllers/KasirController.php:19
 * @route '/kasir/print_notarajal/{kodebooking}'
 */
export const notarajal = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: notarajal.url(args, options),
    method: 'get',
})

notarajal.definition = {
    methods: ["get","head"],
    url: '/kasir/print_notarajal/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\KasirController::notarajal
 * @see app/Http/Controllers/KasirController.php:19
 * @route '/kasir/print_notarajal/{kodebooking}'
 */
notarajal.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return notarajal.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\KasirController::notarajal
 * @see app/Http/Controllers/KasirController.php:19
 * @route '/kasir/print_notarajal/{kodebooking}'
 */
notarajal.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: notarajal.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\KasirController::notarajal
 * @see app/Http/Controllers/KasirController.php:19
 * @route '/kasir/print_notarajal/{kodebooking}'
 */
notarajal.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: notarajal.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\KasirController::notarajalf
 * @see app/Http/Controllers/KasirController.php:24
 * @route '/kasir/print_notarajalf/{kodebooking}'
 */
export const notarajalf = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: notarajalf.url(args, options),
    method: 'get',
})

notarajalf.definition = {
    methods: ["get","head"],
    url: '/kasir/print_notarajalf/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\KasirController::notarajalf
 * @see app/Http/Controllers/KasirController.php:24
 * @route '/kasir/print_notarajalf/{kodebooking}'
 */
notarajalf.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return notarajalf.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\KasirController::notarajalf
 * @see app/Http/Controllers/KasirController.php:24
 * @route '/kasir/print_notarajalf/{kodebooking}'
 */
notarajalf.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: notarajalf.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\KasirController::notarajalf
 * @see app/Http/Controllers/KasirController.php:24
 * @route '/kasir/print_notarajalf/{kodebooking}'
 */
notarajalf.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: notarajalf.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::cpptranap
 * @see app/Http/Controllers/RekamMedisController.php:135
 * @route '/print_cpptranap'
 */
export const cpptranap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cpptranap.url(options),
    method: 'get',
})

cpptranap.definition = {
    methods: ["get","head"],
    url: '/print_cpptranap',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::cpptranap
 * @see app/Http/Controllers/RekamMedisController.php:135
 * @route '/print_cpptranap'
 */
cpptranap.url = (options?: RouteQueryOptions) => {
    return cpptranap.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::cpptranap
 * @see app/Http/Controllers/RekamMedisController.php:135
 * @route '/print_cpptranap'
 */
cpptranap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cpptranap.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::cpptranap
 * @see app/Http/Controllers/RekamMedisController.php:135
 * @route '/print_cpptranap'
 */
cpptranap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cpptranap.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::handoverranap
 * @see app/Http/Controllers/RekamMedisController.php:155
 * @route '/print_handoverranap'
 */
export const handoverranap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: handoverranap.url(options),
    method: 'get',
})

handoverranap.definition = {
    methods: ["get","head"],
    url: '/print_handoverranap',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::handoverranap
 * @see app/Http/Controllers/RekamMedisController.php:155
 * @route '/print_handoverranap'
 */
handoverranap.url = (options?: RouteQueryOptions) => {
    return handoverranap.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::handoverranap
 * @see app/Http/Controllers/RekamMedisController.php:155
 * @route '/print_handoverranap'
 */
handoverranap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: handoverranap.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::handoverranap
 * @see app/Http/Controllers/RekamMedisController.php:155
 * @route '/print_handoverranap'
 */
handoverranap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: handoverranap.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::dischargeplanningranap
 * @see app/Http/Controllers/RekamMedisController.php:173
 * @route '/print_dischargeplanningranap'
 */
export const dischargeplanningranap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dischargeplanningranap.url(options),
    method: 'get',
})

dischargeplanningranap.definition = {
    methods: ["get","head"],
    url: '/print_dischargeplanningranap',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::dischargeplanningranap
 * @see app/Http/Controllers/RekamMedisController.php:173
 * @route '/print_dischargeplanningranap'
 */
dischargeplanningranap.url = (options?: RouteQueryOptions) => {
    return dischargeplanningranap.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::dischargeplanningranap
 * @see app/Http/Controllers/RekamMedisController.php:173
 * @route '/print_dischargeplanningranap'
 */
dischargeplanningranap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dischargeplanningranap.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::dischargeplanningranap
 * @see app/Http/Controllers/RekamMedisController.php:173
 * @route '/print_dischargeplanningranap'
 */
dischargeplanningranap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dischargeplanningranap.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::resumeranap
 * @see app/Http/Controllers/RekamMedisController.php:191
 * @route '/print_resumeranap'
 */
export const resumeranap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: resumeranap.url(options),
    method: 'get',
})

resumeranap.definition = {
    methods: ["get","head"],
    url: '/print_resumeranap',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::resumeranap
 * @see app/Http/Controllers/RekamMedisController.php:191
 * @route '/print_resumeranap'
 */
resumeranap.url = (options?: RouteQueryOptions) => {
    return resumeranap.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::resumeranap
 * @see app/Http/Controllers/RekamMedisController.php:191
 * @route '/print_resumeranap'
 */
resumeranap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: resumeranap.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::resumeranap
 * @see app/Http/Controllers/RekamMedisController.php:191
 * @route '/print_resumeranap'
 */
resumeranap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: resumeranap.url(options),
    method: 'head',
})
const print = {
    laporan: Object.assign(laporan, laporan),
label: Object.assign(label, label),
riwayat: Object.assign(riwayat, riwayat),
kemoterapi: Object.assign(kemoterapi, kemoterapi),
resep: Object.assign(resep, resep),
resepfarmasi: Object.assign(resepfarmasi, resepfarmasi),
copy_resep: Object.assign(copy_resep, copy_resep),
penjualanobat: Object.assign(penjualanobat, penjualanobat),
etiket: Object.assign(etiket, etiket),
gelang: Object.assign(gelang, gelang),
notapenjualanobat: Object.assign(notapenjualanobat, notapenjualanobat),
notarajal: Object.assign(notarajal, notarajal),
notarajalf: Object.assign(notarajalf, notarajalf),
cpptranap: Object.assign(cpptranap, cpptranap),
handoverranap: Object.assign(handoverranap, handoverranap),
dischargeplanningranap: Object.assign(dischargeplanningranap, dischargeplanningranap),
resumeranap: Object.assign(resumeranap, resumeranap),
triase: Object.assign(triase, triase),
asesmen: Object.assign(asesmen, asesmen),
berkas: Object.assign(berkas, berkas),
observasi: Object.assign(observasi, observasi),
discharge: Object.assign(discharge, discharge),
resume: Object.assign(resume, resume),
spri: Object.assign(spri, spri),
implementasi: Object.assign(implementasi, implementasi),
grafik: Object.assign(grafik, grafik),
perintah: Object.assign(perintah, perintah),
}

export default print
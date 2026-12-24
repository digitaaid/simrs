import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::dashboard
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:34
 * @route '/rilt/keuangan/dashboard'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})

dashboard.definition = {
    methods: ["get","head"],
    url: '/rilt/keuangan/dashboard',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::dashboard
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:34
 * @route '/rilt/keuangan/dashboard'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::dashboard
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:34
 * @route '/rilt/keuangan/dashboard'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::dashboard
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:34
 * @route '/rilt/keuangan/dashboard'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::transaksiKasir
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:60
 * @route '/rilt/keuangan/transaksi-kasir'
 */
export const transaksiKasir = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: transaksiKasir.url(options),
    method: 'get',
})

transaksiKasir.definition = {
    methods: ["get","head"],
    url: '/rilt/keuangan/transaksi-kasir',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::transaksiKasir
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:60
 * @route '/rilt/keuangan/transaksi-kasir'
 */
transaksiKasir.url = (options?: RouteQueryOptions) => {
    return transaksiKasir.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::transaksiKasir
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:60
 * @route '/rilt/keuangan/transaksi-kasir'
 */
transaksiKasir.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: transaksiKasir.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::transaksiKasir
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:60
 * @route '/rilt/keuangan/transaksi-kasir'
 */
transaksiKasir.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: transaksiKasir.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::simpanPembayaran
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:166
 * @route '/rilt/keuangan/transaksi-kasir/bayar'
 */
export const simpanPembayaran = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanPembayaran.url(options),
    method: 'post',
})

simpanPembayaran.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/transaksi-kasir/bayar',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::simpanPembayaran
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:166
 * @route '/rilt/keuangan/transaksi-kasir/bayar'
 */
simpanPembayaran.url = (options?: RouteQueryOptions) => {
    return simpanPembayaran.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::simpanPembayaran
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:166
 * @route '/rilt/keuangan/transaksi-kasir/bayar'
 */
simpanPembayaran.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanPembayaran.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::simpanPelunasan
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:248
 * @route '/rilt/keuangan/transaksi-kasir/{pembayaran}/pelunasan'
 */
export const simpanPelunasan = (args: { pembayaran: number | { id: number } } | [pembayaran: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanPelunasan.url(args, options),
    method: 'post',
})

simpanPelunasan.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/transaksi-kasir/{pembayaran}/pelunasan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::simpanPelunasan
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:248
 * @route '/rilt/keuangan/transaksi-kasir/{pembayaran}/pelunasan'
 */
simpanPelunasan.url = (args: { pembayaran: number | { id: number } } | [pembayaran: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { pembayaran: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { pembayaran: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    pembayaran: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        pembayaran: typeof args.pembayaran === 'object'
                ? args.pembayaran.id
                : args.pembayaran,
                }

    return simpanPelunasan.definition.url
            .replace('{pembayaran}', parsedArgs.pembayaran.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::simpanPelunasan
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:248
 * @route '/rilt/keuangan/transaksi-kasir/{pembayaran}/pelunasan'
 */
simpanPelunasan.post = (args: { pembayaran: number | { id: number } } | [pembayaran: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanPelunasan.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::batalPembayaran
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:271
 * @route '/rilt/keuangan/transaksi-kasir/{pembayaran}/batal'
 */
export const batalPembayaran = (args: { pembayaran: number | { id: number } } | [pembayaran: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batalPembayaran.url(args, options),
    method: 'post',
})

batalPembayaran.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/transaksi-kasir/{pembayaran}/batal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::batalPembayaran
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:271
 * @route '/rilt/keuangan/transaksi-kasir/{pembayaran}/batal'
 */
batalPembayaran.url = (args: { pembayaran: number | { id: number } } | [pembayaran: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { pembayaran: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { pembayaran: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    pembayaran: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        pembayaran: typeof args.pembayaran === 'object'
                ? args.pembayaran.id
                : args.pembayaran,
                }

    return batalPembayaran.definition.url
            .replace('{pembayaran}', parsedArgs.pembayaran.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::batalPembayaran
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:271
 * @route '/rilt/keuangan/transaksi-kasir/{pembayaran}/batal'
 */
batalPembayaran.post = (args: { pembayaran: number | { id: number } } | [pembayaran: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batalPembayaran.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::manajemen
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:284
 * @route '/rilt/keuangan/manajemen'
 */
export const manajemen = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: manajemen.url(options),
    method: 'get',
})

manajemen.definition = {
    methods: ["get","head"],
    url: '/rilt/keuangan/manajemen',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::manajemen
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:284
 * @route '/rilt/keuangan/manajemen'
 */
manajemen.url = (options?: RouteQueryOptions) => {
    return manajemen.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::manajemen
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:284
 * @route '/rilt/keuangan/manajemen'
 */
manajemen.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: manajemen.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::manajemen
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:284
 * @route '/rilt/keuangan/manajemen'
 */
manajemen.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: manajemen.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::simpanTx
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:377
 * @route '/rilt/keuangan/manajemen/tx'
 */
export const simpanTx = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanTx.url(options),
    method: 'post',
})

simpanTx.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/manajemen/tx',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::simpanTx
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:377
 * @route '/rilt/keuangan/manajemen/tx'
 */
simpanTx.url = (options?: RouteQueryOptions) => {
    return simpanTx.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::simpanTx
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:377
 * @route '/rilt/keuangan/manajemen/tx'
 */
simpanTx.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanTx.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::batalTx
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:422
 * @route '/rilt/keuangan/manajemen/tx/{tx}/batal'
 */
export const batalTx = (args: { tx: number | { id: number } } | [tx: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batalTx.url(args, options),
    method: 'post',
})

batalTx.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/manajemen/tx/{tx}/batal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::batalTx
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:422
 * @route '/rilt/keuangan/manajemen/tx/{tx}/batal'
 */
batalTx.url = (args: { tx: number | { id: number } } | [tx: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { tx: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { tx: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    tx: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        tx: typeof args.tx === 'object'
                ? args.tx.id
                : args.tx,
                }

    return batalTx.definition.url
            .replace('{tx}', parsedArgs.tx.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::batalTx
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:422
 * @route '/rilt/keuangan/manajemen/tx/{tx}/batal'
 */
batalTx.post = (args: { tx: number | { id: number } } | [tx: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batalTx.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::simpanCoa
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:436
 * @route '/rilt/keuangan/manajemen/coa'
 */
export const simpanCoa = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanCoa.url(options),
    method: 'post',
})

simpanCoa.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/manajemen/coa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::simpanCoa
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:436
 * @route '/rilt/keuangan/manajemen/coa'
 */
simpanCoa.url = (options?: RouteQueryOptions) => {
    return simpanCoa.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::simpanCoa
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:436
 * @route '/rilt/keuangan/manajemen/coa'
 */
simpanCoa.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanCoa.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::payroll
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:471
 * @route '/rilt/keuangan/kepegawaian'
 */
export const payroll = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: payroll.url(options),
    method: 'get',
})

payroll.definition = {
    methods: ["get","head"],
    url: '/rilt/keuangan/kepegawaian',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::payroll
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:471
 * @route '/rilt/keuangan/kepegawaian'
 */
payroll.url = (options?: RouteQueryOptions) => {
    return payroll.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::payroll
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:471
 * @route '/rilt/keuangan/kepegawaian'
 */
payroll.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: payroll.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::payroll
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:471
 * @route '/rilt/keuangan/kepegawaian'
 */
payroll.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: payroll.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::generatePayroll
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:522
 * @route '/rilt/keuangan/kepegawaian/generate'
 */
export const generatePayroll = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: generatePayroll.url(options),
    method: 'post',
})

generatePayroll.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/kepegawaian/generate',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::generatePayroll
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:522
 * @route '/rilt/keuangan/kepegawaian/generate'
 */
generatePayroll.url = (options?: RouteQueryOptions) => {
    return generatePayroll.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::generatePayroll
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:522
 * @route '/rilt/keuangan/kepegawaian/generate'
 */
generatePayroll.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: generatePayroll.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::simpanSlip
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:599
 * @route '/rilt/keuangan/kepegawaian/slip'
 */
export const simpanSlip = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanSlip.url(options),
    method: 'post',
})

simpanSlip.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/kepegawaian/slip',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::simpanSlip
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:599
 * @route '/rilt/keuangan/kepegawaian/slip'
 */
simpanSlip.url = (options?: RouteQueryOptions) => {
    return simpanSlip.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::simpanSlip
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:599
 * @route '/rilt/keuangan/kepegawaian/slip'
 */
simpanSlip.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanSlip.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::setujuiSlip
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:661
 * @route '/rilt/keuangan/kepegawaian/{payroll}/setujui'
 */
export const setujuiSlip = (args: { payroll: number | { id: number } } | [payroll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: setujuiSlip.url(args, options),
    method: 'post',
})

setujuiSlip.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/kepegawaian/{payroll}/setujui',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::setujuiSlip
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:661
 * @route '/rilt/keuangan/kepegawaian/{payroll}/setujui'
 */
setujuiSlip.url = (args: { payroll: number | { id: number } } | [payroll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { payroll: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { payroll: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    payroll: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        payroll: typeof args.payroll === 'object'
                ? args.payroll.id
                : args.payroll,
                }

    return setujuiSlip.definition.url
            .replace('{payroll}', parsedArgs.payroll.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::setujuiSlip
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:661
 * @route '/rilt/keuangan/kepegawaian/{payroll}/setujui'
 */
setujuiSlip.post = (args: { payroll: number | { id: number } } | [payroll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: setujuiSlip.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::bayarSlip
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:673
 * @route '/rilt/keuangan/kepegawaian/{payroll}/bayar'
 */
export const bayarSlip = (args: { payroll: number | { id: number } } | [payroll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bayarSlip.url(args, options),
    method: 'post',
})

bayarSlip.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/kepegawaian/{payroll}/bayar',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::bayarSlip
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:673
 * @route '/rilt/keuangan/kepegawaian/{payroll}/bayar'
 */
bayarSlip.url = (args: { payroll: number | { id: number } } | [payroll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { payroll: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { payroll: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    payroll: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        payroll: typeof args.payroll === 'object'
                ? args.payroll.id
                : args.payroll,
                }

    return bayarSlip.definition.url
            .replace('{payroll}', parsedArgs.payroll.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::bayarSlip
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:673
 * @route '/rilt/keuangan/kepegawaian/{payroll}/bayar'
 */
bayarSlip.post = (args: { payroll: number | { id: number } } | [payroll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bayarSlip.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::hapusSlip
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:718
 * @route '/rilt/keuangan/kepegawaian/{payroll}'
 */
export const hapusSlip = (args: { payroll: number | { id: number } } | [payroll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: hapusSlip.url(args, options),
    method: 'delete',
})

hapusSlip.definition = {
    methods: ["delete"],
    url: '/rilt/keuangan/kepegawaian/{payroll}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::hapusSlip
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:718
 * @route '/rilt/keuangan/kepegawaian/{payroll}'
 */
hapusSlip.url = (args: { payroll: number | { id: number } } | [payroll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { payroll: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { payroll: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    payroll: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        payroll: typeof args.payroll === 'object'
                ? args.payroll.id
                : args.payroll,
                }

    return hapusSlip.definition.url
            .replace('{payroll}', parsedArgs.payroll.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::hapusSlip
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:718
 * @route '/rilt/keuangan/kepegawaian/{payroll}'
 */
hapusSlip.delete = (args: { payroll: number | { id: number } } | [payroll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: hapusSlip.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::laporan
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:731
 * @route '/rilt/keuangan/laporan'
 */
export const laporan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporan.url(options),
    method: 'get',
})

laporan.definition = {
    methods: ["get","head"],
    url: '/rilt/keuangan/laporan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::laporan
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:731
 * @route '/rilt/keuangan/laporan'
 */
laporan.url = (options?: RouteQueryOptions) => {
    return laporan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::laporan
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:731
 * @route '/rilt/keuangan/laporan'
 */
laporan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::laporan
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:731
 * @route '/rilt/keuangan/laporan'
 */
laporan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: laporan.url(options),
    method: 'head',
})
const KeuanganRiltController = { dashboard, transaksiKasir, simpanPembayaran, simpanPelunasan, batalPembayaran, manajemen, simpanTx, batalTx, simpanCoa, payroll, generatePayroll, simpanSlip, setujuiSlip, bayarSlip, hapusSlip, laporan }

export default KeuanganRiltController
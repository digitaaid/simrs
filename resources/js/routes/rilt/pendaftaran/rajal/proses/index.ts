import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::checkin
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:38
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}/checkin'
 */
export const checkin = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: checkin.url(args, options),
    method: 'post',
})

checkin.definition = {
    methods: ["post"],
    url: '/rilt/rajal/pendaftaran/proses/{kodebooking}/checkin',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::checkin
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:38
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}/checkin'
 */
checkin.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return checkin.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::checkin
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:38
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}/checkin'
 */
checkin.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: checkin.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::panggil
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:48
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}/panggil'
 */
export const panggil = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: panggil.url(args, options),
    method: 'post',
})

panggil.definition = {
    methods: ["post"],
    url: '/rilt/rajal/pendaftaran/proses/{kodebooking}/panggil',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::panggil
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:48
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}/panggil'
 */
panggil.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return panggil.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::panggil
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:48
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}/panggil'
 */
panggil.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: panggil.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::selesai
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:58
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}/selesai'
 */
export const selesai = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: selesai.url(args, options),
    method: 'post',
})

selesai.definition = {
    methods: ["post"],
    url: '/rilt/rajal/pendaftaran/proses/{kodebooking}/selesai',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::selesai
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:58
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}/selesai'
 */
selesai.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return selesai.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::selesai
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:58
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}/selesai'
 */
selesai.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: selesai.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::batal
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:74
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}/batal'
 */
export const batal = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batal.url(args, options),
    method: 'post',
})

batal.definition = {
    methods: ["post"],
    url: '/rilt/rajal/pendaftaran/proses/{kodebooking}/batal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::batal
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:74
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}/batal'
 */
batal.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return batal.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::batal
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:74
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}/batal'
 */
batal.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batal.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::simpanKunjungan
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:98
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}/simpan-kunjungan'
 */
export const simpanKunjungan = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanKunjungan.url(args, options),
    method: 'post',
})

simpanKunjungan.definition = {
    methods: ["post"],
    url: '/rilt/rajal/pendaftaran/proses/{kodebooking}/simpan-kunjungan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::simpanKunjungan
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:98
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}/simpan-kunjungan'
 */
simpanKunjungan.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return simpanKunjungan.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::simpanKunjungan
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:98
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}/simpan-kunjungan'
 */
simpanKunjungan.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanKunjungan.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::tautkanPasien
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:162
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}/tautkan-pasien'
 */
export const tautkanPasien = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: tautkanPasien.url(args, options),
    method: 'post',
})

tautkanPasien.definition = {
    methods: ["post"],
    url: '/rilt/rajal/pendaftaran/proses/{kodebooking}/tautkan-pasien',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::tautkanPasien
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:162
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}/tautkan-pasien'
 */
tautkanPasien.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return tautkanPasien.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::tautkanPasien
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:162
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}/tautkan-pasien'
 */
tautkanPasien.post = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: tautkanPasien.url(args, options),
    method: 'post',
})
const proses = {
    checkin: Object.assign(checkin, checkin),
panggil: Object.assign(panggil, panggil),
selesai: Object.assign(selesai, selesai),
batal: Object.assign(batal, batal),
simpanKunjungan: Object.assign(simpanKunjungan, simpanKunjungan),
tautkanPasien: Object.assign(tautkanPasien, tautkanPasien),
}

export default proses
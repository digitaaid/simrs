import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::show
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:27
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}'
 */
export const show = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pendaftaran/proses/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::show
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:27
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}'
 */
show.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return show.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::show
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:27
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}'
 */
show.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::show
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:27
 * @route '/rilt/rajal/pendaftaran/proses/{kodebooking}'
 */
show.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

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

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cariPasien
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:176
 * @route '/rilt/rajal/pendaftaran/api/pasien'
 */
export const cariPasien = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariPasien.url(options),
    method: 'get',
})

cariPasien.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pendaftaran/api/pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cariPasien
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:176
 * @route '/rilt/rajal/pendaftaran/api/pasien'
 */
cariPasien.url = (options?: RouteQueryOptions) => {
    return cariPasien.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cariPasien
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:176
 * @route '/rilt/rajal/pendaftaran/api/pasien'
 */
cariPasien.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariPasien.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cariPasien
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:176
 * @route '/rilt/rajal/pendaftaran/api/pasien'
 */
cariPasien.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariPasien.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::simpanPasienBaru
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:200
 * @route '/rilt/rajal/pendaftaran/api/pasien'
 */
export const simpanPasienBaru = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanPasienBaru.url(options),
    method: 'post',
})

simpanPasienBaru.definition = {
    methods: ["post"],
    url: '/rilt/rajal/pendaftaran/api/pasien',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::simpanPasienBaru
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:200
 * @route '/rilt/rajal/pendaftaran/api/pasien'
 */
simpanPasienBaru.url = (options?: RouteQueryOptions) => {
    return simpanPasienBaru.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::simpanPasienBaru
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:200
 * @route '/rilt/rajal/pendaftaran/api/pasien'
 */
simpanPasienBaru.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: simpanPasienBaru.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cekJadwalKuota
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:252
 * @route '/rilt/rajal/pendaftaran/api/jadwal-kuota'
 */
export const cekJadwalKuota = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cekJadwalKuota.url(options),
    method: 'get',
})

cekJadwalKuota.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pendaftaran/api/jadwal-kuota',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cekJadwalKuota
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:252
 * @route '/rilt/rajal/pendaftaran/api/jadwal-kuota'
 */
cekJadwalKuota.url = (options?: RouteQueryOptions) => {
    return cekJadwalKuota.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cekJadwalKuota
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:252
 * @route '/rilt/rajal/pendaftaran/api/jadwal-kuota'
 */
cekJadwalKuota.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cekJadwalKuota.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cekJadwalKuota
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:252
 * @route '/rilt/rajal/pendaftaran/api/jadwal-kuota'
 */
cekJadwalKuota.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cekJadwalKuota.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cariDiagnosa
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:271
 * @route '/rilt/rajal/pendaftaran/api/diagnosa'
 */
export const cariDiagnosa = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariDiagnosa.url(options),
    method: 'get',
})

cariDiagnosa.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pendaftaran/api/diagnosa',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cariDiagnosa
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:271
 * @route '/rilt/rajal/pendaftaran/api/diagnosa'
 */
cariDiagnosa.url = (options?: RouteQueryOptions) => {
    return cariDiagnosa.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cariDiagnosa
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:271
 * @route '/rilt/rajal/pendaftaran/api/diagnosa'
 */
cariDiagnosa.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariDiagnosa.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cariDiagnosa
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:271
 * @route '/rilt/rajal/pendaftaran/api/diagnosa'
 */
cariDiagnosa.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariDiagnosa.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cariRujukan
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:300
 * @route '/rilt/rajal/pendaftaran/api/rujukan'
 */
export const cariRujukan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariRujukan.url(options),
    method: 'get',
})

cariRujukan.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pendaftaran/api/rujukan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cariRujukan
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:300
 * @route '/rilt/rajal/pendaftaran/api/rujukan'
 */
cariRujukan.url = (options?: RouteQueryOptions) => {
    return cariRujukan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cariRujukan
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:300
 * @route '/rilt/rajal/pendaftaran/api/rujukan'
 */
cariRujukan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariRujukan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cariRujukan
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:300
 * @route '/rilt/rajal/pendaftaran/api/rujukan'
 */
cariRujukan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariRujukan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cariSuratKontrol
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:343
 * @route '/rilt/rajal/pendaftaran/api/surat-kontrol'
 */
export const cariSuratKontrol = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariSuratKontrol.url(options),
    method: 'get',
})

cariSuratKontrol.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pendaftaran/api/surat-kontrol',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cariSuratKontrol
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:343
 * @route '/rilt/rajal/pendaftaran/api/surat-kontrol'
 */
cariSuratKontrol.url = (options?: RouteQueryOptions) => {
    return cariSuratKontrol.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cariSuratKontrol
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:343
 * @route '/rilt/rajal/pendaftaran/api/surat-kontrol'
 */
cariSuratKontrol.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariSuratKontrol.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cariSuratKontrol
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:343
 * @route '/rilt/rajal/pendaftaran/api/surat-kontrol'
 */
cariSuratKontrol.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariSuratKontrol.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cekPesertaBpjs
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:389
 * @route '/rilt/rajal/pendaftaran/api/peserta-bpjs'
 */
export const cekPesertaBpjs = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cekPesertaBpjs.url(options),
    method: 'get',
})

cekPesertaBpjs.definition = {
    methods: ["get","head"],
    url: '/rilt/rajal/pendaftaran/api/peserta-bpjs',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cekPesertaBpjs
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:389
 * @route '/rilt/rajal/pendaftaran/api/peserta-bpjs'
 */
cekPesertaBpjs.url = (options?: RouteQueryOptions) => {
    return cekPesertaBpjs.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cekPesertaBpjs
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:389
 * @route '/rilt/rajal/pendaftaran/api/peserta-bpjs'
 */
cekPesertaBpjs.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cekPesertaBpjs.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\PendaftaranRajalProsesController::cekPesertaBpjs
 * @see app/Http/Controllers/Rilt/PendaftaranRajalProsesController.php:389
 * @route '/rilt/rajal/pendaftaran/api/peserta-bpjs'
 */
cekPesertaBpjs.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cekPesertaBpjs.url(options),
    method: 'head',
})
const PendaftaranRajalProsesController = { show, checkin, panggil, selesai, batal, simpanKunjungan, tautkanPasien, cariPasien, simpanPasienBaru, cekJadwalKuota, cariDiagnosa, cariRujukan, cariSuratKontrol, cekPesertaBpjs }

export default PendaftaranRajalProsesController
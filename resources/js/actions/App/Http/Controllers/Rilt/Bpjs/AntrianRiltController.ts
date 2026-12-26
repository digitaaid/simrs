import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults, validateParameters } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPoliklinik
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:37
 * @route '/bpjs/antrian/refpoliklinik'
 */
export const refPoliklinik = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refPoliklinik.url(options),
    method: 'get',
})

refPoliklinik.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/refpoliklinik',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPoliklinik
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:37
 * @route '/bpjs/antrian/refpoliklinik'
 */
refPoliklinik.url = (options?: RouteQueryOptions) => {
    return refPoliklinik.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPoliklinik
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:37
 * @route '/bpjs/antrian/refpoliklinik'
 */
refPoliklinik.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refPoliklinik.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPoliklinik
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:37
 * @route '/bpjs/antrian/refpoliklinik'
 */
refPoliklinik.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refPoliklinik.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:53
 * @route '/bpjs/antrian/refdokter'
 */
export const refDokter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refDokter.url(options),
    method: 'get',
})

refDokter.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/refdokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:53
 * @route '/bpjs/antrian/refdokter'
 */
refDokter.url = (options?: RouteQueryOptions) => {
    return refDokter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:53
 * @route '/bpjs/antrian/refdokter'
 */
refDokter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refDokter.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:53
 * @route '/bpjs/antrian/refdokter'
 */
refDokter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refDokter.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refJadwalDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:69
 * @route '/bpjs/antrian/refjadwaldokter'
 */
export const refJadwalDokter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refJadwalDokter.url(options),
    method: 'get',
})

refJadwalDokter.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/refjadwaldokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refJadwalDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:69
 * @route '/bpjs/antrian/refjadwaldokter'
 */
refJadwalDokter.url = (options?: RouteQueryOptions) => {
    return refJadwalDokter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refJadwalDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:69
 * @route '/bpjs/antrian/refjadwaldokter'
 */
refJadwalDokter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refJadwalDokter.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refJadwalDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:69
 * @route '/bpjs/antrian/refjadwaldokter'
 */
refJadwalDokter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refJadwalDokter.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::updateJadwalDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:797
 * @route '/bpjs/antrian/refjadwaldokter/update'
 */
export const updateJadwalDokter = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateJadwalDokter.url(options),
    method: 'post',
})

updateJadwalDokter.definition = {
    methods: ["post"],
    url: '/bpjs/antrian/refjadwaldokter/update',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::updateJadwalDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:797
 * @route '/bpjs/antrian/refjadwaldokter/update'
 */
updateJadwalDokter.url = (options?: RouteQueryOptions) => {
    return updateJadwalDokter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::updateJadwalDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:797
 * @route '/bpjs/antrian/refjadwaldokter/update'
 */
updateJadwalDokter.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateJadwalDokter.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPoliklinikFingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:104
 * @route '/bpjs/antrian/refpoliklinik-fingerprint'
 */
export const refPoliklinikFingerprint = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refPoliklinikFingerprint.url(options),
    method: 'get',
})

refPoliklinikFingerprint.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/refpoliklinik-fingerprint',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPoliklinikFingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:104
 * @route '/bpjs/antrian/refpoliklinik-fingerprint'
 */
refPoliklinikFingerprint.url = (options?: RouteQueryOptions) => {
    return refPoliklinikFingerprint.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPoliklinikFingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:104
 * @route '/bpjs/antrian/refpoliklinik-fingerprint'
 */
refPoliklinikFingerprint.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refPoliklinikFingerprint.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPoliklinikFingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:104
 * @route '/bpjs/antrian/refpoliklinik-fingerprint'
 */
refPoliklinikFingerprint.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refPoliklinikFingerprint.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPesertaFingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:124
 * @route '/bpjs/antrian/refpeserta-fingerprint'
 */
export const refPesertaFingerprint = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refPesertaFingerprint.url(options),
    method: 'get',
})

refPesertaFingerprint.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/refpeserta-fingerprint',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPesertaFingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:124
 * @route '/bpjs/antrian/refpeserta-fingerprint'
 */
refPesertaFingerprint.url = (options?: RouteQueryOptions) => {
    return refPesertaFingerprint.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPesertaFingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:124
 * @route '/bpjs/antrian/refpeserta-fingerprint'
 */
refPesertaFingerprint.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refPesertaFingerprint.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPesertaFingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:124
 * @route '/bpjs/antrian/refpeserta-fingerprint'
 */
refPesertaFingerprint.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refPesertaFingerprint.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::listTaskid
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:162
 * @route '/bpjs/antrian/listtaskid'
 */
export const listTaskid = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: listTaskid.url(options),
    method: 'get',
})

listTaskid.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/listtaskid',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::listTaskid
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:162
 * @route '/bpjs/antrian/listtaskid'
 */
listTaskid.url = (options?: RouteQueryOptions) => {
    return listTaskid.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::listTaskid
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:162
 * @route '/bpjs/antrian/listtaskid'
 */
listTaskid.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: listTaskid.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::listTaskid
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:162
 * @route '/bpjs/antrian/listtaskid'
 */
listTaskid.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: listTaskid.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::kirimTaskid
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:860
 * @route '/bpjs/antrian/listtaskid/kirim'
 */
export const kirimTaskid = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: kirimTaskid.url(options),
    method: 'post',
})

kirimTaskid.definition = {
    methods: ["post"],
    url: '/bpjs/antrian/listtaskid/kirim',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::kirimTaskid
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:860
 * @route '/bpjs/antrian/listtaskid/kirim'
 */
kirimTaskid.url = (options?: RouteQueryOptions) => {
    return kirimTaskid.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::kirimTaskid
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:860
 * @route '/bpjs/antrian/listtaskid/kirim'
 */
kirimTaskid.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: kirimTaskid.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::batalAntrean
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:951
 * @route '/bpjs/antrian/batal'
 */
export const batalAntrean = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batalAntrean.url(options),
    method: 'post',
})

batalAntrean.definition = {
    methods: ["post"],
    url: '/bpjs/antrian/batal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::batalAntrean
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:951
 * @route '/bpjs/antrian/batal'
 */
batalAntrean.url = (options?: RouteQueryOptions) => {
    return batalAntrean.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::batalAntrean
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:951
 * @route '/bpjs/antrian/batal'
 */
batalAntrean.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batalAntrean.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardTanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:215
 * @route '/bpjs/antrian/dashboardtanggal'
 */
export const dashboardTanggal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboardTanggal.url(options),
    method: 'get',
})

dashboardTanggal.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/dashboardtanggal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardTanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:215
 * @route '/bpjs/antrian/dashboardtanggal'
 */
dashboardTanggal.url = (options?: RouteQueryOptions) => {
    return dashboardTanggal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardTanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:215
 * @route '/bpjs/antrian/dashboardtanggal'
 */
dashboardTanggal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboardTanggal.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardTanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:215
 * @route '/bpjs/antrian/dashboardtanggal'
 */
dashboardTanggal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboardTanggal.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardBulan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:250
 * @route '/bpjs/antrian/dashboardbulan'
 */
export const dashboardBulan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboardBulan.url(options),
    method: 'get',
})

dashboardBulan.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/dashboardbulan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardBulan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:250
 * @route '/bpjs/antrian/dashboardbulan'
 */
dashboardBulan.url = (options?: RouteQueryOptions) => {
    return dashboardBulan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardBulan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:250
 * @route '/bpjs/antrian/dashboardbulan'
 */
dashboardBulan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboardBulan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardBulan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:250
 * @route '/bpjs/antrian/dashboardbulan'
 */
dashboardBulan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboardBulan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanTanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:287
 * @route '/bpjs/antrian/antreantanggal'
 */
export const antreanTanggal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanTanggal.url(options),
    method: 'get',
})

antreanTanggal.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/antreantanggal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanTanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:287
 * @route '/bpjs/antrian/antreantanggal'
 */
antreanTanggal.url = (options?: RouteQueryOptions) => {
    return antreanTanggal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanTanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:287
 * @route '/bpjs/antrian/antreantanggal'
 */
antreanTanggal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanTanggal.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanTanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:287
 * @route '/bpjs/antrian/antreantanggal'
 */
antreanTanggal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: antreanTanggal.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanKodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:320
 * @route '/bpjs/antrian/antreankodebooking/{kodebooking?}'
 */
export const antreanKodebooking = (args?: { kodebooking?: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanKodebooking.url(args, options),
    method: 'get',
})

antreanKodebooking.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/antreankodebooking/{kodebooking?}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanKodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:320
 * @route '/bpjs/antrian/antreankodebooking/{kodebooking?}'
 */
antreanKodebooking.url = (args?: { kodebooking?: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    validateParameters(args, [
            "kodebooking",
        ])

    const parsedArgs = {
                        kodebooking: args?.kodebooking,
                }

    return antreanKodebooking.definition.url
            .replace('{kodebooking?}', parsedArgs.kodebooking?.toString() ?? '')
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanKodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:320
 * @route '/bpjs/antrian/antreankodebooking/{kodebooking?}'
 */
antreanKodebooking.get = (args?: { kodebooking?: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanKodebooking.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanKodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:320
 * @route '/bpjs/antrian/antreankodebooking/{kodebooking?}'
 */
antreanKodebooking.head = (args?: { kodebooking?: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: antreanKodebooking.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanBelumLayani
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:360
 * @route '/bpjs/antrian/antreanbelumlayani'
 */
export const antreanBelumLayani = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanBelumLayani.url(options),
    method: 'get',
})

antreanBelumLayani.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/antreanbelumlayani',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanBelumLayani
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:360
 * @route '/bpjs/antrian/antreanbelumlayani'
 */
antreanBelumLayani.url = (options?: RouteQueryOptions) => {
    return antreanBelumLayani.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanBelumLayani
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:360
 * @route '/bpjs/antrian/antreanbelumlayani'
 */
antreanBelumLayani.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanBelumLayani.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanBelumLayani
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:360
 * @route '/bpjs/antrian/antreanbelumlayani'
 */
antreanBelumLayani.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: antreanBelumLayani.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:389
 * @route '/bpjs/antrian/antreandokter'
 */
export const antreanDokter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanDokter.url(options),
    method: 'get',
})

antreanDokter.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/antreandokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:389
 * @route '/bpjs/antrian/antreandokter'
 */
antreanDokter.url = (options?: RouteQueryOptions) => {
    return antreanDokter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:389
 * @route '/bpjs/antrian/antreandokter'
 */
antreanDokter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanDokter.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:389
 * @route '/bpjs/antrian/antreandokter'
 */
antreanDokter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: antreanDokter.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::detailKodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:465
 * @route '/bpjs/antrian/detail-kodebooking'
 */
export const detailKodebooking = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: detailKodebooking.url(options),
    method: 'post',
})

detailKodebooking.definition = {
    methods: ["post"],
    url: '/bpjs/antrian/detail-kodebooking',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::detailKodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:465
 * @route '/bpjs/antrian/detail-kodebooking'
 */
detailKodebooking.url = (options?: RouteQueryOptions) => {
    return detailKodebooking.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::detailKodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:465
 * @route '/bpjs/antrian/detail-kodebooking'
 */
detailKodebooking.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: detailKodebooking.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:503
 * @route '/bpjs/antrian/pengaturan'
 */
export const pengaturan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengaturan.url(options),
    method: 'get',
})

pengaturan.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/pengaturan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:503
 * @route '/bpjs/antrian/pengaturan'
 */
pengaturan.url = (options?: RouteQueryOptions) => {
    return pengaturan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:503
 * @route '/bpjs/antrian/pengaturan'
 */
pengaturan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengaturan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:503
 * @route '/bpjs/antrian/pengaturan'
 */
pengaturan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pengaturan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:534
 * @route '/bpjs/antrian/pengaturan'
 */
export const updatePengaturan = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePengaturan.url(options),
    method: 'post',
})

updatePengaturan.definition = {
    methods: ["post"],
    url: '/bpjs/antrian/pengaturan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:534
 * @route '/bpjs/antrian/pengaturan'
 */
updatePengaturan.url = (options?: RouteQueryOptions) => {
    return updatePengaturan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:534
 * @route '/bpjs/antrian/pengaturan'
 */
updatePengaturan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePengaturan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:634
 * @route '/bpjs/antrian/pengaturan/test-koneksi'
 */
export const testKoneksi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

testKoneksi.definition = {
    methods: ["post"],
    url: '/bpjs/antrian/pengaturan/test-koneksi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:634
 * @route '/bpjs/antrian/pengaturan/test-koneksi'
 */
testKoneksi.url = (options?: RouteQueryOptions) => {
    return testKoneksi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:634
 * @route '/bpjs/antrian/pengaturan/test-koneksi'
 */
testKoneksi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::logAksesKredensial
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:657
 * @route '/bpjs/antrian/pengaturan/log-kredensial'
 */
export const logAksesKredensial = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logAksesKredensial.url(options),
    method: 'post',
})

logAksesKredensial.definition = {
    methods: ["post"],
    url: '/bpjs/antrian/pengaturan/log-kredensial',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::logAksesKredensial
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:657
 * @route '/bpjs/antrian/pengaturan/log-kredensial'
 */
logAksesKredensial.url = (options?: RouteQueryOptions) => {
    return logAksesKredensial.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::logAksesKredensial
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:657
 * @route '/bpjs/antrian/pengaturan/log-kredensial'
 */
logAksesKredensial.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logAksesKredensial.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::revealKredensial
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:575
 * @route '/bpjs/antrian/pengaturan/reveal-kredensial'
 */
export const revealKredensial = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: revealKredensial.url(options),
    method: 'post',
})

revealKredensial.definition = {
    methods: ["post"],
    url: '/bpjs/antrian/pengaturan/reveal-kredensial',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::revealKredensial
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:575
 * @route '/bpjs/antrian/pengaturan/reveal-kredensial'
 */
revealKredensial.url = (options?: RouteQueryOptions) => {
    return revealKredensial.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::revealKredensial
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:575
 * @route '/bpjs/antrian/pengaturan/reveal-kredensial'
 */
revealKredensial.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: revealKredensial.url(options),
    method: 'post',
})
const AntrianRiltController = { refPoliklinik, refDokter, refJadwalDokter, updateJadwalDokter, refPoliklinikFingerprint, refPesertaFingerprint, listTaskid, kirimTaskid, batalAntrean, dashboardTanggal, dashboardBulan, antreanTanggal, antreanKodebooking, antreanBelumLayani, antreanDokter, detailKodebooking, pengaturan, updatePengaturan, testKoneksi, logAksesKredensial, revealKredensial }

export default AntrianRiltController
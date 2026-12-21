import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults, validateParameters } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPoliklinik
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:33
 * @route '/rilt/bpjs/antrian/refpoliklinik'
 */
export const refPoliklinik = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refPoliklinik.url(options),
    method: 'get',
})

refPoliklinik.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/refpoliklinik',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPoliklinik
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:33
 * @route '/rilt/bpjs/antrian/refpoliklinik'
 */
refPoliklinik.url = (options?: RouteQueryOptions) => {
    return refPoliklinik.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPoliklinik
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:33
 * @route '/rilt/bpjs/antrian/refpoliklinik'
 */
refPoliklinik.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refPoliklinik.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPoliklinik
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:33
 * @route '/rilt/bpjs/antrian/refpoliklinik'
 */
refPoliklinik.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refPoliklinik.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:49
 * @route '/rilt/bpjs/antrian/refdokter'
 */
export const refDokter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refDokter.url(options),
    method: 'get',
})

refDokter.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/refdokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:49
 * @route '/rilt/bpjs/antrian/refdokter'
 */
refDokter.url = (options?: RouteQueryOptions) => {
    return refDokter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:49
 * @route '/rilt/bpjs/antrian/refdokter'
 */
refDokter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refDokter.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:49
 * @route '/rilt/bpjs/antrian/refdokter'
 */
refDokter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refDokter.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refJadwalDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:83
 * @route '/rilt/bpjs/antrian/refjadwaldokter'
 */
export const refJadwalDokter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refJadwalDokter.url(options),
    method: 'get',
})

refJadwalDokter.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/refjadwaldokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refJadwalDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:83
 * @route '/rilt/bpjs/antrian/refjadwaldokter'
 */
refJadwalDokter.url = (options?: RouteQueryOptions) => {
    return refJadwalDokter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refJadwalDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:83
 * @route '/rilt/bpjs/antrian/refjadwaldokter'
 */
refJadwalDokter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refJadwalDokter.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refJadwalDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:83
 * @route '/rilt/bpjs/antrian/refjadwaldokter'
 */
refJadwalDokter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refJadwalDokter.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPoliklinikFingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:118
 * @route '/rilt/bpjs/antrian/refpoliklinik-fingerprint'
 */
export const refPoliklinikFingerprint = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refPoliklinikFingerprint.url(options),
    method: 'get',
})

refPoliklinikFingerprint.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/refpoliklinik-fingerprint',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPoliklinikFingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:118
 * @route '/rilt/bpjs/antrian/refpoliklinik-fingerprint'
 */
refPoliklinikFingerprint.url = (options?: RouteQueryOptions) => {
    return refPoliklinikFingerprint.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPoliklinikFingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:118
 * @route '/rilt/bpjs/antrian/refpoliklinik-fingerprint'
 */
refPoliklinikFingerprint.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refPoliklinikFingerprint.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPoliklinikFingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:118
 * @route '/rilt/bpjs/antrian/refpoliklinik-fingerprint'
 */
refPoliklinikFingerprint.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refPoliklinikFingerprint.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPesertaFingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:152
 * @route '/rilt/bpjs/antrian/refpeserta-fingerprint'
 */
export const refPesertaFingerprint = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refPesertaFingerprint.url(options),
    method: 'get',
})

refPesertaFingerprint.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/refpeserta-fingerprint',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPesertaFingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:152
 * @route '/rilt/bpjs/antrian/refpeserta-fingerprint'
 */
refPesertaFingerprint.url = (options?: RouteQueryOptions) => {
    return refPesertaFingerprint.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPesertaFingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:152
 * @route '/rilt/bpjs/antrian/refpeserta-fingerprint'
 */
refPesertaFingerprint.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refPesertaFingerprint.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refPesertaFingerprint
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:152
 * @route '/rilt/bpjs/antrian/refpeserta-fingerprint'
 */
refPesertaFingerprint.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refPesertaFingerprint.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::listTaskid
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:194
 * @route '/rilt/bpjs/antrian/listtaskid'
 */
export const listTaskid = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: listTaskid.url(options),
    method: 'get',
})

listTaskid.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/listtaskid',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::listTaskid
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:194
 * @route '/rilt/bpjs/antrian/listtaskid'
 */
listTaskid.url = (options?: RouteQueryOptions) => {
    return listTaskid.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::listTaskid
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:194
 * @route '/rilt/bpjs/antrian/listtaskid'
 */
listTaskid.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: listTaskid.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::listTaskid
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:194
 * @route '/rilt/bpjs/antrian/listtaskid'
 */
listTaskid.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: listTaskid.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardTanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:248
 * @route '/rilt/bpjs/antrian/dashboardtanggal'
 */
export const dashboardTanggal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboardTanggal.url(options),
    method: 'get',
})

dashboardTanggal.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/dashboardtanggal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardTanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:248
 * @route '/rilt/bpjs/antrian/dashboardtanggal'
 */
dashboardTanggal.url = (options?: RouteQueryOptions) => {
    return dashboardTanggal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardTanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:248
 * @route '/rilt/bpjs/antrian/dashboardtanggal'
 */
dashboardTanggal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboardTanggal.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardTanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:248
 * @route '/rilt/bpjs/antrian/dashboardtanggal'
 */
dashboardTanggal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboardTanggal.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardBulan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:283
 * @route '/rilt/bpjs/antrian/dashboardbulan'
 */
export const dashboardBulan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboardBulan.url(options),
    method: 'get',
})

dashboardBulan.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/dashboardbulan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardBulan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:283
 * @route '/rilt/bpjs/antrian/dashboardbulan'
 */
dashboardBulan.url = (options?: RouteQueryOptions) => {
    return dashboardBulan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardBulan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:283
 * @route '/rilt/bpjs/antrian/dashboardbulan'
 */
dashboardBulan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboardBulan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardBulan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:283
 * @route '/rilt/bpjs/antrian/dashboardbulan'
 */
dashboardBulan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboardBulan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanTanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:320
 * @route '/rilt/bpjs/antrian/antreantanggal'
 */
export const antreanTanggal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanTanggal.url(options),
    method: 'get',
})

antreanTanggal.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/antreantanggal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanTanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:320
 * @route '/rilt/bpjs/antrian/antreantanggal'
 */
antreanTanggal.url = (options?: RouteQueryOptions) => {
    return antreanTanggal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanTanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:320
 * @route '/rilt/bpjs/antrian/antreantanggal'
 */
antreanTanggal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanTanggal.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanTanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:320
 * @route '/rilt/bpjs/antrian/antreantanggal'
 */
antreanTanggal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: antreanTanggal.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanKodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:348
 * @route '/rilt/bpjs/antrian/antreankodebooking/{kodebooking?}'
 */
export const antreanKodebooking = (args?: { kodebooking?: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanKodebooking.url(args, options),
    method: 'get',
})

antreanKodebooking.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/antreankodebooking/{kodebooking?}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanKodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:348
 * @route '/rilt/bpjs/antrian/antreankodebooking/{kodebooking?}'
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
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:348
 * @route '/rilt/bpjs/antrian/antreankodebooking/{kodebooking?}'
 */
antreanKodebooking.get = (args?: { kodebooking?: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanKodebooking.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanKodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:348
 * @route '/rilt/bpjs/antrian/antreankodebooking/{kodebooking?}'
 */
antreanKodebooking.head = (args?: { kodebooking?: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: antreanKodebooking.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanBelumLayani
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:383
 * @route '/rilt/bpjs/antrian/antreanbelumlayani'
 */
export const antreanBelumLayani = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanBelumLayani.url(options),
    method: 'get',
})

antreanBelumLayani.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/antreanbelumlayani',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanBelumLayani
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:383
 * @route '/rilt/bpjs/antrian/antreanbelumlayani'
 */
antreanBelumLayani.url = (options?: RouteQueryOptions) => {
    return antreanBelumLayani.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanBelumLayani
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:383
 * @route '/rilt/bpjs/antrian/antreanbelumlayani'
 */
antreanBelumLayani.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanBelumLayani.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanBelumLayani
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:383
 * @route '/rilt/bpjs/antrian/antreanbelumlayani'
 */
antreanBelumLayani.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: antreanBelumLayani.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:407
 * @route '/rilt/bpjs/antrian/antreandokter'
 */
export const antreanDokter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanDokter.url(options),
    method: 'get',
})

antreanDokter.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/antreandokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:407
 * @route '/rilt/bpjs/antrian/antreandokter'
 */
antreanDokter.url = (options?: RouteQueryOptions) => {
    return antreanDokter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:407
 * @route '/rilt/bpjs/antrian/antreandokter'
 */
antreanDokter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanDokter.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanDokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:407
 * @route '/rilt/bpjs/antrian/antreandokter'
 */
antreanDokter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: antreanDokter.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::detailKodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:449
 * @route '/rilt/bpjs/antrian/detail-kodebooking'
 */
export const detailKodebooking = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: detailKodebooking.url(options),
    method: 'post',
})

detailKodebooking.definition = {
    methods: ["post"],
    url: '/rilt/bpjs/antrian/detail-kodebooking',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::detailKodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:449
 * @route '/rilt/bpjs/antrian/detail-kodebooking'
 */
detailKodebooking.url = (options?: RouteQueryOptions) => {
    return detailKodebooking.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::detailKodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:449
 * @route '/rilt/bpjs/antrian/detail-kodebooking'
 */
detailKodebooking.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: detailKodebooking.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:478
 * @route '/rilt/bpjs/antrian/pengaturan'
 */
export const pengaturan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengaturan.url(options),
    method: 'get',
})

pengaturan.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/pengaturan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:478
 * @route '/rilt/bpjs/antrian/pengaturan'
 */
pengaturan.url = (options?: RouteQueryOptions) => {
    return pengaturan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:478
 * @route '/rilt/bpjs/antrian/pengaturan'
 */
pengaturan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengaturan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::pengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:478
 * @route '/rilt/bpjs/antrian/pengaturan'
 */
pengaturan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pengaturan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:497
 * @route '/rilt/bpjs/antrian/pengaturan'
 */
export const updatePengaturan = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePengaturan.url(options),
    method: 'post',
})

updatePengaturan.definition = {
    methods: ["post"],
    url: '/rilt/bpjs/antrian/pengaturan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:497
 * @route '/rilt/bpjs/antrian/pengaturan'
 */
updatePengaturan.url = (options?: RouteQueryOptions) => {
    return updatePengaturan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::updatePengaturan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:497
 * @route '/rilt/bpjs/antrian/pengaturan'
 */
updatePengaturan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePengaturan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:531
 * @route '/rilt/bpjs/antrian/pengaturan/test-koneksi'
 */
export const testKoneksi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

testKoneksi.definition = {
    methods: ["post"],
    url: '/rilt/bpjs/antrian/pengaturan/test-koneksi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:531
 * @route '/rilt/bpjs/antrian/pengaturan/test-koneksi'
 */
testKoneksi.url = (options?: RouteQueryOptions) => {
    return testKoneksi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::testKoneksi
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:531
 * @route '/rilt/bpjs/antrian/pengaturan/test-koneksi'
 */
testKoneksi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})
const AntrianRiltController = { refPoliklinik, refDokter, refJadwalDokter, refPoliklinikFingerprint, refPesertaFingerprint, listTaskid, dashboardTanggal, dashboardBulan, antreanTanggal, antreanKodebooking, antreanBelumLayani, antreanDokter, detailKodebooking, pengaturan, updatePengaturan, testKoneksi }

export default AntrianRiltController
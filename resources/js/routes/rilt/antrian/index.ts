import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults, validateParameters } from './../../../wayfinder'
import refpoliklinikA66619 from './refpoliklinik'
import refpeserta from './refpeserta'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refpoliklinik
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:33
 * @route '/rilt/bpjs/antrian/refpoliklinik'
 */
export const refpoliklinik = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refpoliklinik.url(options),
    method: 'get',
})

refpoliklinik.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/refpoliklinik',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refpoliklinik
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:33
 * @route '/rilt/bpjs/antrian/refpoliklinik'
 */
refpoliklinik.url = (options?: RouteQueryOptions) => {
    return refpoliklinik.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refpoliklinik
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:33
 * @route '/rilt/bpjs/antrian/refpoliklinik'
 */
refpoliklinik.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refpoliklinik.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refpoliklinik
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:33
 * @route '/rilt/bpjs/antrian/refpoliklinik'
 */
refpoliklinik.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refpoliklinik.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refdokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:49
 * @route '/rilt/bpjs/antrian/refdokter'
 */
export const refdokter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refdokter.url(options),
    method: 'get',
})

refdokter.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/refdokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refdokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:49
 * @route '/rilt/bpjs/antrian/refdokter'
 */
refdokter.url = (options?: RouteQueryOptions) => {
    return refdokter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refdokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:49
 * @route '/rilt/bpjs/antrian/refdokter'
 */
refdokter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refdokter.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refdokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:49
 * @route '/rilt/bpjs/antrian/refdokter'
 */
refdokter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refdokter.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refjadwaldokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:83
 * @route '/rilt/bpjs/antrian/refjadwaldokter'
 */
export const refjadwaldokter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refjadwaldokter.url(options),
    method: 'get',
})

refjadwaldokter.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/refjadwaldokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refjadwaldokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:83
 * @route '/rilt/bpjs/antrian/refjadwaldokter'
 */
refjadwaldokter.url = (options?: RouteQueryOptions) => {
    return refjadwaldokter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refjadwaldokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:83
 * @route '/rilt/bpjs/antrian/refjadwaldokter'
 */
refjadwaldokter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refjadwaldokter.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refjadwaldokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:83
 * @route '/rilt/bpjs/antrian/refjadwaldokter'
 */
refjadwaldokter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refjadwaldokter.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::listtaskid
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:194
 * @route '/rilt/bpjs/antrian/listtaskid'
 */
export const listtaskid = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: listtaskid.url(options),
    method: 'get',
})

listtaskid.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/listtaskid',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::listtaskid
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:194
 * @route '/rilt/bpjs/antrian/listtaskid'
 */
listtaskid.url = (options?: RouteQueryOptions) => {
    return listtaskid.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::listtaskid
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:194
 * @route '/rilt/bpjs/antrian/listtaskid'
 */
listtaskid.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: listtaskid.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::listtaskid
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:194
 * @route '/rilt/bpjs/antrian/listtaskid'
 */
listtaskid.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: listtaskid.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardtanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:248
 * @route '/rilt/bpjs/antrian/dashboardtanggal'
 */
export const dashboardtanggal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboardtanggal.url(options),
    method: 'get',
})

dashboardtanggal.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/dashboardtanggal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardtanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:248
 * @route '/rilt/bpjs/antrian/dashboardtanggal'
 */
dashboardtanggal.url = (options?: RouteQueryOptions) => {
    return dashboardtanggal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardtanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:248
 * @route '/rilt/bpjs/antrian/dashboardtanggal'
 */
dashboardtanggal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboardtanggal.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardtanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:248
 * @route '/rilt/bpjs/antrian/dashboardtanggal'
 */
dashboardtanggal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboardtanggal.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardbulan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:283
 * @route '/rilt/bpjs/antrian/dashboardbulan'
 */
export const dashboardbulan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboardbulan.url(options),
    method: 'get',
})

dashboardbulan.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/dashboardbulan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardbulan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:283
 * @route '/rilt/bpjs/antrian/dashboardbulan'
 */
dashboardbulan.url = (options?: RouteQueryOptions) => {
    return dashboardbulan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardbulan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:283
 * @route '/rilt/bpjs/antrian/dashboardbulan'
 */
dashboardbulan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboardbulan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardbulan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:283
 * @route '/rilt/bpjs/antrian/dashboardbulan'
 */
dashboardbulan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboardbulan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreantanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:320
 * @route '/rilt/bpjs/antrian/antreantanggal'
 */
export const antreantanggal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreantanggal.url(options),
    method: 'get',
})

antreantanggal.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/antreantanggal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreantanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:320
 * @route '/rilt/bpjs/antrian/antreantanggal'
 */
antreantanggal.url = (options?: RouteQueryOptions) => {
    return antreantanggal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreantanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:320
 * @route '/rilt/bpjs/antrian/antreantanggal'
 */
antreantanggal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreantanggal.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreantanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:320
 * @route '/rilt/bpjs/antrian/antreantanggal'
 */
antreantanggal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: antreantanggal.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreankodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:348
 * @route '/rilt/bpjs/antrian/antreankodebooking/{kodebooking?}'
 */
export const antreankodebooking = (args?: { kodebooking?: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreankodebooking.url(args, options),
    method: 'get',
})

antreankodebooking.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/antreankodebooking/{kodebooking?}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreankodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:348
 * @route '/rilt/bpjs/antrian/antreankodebooking/{kodebooking?}'
 */
antreankodebooking.url = (args?: { kodebooking?: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return antreankodebooking.definition.url
            .replace('{kodebooking?}', parsedArgs.kodebooking?.toString() ?? '')
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreankodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:348
 * @route '/rilt/bpjs/antrian/antreankodebooking/{kodebooking?}'
 */
antreankodebooking.get = (args?: { kodebooking?: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreankodebooking.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreankodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:348
 * @route '/rilt/bpjs/antrian/antreankodebooking/{kodebooking?}'
 */
antreankodebooking.head = (args?: { kodebooking?: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: antreankodebooking.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanbelumlayani
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:383
 * @route '/rilt/bpjs/antrian/antreanbelumlayani'
 */
export const antreanbelumlayani = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanbelumlayani.url(options),
    method: 'get',
})

antreanbelumlayani.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/antreanbelumlayani',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanbelumlayani
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:383
 * @route '/rilt/bpjs/antrian/antreanbelumlayani'
 */
antreanbelumlayani.url = (options?: RouteQueryOptions) => {
    return antreanbelumlayani.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanbelumlayani
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:383
 * @route '/rilt/bpjs/antrian/antreanbelumlayani'
 */
antreanbelumlayani.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanbelumlayani.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanbelumlayani
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:383
 * @route '/rilt/bpjs/antrian/antreanbelumlayani'
 */
antreanbelumlayani.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: antreanbelumlayani.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreandokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:407
 * @route '/rilt/bpjs/antrian/antreandokter'
 */
export const antreandokter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreandokter.url(options),
    method: 'get',
})

antreandokter.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/antrian/antreandokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreandokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:407
 * @route '/rilt/bpjs/antrian/antreandokter'
 */
antreandokter.url = (options?: RouteQueryOptions) => {
    return antreandokter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreandokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:407
 * @route '/rilt/bpjs/antrian/antreandokter'
 */
antreandokter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreandokter.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreandokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:407
 * @route '/rilt/bpjs/antrian/antreandokter'
 */
antreandokter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: antreandokter.url(options),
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
const antrian = {
    refpoliklinik: Object.assign(refpoliklinik, refpoliklinikA66619),
refdokter: Object.assign(refdokter, refdokter),
refjadwaldokter: Object.assign(refjadwaldokter, refjadwaldokter),
refpeserta: Object.assign(refpeserta, refpeserta),
listtaskid: Object.assign(listtaskid, listtaskid),
dashboardtanggal: Object.assign(dashboardtanggal, dashboardtanggal),
dashboardbulan: Object.assign(dashboardbulan, dashboardbulan),
antreantanggal: Object.assign(antreantanggal, antreantanggal),
antreankodebooking: Object.assign(antreankodebooking, antreankodebooking),
antreanbelumlayani: Object.assign(antreanbelumlayani, antreanbelumlayani),
antreandokter: Object.assign(antreandokter, antreandokter),
detailKodebooking: Object.assign(detailKodebooking, detailKodebooking),
}

export default antrian
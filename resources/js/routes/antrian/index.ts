import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults, validateParameters } from './../../wayfinder'
import refpoliklinikA66619 from './refpoliklinik'
import refjadwaldokterFe61c0 from './refjadwaldokter'
import refpeserta from './refpeserta'
import listtaskid012735 from './listtaskid'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refpoliklinik
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:37
 * @route '/bpjs/antrian/refpoliklinik'
 */
export const refpoliklinik = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refpoliklinik.url(options),
    method: 'get',
})

refpoliklinik.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/refpoliklinik',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refpoliklinik
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:37
 * @route '/bpjs/antrian/refpoliklinik'
 */
refpoliklinik.url = (options?: RouteQueryOptions) => {
    return refpoliklinik.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refpoliklinik
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:37
 * @route '/bpjs/antrian/refpoliklinik'
 */
refpoliklinik.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refpoliklinik.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refpoliklinik
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:37
 * @route '/bpjs/antrian/refpoliklinik'
 */
refpoliklinik.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refpoliklinik.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refdokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:53
 * @route '/bpjs/antrian/refdokter'
 */
export const refdokter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refdokter.url(options),
    method: 'get',
})

refdokter.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/refdokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refdokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:53
 * @route '/bpjs/antrian/refdokter'
 */
refdokter.url = (options?: RouteQueryOptions) => {
    return refdokter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refdokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:53
 * @route '/bpjs/antrian/refdokter'
 */
refdokter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refdokter.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refdokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:53
 * @route '/bpjs/antrian/refdokter'
 */
refdokter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refdokter.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refjadwaldokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:69
 * @route '/bpjs/antrian/refjadwaldokter'
 */
export const refjadwaldokter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refjadwaldokter.url(options),
    method: 'get',
})

refjadwaldokter.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/refjadwaldokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refjadwaldokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:69
 * @route '/bpjs/antrian/refjadwaldokter'
 */
refjadwaldokter.url = (options?: RouteQueryOptions) => {
    return refjadwaldokter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refjadwaldokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:69
 * @route '/bpjs/antrian/refjadwaldokter'
 */
refjadwaldokter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refjadwaldokter.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::refjadwaldokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:69
 * @route '/bpjs/antrian/refjadwaldokter'
 */
refjadwaldokter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refjadwaldokter.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::listtaskid
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:162
 * @route '/bpjs/antrian/listtaskid'
 */
export const listtaskid = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: listtaskid.url(options),
    method: 'get',
})

listtaskid.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/listtaskid',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::listtaskid
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:162
 * @route '/bpjs/antrian/listtaskid'
 */
listtaskid.url = (options?: RouteQueryOptions) => {
    return listtaskid.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::listtaskid
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:162
 * @route '/bpjs/antrian/listtaskid'
 */
listtaskid.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: listtaskid.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::listtaskid
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:162
 * @route '/bpjs/antrian/listtaskid'
 */
listtaskid.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: listtaskid.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::batal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:951
 * @route '/bpjs/antrian/batal'
 */
export const batal = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batal.url(options),
    method: 'post',
})

batal.definition = {
    methods: ["post"],
    url: '/bpjs/antrian/batal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::batal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:951
 * @route '/bpjs/antrian/batal'
 */
batal.url = (options?: RouteQueryOptions) => {
    return batal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::batal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:951
 * @route '/bpjs/antrian/batal'
 */
batal.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batal.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardtanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:215
 * @route '/bpjs/antrian/dashboardtanggal'
 */
export const dashboardtanggal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboardtanggal.url(options),
    method: 'get',
})

dashboardtanggal.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/dashboardtanggal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardtanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:215
 * @route '/bpjs/antrian/dashboardtanggal'
 */
dashboardtanggal.url = (options?: RouteQueryOptions) => {
    return dashboardtanggal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardtanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:215
 * @route '/bpjs/antrian/dashboardtanggal'
 */
dashboardtanggal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboardtanggal.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardtanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:215
 * @route '/bpjs/antrian/dashboardtanggal'
 */
dashboardtanggal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboardtanggal.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardbulan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:250
 * @route '/bpjs/antrian/dashboardbulan'
 */
export const dashboardbulan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboardbulan.url(options),
    method: 'get',
})

dashboardbulan.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/dashboardbulan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardbulan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:250
 * @route '/bpjs/antrian/dashboardbulan'
 */
dashboardbulan.url = (options?: RouteQueryOptions) => {
    return dashboardbulan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardbulan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:250
 * @route '/bpjs/antrian/dashboardbulan'
 */
dashboardbulan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboardbulan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::dashboardbulan
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:250
 * @route '/bpjs/antrian/dashboardbulan'
 */
dashboardbulan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboardbulan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreantanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:287
 * @route '/bpjs/antrian/antreantanggal'
 */
export const antreantanggal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreantanggal.url(options),
    method: 'get',
})

antreantanggal.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/antreantanggal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreantanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:287
 * @route '/bpjs/antrian/antreantanggal'
 */
antreantanggal.url = (options?: RouteQueryOptions) => {
    return antreantanggal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreantanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:287
 * @route '/bpjs/antrian/antreantanggal'
 */
antreantanggal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreantanggal.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreantanggal
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:287
 * @route '/bpjs/antrian/antreantanggal'
 */
antreantanggal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: antreantanggal.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreankodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:320
 * @route '/bpjs/antrian/antreankodebooking/{kodebooking?}'
 */
export const antreankodebooking = (args?: { kodebooking?: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreankodebooking.url(args, options),
    method: 'get',
})

antreankodebooking.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/antreankodebooking/{kodebooking?}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreankodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:320
 * @route '/bpjs/antrian/antreankodebooking/{kodebooking?}'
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
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:320
 * @route '/bpjs/antrian/antreankodebooking/{kodebooking?}'
 */
antreankodebooking.get = (args?: { kodebooking?: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreankodebooking.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreankodebooking
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:320
 * @route '/bpjs/antrian/antreankodebooking/{kodebooking?}'
 */
antreankodebooking.head = (args?: { kodebooking?: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: antreankodebooking.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanbelumlayani
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:360
 * @route '/bpjs/antrian/antreanbelumlayani'
 */
export const antreanbelumlayani = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanbelumlayani.url(options),
    method: 'get',
})

antreanbelumlayani.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/antreanbelumlayani',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanbelumlayani
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:360
 * @route '/bpjs/antrian/antreanbelumlayani'
 */
antreanbelumlayani.url = (options?: RouteQueryOptions) => {
    return antreanbelumlayani.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanbelumlayani
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:360
 * @route '/bpjs/antrian/antreanbelumlayani'
 */
antreanbelumlayani.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreanbelumlayani.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreanbelumlayani
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:360
 * @route '/bpjs/antrian/antreanbelumlayani'
 */
antreanbelumlayani.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: antreanbelumlayani.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreandokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:389
 * @route '/bpjs/antrian/antreandokter'
 */
export const antreandokter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreandokter.url(options),
    method: 'get',
})

antreandokter.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/antreandokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreandokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:389
 * @route '/bpjs/antrian/antreandokter'
 */
antreandokter.url = (options?: RouteQueryOptions) => {
    return antreandokter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreandokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:389
 * @route '/bpjs/antrian/antreandokter'
 */
antreandokter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antreandokter.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AntrianRiltController::antreandokter
 * @see app/Http/Controllers/Rilt/Bpjs/AntrianRiltController.php:389
 * @route '/bpjs/antrian/antreandokter'
 */
antreandokter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: antreandokter.url(options),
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
const antrian = {
    refpoliklinik: Object.assign(refpoliklinik, refpoliklinikA66619),
refdokter: Object.assign(refdokter, refdokter),
refjadwaldokter: Object.assign(refjadwaldokter, refjadwaldokterFe61c0),
refpeserta: Object.assign(refpeserta, refpeserta),
listtaskid: Object.assign(listtaskid, listtaskid012735),
batal: Object.assign(batal, batal),
dashboardtanggal: Object.assign(dashboardtanggal, dashboardtanggal),
dashboardbulan: Object.assign(dashboardbulan, dashboardbulan),
antreantanggal: Object.assign(antreantanggal, antreantanggal),
antreankodebooking: Object.assign(antreankodebooking, antreankodebooking),
antreanbelumlayani: Object.assign(antreanbelumlayani, antreanbelumlayani),
antreandokter: Object.assign(antreandokter, antreandokter),
detailKodebooking: Object.assign(detailKodebooking, detailKodebooking),
}

export default antrian
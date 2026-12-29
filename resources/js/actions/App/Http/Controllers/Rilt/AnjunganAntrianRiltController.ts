import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::bpjs
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:29
 * @route '/rilt/anjunganantrian/bpjs'
 */
export const bpjs = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: bpjs.url(options),
    method: 'get',
})

bpjs.definition = {
    methods: ["get","head"],
    url: '/rilt/anjunganantrian/bpjs',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::bpjs
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:29
 * @route '/rilt/anjunganantrian/bpjs'
 */
bpjs.url = (options?: RouteQueryOptions) => {
    return bpjs.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::bpjs
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:29
 * @route '/rilt/anjunganantrian/bpjs'
 */
bpjs.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: bpjs.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::bpjs
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:29
 * @route '/rilt/anjunganantrian/bpjs'
 */
bpjs.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: bpjs.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::umum
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:54
 * @route '/rilt/anjunganantrian/umum'
 */
export const umum = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: umum.url(options),
    method: 'get',
})

umum.definition = {
    methods: ["get","head"],
    url: '/rilt/anjunganantrian/umum',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::umum
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:54
 * @route '/rilt/anjunganantrian/umum'
 */
umum.url = (options?: RouteQueryOptions) => {
    return umum.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::umum
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:54
 * @route '/rilt/anjunganantrian/umum'
 */
umum.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: umum.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::umum
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:54
 * @route '/rilt/anjunganantrian/umum'
 */
umum.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: umum.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::create
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:79
 * @route '/rilt/anjunganantrian/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/rilt/anjunganantrian/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::create
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:79
 * @route '/rilt/anjunganantrian/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::create
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:79
 * @route '/rilt/anjunganantrian/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::create
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:79
 * @route '/rilt/anjunganantrian/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::ambilAntrian
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:108
 * @route '/rilt/anjunganantrian/ambil'
 */
export const ambilAntrian = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: ambilAntrian.url(options),
    method: 'post',
})

ambilAntrian.definition = {
    methods: ["post"],
    url: '/rilt/anjunganantrian/ambil',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::ambilAntrian
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:108
 * @route '/rilt/anjunganantrian/ambil'
 */
ambilAntrian.url = (options?: RouteQueryOptions) => {
    return ambilAntrian.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::ambilAntrian
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:108
 * @route '/rilt/anjunganantrian/ambil'
 */
ambilAntrian.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: ambilAntrian.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::mandiri
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:178
 * @route '/rilt/anjunganantrian/mandiri'
 */
export const mandiri = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: mandiri.url(options),
    method: 'get',
})

mandiri.definition = {
    methods: ["get","head"],
    url: '/rilt/anjunganantrian/mandiri',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::mandiri
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:178
 * @route '/rilt/anjunganantrian/mandiri'
 */
mandiri.url = (options?: RouteQueryOptions) => {
    return mandiri.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::mandiri
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:178
 * @route '/rilt/anjunganantrian/mandiri'
 */
mandiri.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: mandiri.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::mandiri
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:178
 * @route '/rilt/anjunganantrian/mandiri'
 */
mandiri.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: mandiri.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::cariPasienMandiri
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:203
 * @route '/rilt/anjunganantrian/mandiri/cari'
 */
export const cariPasienMandiri = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cariPasienMandiri.url(options),
    method: 'post',
})

cariPasienMandiri.definition = {
    methods: ["post"],
    url: '/rilt/anjunganantrian/mandiri/cari',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::cariPasienMandiri
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:203
 * @route '/rilt/anjunganantrian/mandiri/cari'
 */
cariPasienMandiri.url = (options?: RouteQueryOptions) => {
    return cariPasienMandiri.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::cariPasienMandiri
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:203
 * @route '/rilt/anjunganantrian/mandiri/cari'
 */
cariPasienMandiri.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cariPasienMandiri.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::jadwalByPoli
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:335
 * @route '/rilt/anjunganantrian/mandiri/jadwal'
 */
export const jadwalByPoli = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: jadwalByPoli.url(options),
    method: 'get',
})

jadwalByPoli.definition = {
    methods: ["get","head"],
    url: '/rilt/anjunganantrian/mandiri/jadwal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::jadwalByPoli
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:335
 * @route '/rilt/anjunganantrian/mandiri/jadwal'
 */
jadwalByPoli.url = (options?: RouteQueryOptions) => {
    return jadwalByPoli.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::jadwalByPoli
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:335
 * @route '/rilt/anjunganantrian/mandiri/jadwal'
 */
jadwalByPoli.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: jadwalByPoli.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::jadwalByPoli
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:335
 * @route '/rilt/anjunganantrian/mandiri/jadwal'
 */
jadwalByPoli.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: jadwalByPoli.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::daftarMandiri
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:353
 * @route '/rilt/anjunganantrian/mandiri/daftar'
 */
export const daftarMandiri = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: daftarMandiri.url(options),
    method: 'post',
})

daftarMandiri.definition = {
    methods: ["post"],
    url: '/rilt/anjunganantrian/mandiri/daftar',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::daftarMandiri
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:353
 * @route '/rilt/anjunganantrian/mandiri/daftar'
 */
daftarMandiri.url = (options?: RouteQueryOptions) => {
    return daftarMandiri.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::daftarMandiri
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:353
 * @route '/rilt/anjunganantrian/mandiri/daftar'
 */
daftarMandiri.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: daftarMandiri.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::checkin
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:601
 * @route '/rilt/anjunganantrian/checkin'
 */
export const checkin = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: checkin.url(options),
    method: 'get',
})

checkin.definition = {
    methods: ["get","head"],
    url: '/rilt/anjunganantrian/checkin',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::checkin
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:601
 * @route '/rilt/anjunganantrian/checkin'
 */
checkin.url = (options?: RouteQueryOptions) => {
    return checkin.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::checkin
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:601
 * @route '/rilt/anjunganantrian/checkin'
 */
checkin.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: checkin.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::checkin
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:601
 * @route '/rilt/anjunganantrian/checkin'
 */
checkin.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: checkin.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::prosesCheckin
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:632
 * @route '/rilt/anjunganantrian/checkin'
 */
export const prosesCheckin = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: prosesCheckin.url(options),
    method: 'post',
})

prosesCheckin.definition = {
    methods: ["post"],
    url: '/rilt/anjunganantrian/checkin',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::prosesCheckin
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:632
 * @route '/rilt/anjunganantrian/checkin'
 */
prosesCheckin.url = (options?: RouteQueryOptions) => {
    return prosesCheckin.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::prosesCheckin
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:632
 * @route '/rilt/anjunganantrian/checkin'
 */
prosesCheckin.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: prosesCheckin.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::printKarcis
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:655
 * @route '/rilt/anjunganantrian/print/{kodebooking}'
 */
export const printKarcis = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printKarcis.url(args, options),
    method: 'get',
})

printKarcis.definition = {
    methods: ["get","head"],
    url: '/rilt/anjunganantrian/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::printKarcis
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:655
 * @route '/rilt/anjunganantrian/print/{kodebooking}'
 */
printKarcis.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return printKarcis.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::printKarcis
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:655
 * @route '/rilt/anjunganantrian/print/{kodebooking}'
 */
printKarcis.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printKarcis.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::printKarcis
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:655
 * @route '/rilt/anjunganantrian/print/{kodebooking}'
 */
printKarcis.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: printKarcis.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::testPrint
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:674
 * @route '/rilt/anjunganantrian/test'
 */
export const testPrint = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: testPrint.url(options),
    method: 'get',
})

testPrint.definition = {
    methods: ["get","head"],
    url: '/rilt/anjunganantrian/test',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::testPrint
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:674
 * @route '/rilt/anjunganantrian/test'
 */
testPrint.url = (options?: RouteQueryOptions) => {
    return testPrint.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::testPrint
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:674
 * @route '/rilt/anjunganantrian/test'
 */
testPrint.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: testPrint.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::testPrint
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:674
 * @route '/rilt/anjunganantrian/test'
 */
testPrint.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: testPrint.url(options),
    method: 'head',
})
const AnjunganAntrianRiltController = { bpjs, umum, create, ambilAntrian, mandiri, cariPasienMandiri, jadwalByPoli, daftarMandiri, checkin, prosesCheckin, printKarcis, testPrint }

export default AnjunganAntrianRiltController
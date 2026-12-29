import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
import mandiri7db385 from './mandiri'
import checkin54e1cb from './checkin'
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
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::ambil
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:108
 * @route '/rilt/anjunganantrian/ambil'
 */
export const ambil = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: ambil.url(options),
    method: 'post',
})

ambil.definition = {
    methods: ["post"],
    url: '/rilt/anjunganantrian/ambil',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::ambil
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:108
 * @route '/rilt/anjunganantrian/ambil'
 */
ambil.url = (options?: RouteQueryOptions) => {
    return ambil.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::ambil
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:108
 * @route '/rilt/anjunganantrian/ambil'
 */
ambil.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: ambil.url(options),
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
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::print
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:655
 * @route '/rilt/anjunganantrian/print/{kodebooking}'
 */
export const print = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(args, options),
    method: 'get',
})

print.definition = {
    methods: ["get","head"],
    url: '/rilt/anjunganantrian/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::print
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:655
 * @route '/rilt/anjunganantrian/print/{kodebooking}'
 */
print.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::print
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:655
 * @route '/rilt/anjunganantrian/print/{kodebooking}'
 */
print.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::print
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:655
 * @route '/rilt/anjunganantrian/print/{kodebooking}'
 */
print.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::test
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:674
 * @route '/rilt/anjunganantrian/test'
 */
export const test = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: test.url(options),
    method: 'get',
})

test.definition = {
    methods: ["get","head"],
    url: '/rilt/anjunganantrian/test',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::test
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:674
 * @route '/rilt/anjunganantrian/test'
 */
test.url = (options?: RouteQueryOptions) => {
    return test.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::test
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:674
 * @route '/rilt/anjunganantrian/test'
 */
test.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: test.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\AnjunganAntrianRiltController::test
 * @see app/Http/Controllers/Rilt/AnjunganAntrianRiltController.php:674
 * @route '/rilt/anjunganantrian/test'
 */
test.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: test.url(options),
    method: 'head',
})
const anjunganantrian = {
    bpjs: Object.assign(bpjs, bpjs),
umum: Object.assign(umum, umum),
create: Object.assign(create, create),
ambil: Object.assign(ambil, ambil),
mandiri: Object.assign(mandiri, mandiri7db385),
checkin: Object.assign(checkin, checkin54e1cb),
print: Object.assign(print, print),
test: Object.assign(test, test),
}

export default anjunganantrian
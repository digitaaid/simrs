import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/livewire/anjunganantrian'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/livewire/anjunganantrian',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/livewire/anjunganantrian'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/livewire/anjunganantrian'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/livewire/anjunganantrian'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Antrian\AnjunganAntrianMandiri::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianMandiri.php:7
 * @route '/livewire/anjunganantrian/mandiri'
 */
export const mandiri = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: mandiri.url(options),
    method: 'get',
})

mandiri.definition = {
    methods: ["get","head"],
    url: '/livewire/anjunganantrian/mandiri',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Antrian\AnjunganAntrianMandiri::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianMandiri.php:7
 * @route '/livewire/anjunganantrian/mandiri'
 */
mandiri.url = (options?: RouteQueryOptions) => {
    return mandiri.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Antrian\AnjunganAntrianMandiri::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianMandiri.php:7
 * @route '/livewire/anjunganantrian/mandiri'
 */
mandiri.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: mandiri.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Antrian\AnjunganAntrianMandiri::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianMandiri.php:7
 * @route '/livewire/anjunganantrian/mandiri'
 */
mandiri.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: mandiri.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Antrian\AnjunganAntrianUmum::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianUmum.php:7
 * @route '/livewire/anjunganantrian/umum'
 */
export const umum = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: umum.url(options),
    method: 'get',
})

umum.definition = {
    methods: ["get","head"],
    url: '/livewire/anjunganantrian/umum',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Antrian\AnjunganAntrianUmum::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianUmum.php:7
 * @route '/livewire/anjunganantrian/umum'
 */
umum.url = (options?: RouteQueryOptions) => {
    return umum.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Antrian\AnjunganAntrianUmum::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianUmum.php:7
 * @route '/livewire/anjunganantrian/umum'
 */
umum.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: umum.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Antrian\AnjunganAntrianUmum::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianUmum.php:7
 * @route '/livewire/anjunganantrian/umum'
 */
umum.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: umum.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Antrian\AnjunganAntrianBpjs::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianBpjs.php:7
 * @route '/livewire/anjunganantrian/bpjs'
 */
export const bpjs = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: bpjs.url(options),
    method: 'get',
})

bpjs.definition = {
    methods: ["get","head"],
    url: '/livewire/anjunganantrian/bpjs',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Antrian\AnjunganAntrianBpjs::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianBpjs.php:7
 * @route '/livewire/anjunganantrian/bpjs'
 */
bpjs.url = (options?: RouteQueryOptions) => {
    return bpjs.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Antrian\AnjunganAntrianBpjs::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianBpjs.php:7
 * @route '/livewire/anjunganantrian/bpjs'
 */
bpjs.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: bpjs.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Antrian\AnjunganAntrianBpjs::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianBpjs.php:7
 * @route '/livewire/anjunganantrian/bpjs'
 */
bpjs.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: bpjs.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Antrian\AnjunganAntrianCreate::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianCreate.php:7
 * @route '/livewire/anjunganantrian/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/livewire/anjunganantrian/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Antrian\AnjunganAntrianCreate::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianCreate.php:7
 * @route '/livewire/anjunganantrian/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Antrian\AnjunganAntrianCreate::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianCreate.php:7
 * @route '/livewire/anjunganantrian/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Antrian\AnjunganAntrianCreate::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrianCreate.php:7
 * @route '/livewire/anjunganantrian/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/livewire/anjunganantrian/checkin'
 */
export const checkin = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: checkin.url(options),
    method: 'get',
})

checkin.definition = {
    methods: ["get","head"],
    url: '/livewire/anjunganantrian/checkin',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/livewire/anjunganantrian/checkin'
 */
checkin.url = (options?: RouteQueryOptions) => {
    return checkin.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/livewire/anjunganantrian/checkin'
 */
checkin.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: checkin.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/livewire/anjunganantrian/checkin'
 */
checkin.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: checkin.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\PendaftaranController::print
 * @see app/Http/Controllers/PendaftaranController.php:9
 * @route '/livewire/anjunganantrian/print/{kodebooking}'
 */
export const print = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(args, options),
    method: 'get',
})

print.definition = {
    methods: ["get","head"],
    url: '/livewire/anjunganantrian/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\PendaftaranController::print
 * @see app/Http/Controllers/PendaftaranController.php:9
 * @route '/livewire/anjunganantrian/print/{kodebooking}'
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
* @see \App\Http\Controllers\PendaftaranController::print
 * @see app/Http/Controllers/PendaftaranController.php:9
 * @route '/livewire/anjunganantrian/print/{kodebooking}'
 */
print.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\PendaftaranController::print
 * @see app/Http/Controllers/PendaftaranController.php:9
 * @route '/livewire/anjunganantrian/print/{kodebooking}'
 */
print.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print.url(args, options),
    method: 'head',
})

/**
* @see \App\Livewire\Antrian\AnjunganAntrian::test
 * @see app/Livewire/Antrian/AnjunganAntrian.php:14
 * @route '/livewire/anjunganantrian/test'
 */
export const test = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: test.url(options),
    method: 'get',
})

test.definition = {
    methods: ["get","head"],
    url: '/livewire/anjunganantrian/test',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Antrian\AnjunganAntrian::test
 * @see app/Livewire/Antrian/AnjunganAntrian.php:14
 * @route '/livewire/anjunganantrian/test'
 */
test.url = (options?: RouteQueryOptions) => {
    return test.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Antrian\AnjunganAntrian::test
 * @see app/Livewire/Antrian/AnjunganAntrian.php:14
 * @route '/livewire/anjunganantrian/test'
 */
test.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: test.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Antrian\AnjunganAntrian::test
 * @see app/Livewire/Antrian/AnjunganAntrian.php:14
 * @route '/livewire/anjunganantrian/test'
 */
test.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: test.url(options),
    method: 'head',
})
const anjunganantrian = {
    index: Object.assign(index, index),
mandiri: Object.assign(mandiri, mandiri),
umum: Object.assign(umum, umum),
bpjs: Object.assign(bpjs, bpjs),
create: Object.assign(create, create),
checkin: Object.assign(checkin, checkin),
print: Object.assign(print, print),
test: Object.assign(test, test),
}

export default anjunganantrian
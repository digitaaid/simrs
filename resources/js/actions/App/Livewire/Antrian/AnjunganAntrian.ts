import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/anjunganantrian'
 */
const AnjunganAntrian3bf869b3fc86b53cf9918138ab7bd8b6 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AnjunganAntrian3bf869b3fc86b53cf9918138ab7bd8b6.url(options),
    method: 'get',
})

AnjunganAntrian3bf869b3fc86b53cf9918138ab7bd8b6.definition = {
    methods: ["get","head"],
    url: '/anjunganantrian',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/anjunganantrian'
 */
AnjunganAntrian3bf869b3fc86b53cf9918138ab7bd8b6.url = (options?: RouteQueryOptions) => {
    return AnjunganAntrian3bf869b3fc86b53cf9918138ab7bd8b6.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/anjunganantrian'
 */
AnjunganAntrian3bf869b3fc86b53cf9918138ab7bd8b6.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AnjunganAntrian3bf869b3fc86b53cf9918138ab7bd8b6.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/anjunganantrian'
 */
AnjunganAntrian3bf869b3fc86b53cf9918138ab7bd8b6.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: AnjunganAntrian3bf869b3fc86b53cf9918138ab7bd8b6.url(options),
    method: 'head',
})

    /**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/anjunganantrian/checkin'
 */
const AnjunganAntrian7a31978f2ea8184926d14a977f24c4f4 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AnjunganAntrian7a31978f2ea8184926d14a977f24c4f4.url(options),
    method: 'get',
})

AnjunganAntrian7a31978f2ea8184926d14a977f24c4f4.definition = {
    methods: ["get","head"],
    url: '/anjunganantrian/checkin',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/anjunganantrian/checkin'
 */
AnjunganAntrian7a31978f2ea8184926d14a977f24c4f4.url = (options?: RouteQueryOptions) => {
    return AnjunganAntrian7a31978f2ea8184926d14a977f24c4f4.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/anjunganantrian/checkin'
 */
AnjunganAntrian7a31978f2ea8184926d14a977f24c4f4.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AnjunganAntrian7a31978f2ea8184926d14a977f24c4f4.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/anjunganantrian/checkin'
 */
AnjunganAntrian7a31978f2ea8184926d14a977f24c4f4.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: AnjunganAntrian7a31978f2ea8184926d14a977f24c4f4.url(options),
    method: 'head',
})

/**
* Multiple routes resolve to \App\Livewire\Antrian\AnjunganAntrian::AnjunganAntrian, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `AnjunganAntrian['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
const AnjunganAntrian = {
    '/anjunganantrian': AnjunganAntrian3bf869b3fc86b53cf9918138ab7bd8b6,
    '/anjunganantrian/checkin': AnjunganAntrian7a31978f2ea8184926d14a977f24c4f4,
}

/**
* @see \App\Livewire\Antrian\AnjunganAntrian::test
 * @see app/Livewire/Antrian/AnjunganAntrian.php:14
 * @route '/anjunganantrian/test'
 */
export const test = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: test.url(options),
    method: 'get',
})

test.definition = {
    methods: ["get","head"],
    url: '/anjunganantrian/test',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Antrian\AnjunganAntrian::test
 * @see app/Livewire/Antrian/AnjunganAntrian.php:14
 * @route '/anjunganantrian/test'
 */
test.url = (options?: RouteQueryOptions) => {
    return test.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Antrian\AnjunganAntrian::test
 * @see app/Livewire/Antrian/AnjunganAntrian.php:14
 * @route '/anjunganantrian/test'
 */
test.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: test.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Antrian\AnjunganAntrian::test
 * @see app/Livewire/Antrian/AnjunganAntrian.php:14
 * @route '/anjunganantrian/test'
 */
test.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: test.url(options),
    method: 'head',
})
AnjunganAntrian.test = test

export default AnjunganAntrian
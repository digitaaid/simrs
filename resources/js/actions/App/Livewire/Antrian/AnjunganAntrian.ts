import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/livewire/anjunganantrian'
 */
const AnjunganAntrian3b56cdcb84c864028ca11f5fd0a8ad41 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AnjunganAntrian3b56cdcb84c864028ca11f5fd0a8ad41.url(options),
    method: 'get',
})

AnjunganAntrian3b56cdcb84c864028ca11f5fd0a8ad41.definition = {
    methods: ["get","head"],
    url: '/livewire/anjunganantrian',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/livewire/anjunganantrian'
 */
AnjunganAntrian3b56cdcb84c864028ca11f5fd0a8ad41.url = (options?: RouteQueryOptions) => {
    return AnjunganAntrian3b56cdcb84c864028ca11f5fd0a8ad41.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/livewire/anjunganantrian'
 */
AnjunganAntrian3b56cdcb84c864028ca11f5fd0a8ad41.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AnjunganAntrian3b56cdcb84c864028ca11f5fd0a8ad41.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/livewire/anjunganantrian'
 */
AnjunganAntrian3b56cdcb84c864028ca11f5fd0a8ad41.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: AnjunganAntrian3b56cdcb84c864028ca11f5fd0a8ad41.url(options),
    method: 'head',
})

    /**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/livewire/anjunganantrian/checkin'
 */
const AnjunganAntrian139ff5a82124364a515768f0ff537e61 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AnjunganAntrian139ff5a82124364a515768f0ff537e61.url(options),
    method: 'get',
})

AnjunganAntrian139ff5a82124364a515768f0ff537e61.definition = {
    methods: ["get","head"],
    url: '/livewire/anjunganantrian/checkin',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/livewire/anjunganantrian/checkin'
 */
AnjunganAntrian139ff5a82124364a515768f0ff537e61.url = (options?: RouteQueryOptions) => {
    return AnjunganAntrian139ff5a82124364a515768f0ff537e61.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/livewire/anjunganantrian/checkin'
 */
AnjunganAntrian139ff5a82124364a515768f0ff537e61.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AnjunganAntrian139ff5a82124364a515768f0ff537e61.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Antrian\AnjunganAntrian::__invoke
 * @see app/Livewire/Antrian/AnjunganAntrian.php:7
 * @route '/livewire/anjunganantrian/checkin'
 */
AnjunganAntrian139ff5a82124364a515768f0ff537e61.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: AnjunganAntrian139ff5a82124364a515768f0ff537e61.url(options),
    method: 'head',
})

/**
* Multiple routes resolve to \App\Livewire\Antrian\AnjunganAntrian::AnjunganAntrian, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `AnjunganAntrian['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
const AnjunganAntrian = {
    '/livewire/anjunganantrian': AnjunganAntrian3b56cdcb84c864028ca11f5fd0a8ad41,
    '/livewire/anjunganantrian/checkin': AnjunganAntrian139ff5a82124364a515768f0ff537e61,
}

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
AnjunganAntrian.test = test

export default AnjunganAntrian
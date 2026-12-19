import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Igd\KasirIgd::__invoke
 * @see app/Livewire/Igd/KasirIgd.php:7
 * @route '/igd/kasir'
 */
const KasirIgd22bca512ade9d64d8c02d9ac969f2f73 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KasirIgd22bca512ade9d64d8c02d9ac969f2f73.url(options),
    method: 'get',
})

KasirIgd22bca512ade9d64d8c02d9ac969f2f73.definition = {
    methods: ["get","head"],
    url: '/igd/kasir',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Igd\KasirIgd::__invoke
 * @see app/Livewire/Igd/KasirIgd.php:7
 * @route '/igd/kasir'
 */
KasirIgd22bca512ade9d64d8c02d9ac969f2f73.url = (options?: RouteQueryOptions) => {
    return KasirIgd22bca512ade9d64d8c02d9ac969f2f73.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Igd\KasirIgd::__invoke
 * @see app/Livewire/Igd/KasirIgd.php:7
 * @route '/igd/kasir'
 */
KasirIgd22bca512ade9d64d8c02d9ac969f2f73.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KasirIgd22bca512ade9d64d8c02d9ac969f2f73.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Igd\KasirIgd::__invoke
 * @see app/Livewire/Igd/KasirIgd.php:7
 * @route '/igd/kasir'
 */
KasirIgd22bca512ade9d64d8c02d9ac969f2f73.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: KasirIgd22bca512ade9d64d8c02d9ac969f2f73.url(options),
    method: 'head',
})

    /**
* @see \App\Livewire\Igd\KasirIgd::__invoke
 * @see app/Livewire/Igd/KasirIgd.php:7
 * @route '/ranap/kasir'
 */
const KasirIgdad65fbd442a306fc9fb3c8350f40c2f3 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KasirIgdad65fbd442a306fc9fb3c8350f40c2f3.url(options),
    method: 'get',
})

KasirIgdad65fbd442a306fc9fb3c8350f40c2f3.definition = {
    methods: ["get","head"],
    url: '/ranap/kasir',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Igd\KasirIgd::__invoke
 * @see app/Livewire/Igd/KasirIgd.php:7
 * @route '/ranap/kasir'
 */
KasirIgdad65fbd442a306fc9fb3c8350f40c2f3.url = (options?: RouteQueryOptions) => {
    return KasirIgdad65fbd442a306fc9fb3c8350f40c2f3.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Igd\KasirIgd::__invoke
 * @see app/Livewire/Igd/KasirIgd.php:7
 * @route '/ranap/kasir'
 */
KasirIgdad65fbd442a306fc9fb3c8350f40c2f3.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: KasirIgdad65fbd442a306fc9fb3c8350f40c2f3.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Igd\KasirIgd::__invoke
 * @see app/Livewire/Igd/KasirIgd.php:7
 * @route '/ranap/kasir'
 */
KasirIgdad65fbd442a306fc9fb3c8350f40c2f3.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: KasirIgdad65fbd442a306fc9fb3c8350f40c2f3.url(options),
    method: 'head',
})

/**
* Multiple routes resolve to \App\Livewire\Igd\KasirIgd::KasirIgd, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `KasirIgd['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
const KasirIgd = {
    '/igd/kasir': KasirIgd22bca512ade9d64d8c02d9ac969f2f73,
    '/ranap/kasir': KasirIgdad65fbd442a306fc9fb3c8350f40c2f3,
}

export default KasirIgd
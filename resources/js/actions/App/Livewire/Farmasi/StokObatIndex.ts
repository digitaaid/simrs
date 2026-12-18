import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Farmasi\StokObatIndex::__invoke
 * @see app/Livewire/Farmasi/StokObatIndex.php:7
 * @route '/farmasi/stok-obat'
 */
const StokObatIndex1350eb2ac23b07c5b6323afb0987ac0d = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: StokObatIndex1350eb2ac23b07c5b6323afb0987ac0d.url(options),
    method: 'get',
})

StokObatIndex1350eb2ac23b07c5b6323afb0987ac0d.definition = {
    methods: ["get","head"],
    url: '/farmasi/stok-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\StokObatIndex::__invoke
 * @see app/Livewire/Farmasi/StokObatIndex.php:7
 * @route '/farmasi/stok-obat'
 */
StokObatIndex1350eb2ac23b07c5b6323afb0987ac0d.url = (options?: RouteQueryOptions) => {
    return StokObatIndex1350eb2ac23b07c5b6323afb0987ac0d.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\StokObatIndex::__invoke
 * @see app/Livewire/Farmasi/StokObatIndex.php:7
 * @route '/farmasi/stok-obat'
 */
StokObatIndex1350eb2ac23b07c5b6323afb0987ac0d.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: StokObatIndex1350eb2ac23b07c5b6323afb0987ac0d.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\StokObatIndex::__invoke
 * @see app/Livewire/Farmasi/StokObatIndex.php:7
 * @route '/farmasi/stok-obat'
 */
StokObatIndex1350eb2ac23b07c5b6323afb0987ac0d.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: StokObatIndex1350eb2ac23b07c5b6323afb0987ac0d.url(options),
    method: 'head',
})

    /**
* @see \App\Livewire\Farmasi\StokObatIndex::__invoke
 * @see app/Livewire/Farmasi/StokObatIndex.php:7
 * @route '/stokobat'
 */
const StokObatIndexec7f712ff3f01bcc9ed4da68980cf5d8 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: StokObatIndexec7f712ff3f01bcc9ed4da68980cf5d8.url(options),
    method: 'get',
})

StokObatIndexec7f712ff3f01bcc9ed4da68980cf5d8.definition = {
    methods: ["get","head"],
    url: '/stokobat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\StokObatIndex::__invoke
 * @see app/Livewire/Farmasi/StokObatIndex.php:7
 * @route '/stokobat'
 */
StokObatIndexec7f712ff3f01bcc9ed4da68980cf5d8.url = (options?: RouteQueryOptions) => {
    return StokObatIndexec7f712ff3f01bcc9ed4da68980cf5d8.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\StokObatIndex::__invoke
 * @see app/Livewire/Farmasi/StokObatIndex.php:7
 * @route '/stokobat'
 */
StokObatIndexec7f712ff3f01bcc9ed4da68980cf5d8.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: StokObatIndexec7f712ff3f01bcc9ed4da68980cf5d8.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\StokObatIndex::__invoke
 * @see app/Livewire/Farmasi/StokObatIndex.php:7
 * @route '/stokobat'
 */
StokObatIndexec7f712ff3f01bcc9ed4da68980cf5d8.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: StokObatIndexec7f712ff3f01bcc9ed4da68980cf5d8.url(options),
    method: 'head',
})

/**
* Multiple routes resolve to \App\Livewire\Farmasi\StokObatIndex::StokObatIndex, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `StokObatIndex['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
const StokObatIndex = {
    '/farmasi/stok-obat': StokObatIndex1350eb2ac23b07c5b6323afb0987ac0d,
    '/stokobat': StokObatIndexec7f712ff3f01bcc9ed4da68980cf5d8,
}

export default StokObatIndex
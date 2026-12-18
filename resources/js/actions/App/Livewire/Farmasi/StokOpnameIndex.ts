import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Farmasi\StokOpnameIndex::__invoke
 * @see app/Livewire/Farmasi/StokOpnameIndex.php:7
 * @route '/farmasi/stok-opname'
 */
const StokOpnameIndex5e525c5dc5104026caf344a90c86cbff = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: StokOpnameIndex5e525c5dc5104026caf344a90c86cbff.url(options),
    method: 'get',
})

StokOpnameIndex5e525c5dc5104026caf344a90c86cbff.definition = {
    methods: ["get","head"],
    url: '/farmasi/stok-opname',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\StokOpnameIndex::__invoke
 * @see app/Livewire/Farmasi/StokOpnameIndex.php:7
 * @route '/farmasi/stok-opname'
 */
StokOpnameIndex5e525c5dc5104026caf344a90c86cbff.url = (options?: RouteQueryOptions) => {
    return StokOpnameIndex5e525c5dc5104026caf344a90c86cbff.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\StokOpnameIndex::__invoke
 * @see app/Livewire/Farmasi/StokOpnameIndex.php:7
 * @route '/farmasi/stok-opname'
 */
StokOpnameIndex5e525c5dc5104026caf344a90c86cbff.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: StokOpnameIndex5e525c5dc5104026caf344a90c86cbff.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\StokOpnameIndex::__invoke
 * @see app/Livewire/Farmasi/StokOpnameIndex.php:7
 * @route '/farmasi/stok-opname'
 */
StokOpnameIndex5e525c5dc5104026caf344a90c86cbff.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: StokOpnameIndex5e525c5dc5104026caf344a90c86cbff.url(options),
    method: 'head',
})

    /**
* @see \App\Livewire\Farmasi\StokOpnameIndex::__invoke
 * @see app/Livewire/Farmasi/StokOpnameIndex.php:7
 * @route '/stok-opname'
 */
const StokOpnameIndex81104bb5e291e075dc2af3fc812a57be = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: StokOpnameIndex81104bb5e291e075dc2af3fc812a57be.url(options),
    method: 'get',
})

StokOpnameIndex81104bb5e291e075dc2af3fc812a57be.definition = {
    methods: ["get","head"],
    url: '/stok-opname',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\StokOpnameIndex::__invoke
 * @see app/Livewire/Farmasi/StokOpnameIndex.php:7
 * @route '/stok-opname'
 */
StokOpnameIndex81104bb5e291e075dc2af3fc812a57be.url = (options?: RouteQueryOptions) => {
    return StokOpnameIndex81104bb5e291e075dc2af3fc812a57be.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\StokOpnameIndex::__invoke
 * @see app/Livewire/Farmasi/StokOpnameIndex.php:7
 * @route '/stok-opname'
 */
StokOpnameIndex81104bb5e291e075dc2af3fc812a57be.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: StokOpnameIndex81104bb5e291e075dc2af3fc812a57be.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\StokOpnameIndex::__invoke
 * @see app/Livewire/Farmasi/StokOpnameIndex.php:7
 * @route '/stok-opname'
 */
StokOpnameIndex81104bb5e291e075dc2af3fc812a57be.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: StokOpnameIndex81104bb5e291e075dc2af3fc812a57be.url(options),
    method: 'head',
})

/**
* Multiple routes resolve to \App\Livewire\Farmasi\StokOpnameIndex::StokOpnameIndex, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `StokOpnameIndex['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
const StokOpnameIndex = {
    '/farmasi/stok-opname': StokOpnameIndex5e525c5dc5104026caf344a90c86cbff,
    '/stok-opname': StokOpnameIndex81104bb5e291e075dc2af3fc812a57be,
}

export default StokOpnameIndex
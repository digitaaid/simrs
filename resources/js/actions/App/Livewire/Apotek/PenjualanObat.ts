import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Apotek\PenjualanObat::__invoke
 * @see app/Livewire/Apotek/PenjualanObat.php:7
 * @route '/rajal/farmasi/penjualanobat'
 */
const PenjualanObat717095bece02c42c924780a8cba9105d = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PenjualanObat717095bece02c42c924780a8cba9105d.url(options),
    method: 'get',
})

PenjualanObat717095bece02c42c924780a8cba9105d.definition = {
    methods: ["get","head"],
    url: '/rajal/farmasi/penjualanobat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Apotek\PenjualanObat::__invoke
 * @see app/Livewire/Apotek/PenjualanObat.php:7
 * @route '/rajal/farmasi/penjualanobat'
 */
PenjualanObat717095bece02c42c924780a8cba9105d.url = (options?: RouteQueryOptions) => {
    return PenjualanObat717095bece02c42c924780a8cba9105d.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Apotek\PenjualanObat::__invoke
 * @see app/Livewire/Apotek/PenjualanObat.php:7
 * @route '/rajal/farmasi/penjualanobat'
 */
PenjualanObat717095bece02c42c924780a8cba9105d.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PenjualanObat717095bece02c42c924780a8cba9105d.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Apotek\PenjualanObat::__invoke
 * @see app/Livewire/Apotek/PenjualanObat.php:7
 * @route '/rajal/farmasi/penjualanobat'
 */
PenjualanObat717095bece02c42c924780a8cba9105d.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PenjualanObat717095bece02c42c924780a8cba9105d.url(options),
    method: 'head',
})

    /**
* @see \App\Livewire\Apotek\PenjualanObat::__invoke
 * @see app/Livewire/Apotek/PenjualanObat.php:7
 * @route '/apotek/penjualan_obat'
 */
const PenjualanObat855b33c77f9f5c74f01d40ce10c08365 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PenjualanObat855b33c77f9f5c74f01d40ce10c08365.url(options),
    method: 'get',
})

PenjualanObat855b33c77f9f5c74f01d40ce10c08365.definition = {
    methods: ["get","head"],
    url: '/apotek/penjualan_obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Apotek\PenjualanObat::__invoke
 * @see app/Livewire/Apotek/PenjualanObat.php:7
 * @route '/apotek/penjualan_obat'
 */
PenjualanObat855b33c77f9f5c74f01d40ce10c08365.url = (options?: RouteQueryOptions) => {
    return PenjualanObat855b33c77f9f5c74f01d40ce10c08365.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Apotek\PenjualanObat::__invoke
 * @see app/Livewire/Apotek/PenjualanObat.php:7
 * @route '/apotek/penjualan_obat'
 */
PenjualanObat855b33c77f9f5c74f01d40ce10c08365.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PenjualanObat855b33c77f9f5c74f01d40ce10c08365.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Apotek\PenjualanObat::__invoke
 * @see app/Livewire/Apotek/PenjualanObat.php:7
 * @route '/apotek/penjualan_obat'
 */
PenjualanObat855b33c77f9f5c74f01d40ce10c08365.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PenjualanObat855b33c77f9f5c74f01d40ce10c08365.url(options),
    method: 'head',
})

/**
* Multiple routes resolve to \App\Livewire\Apotek\PenjualanObat::PenjualanObat, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `PenjualanObat['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
const PenjualanObat = {
    '/rajal/farmasi/penjualanobat': PenjualanObat717095bece02c42c924780a8cba9105d,
    '/apotek/penjualan_obat': PenjualanObat855b33c77f9f5c74f01d40ce10c08365,
}

export default PenjualanObat
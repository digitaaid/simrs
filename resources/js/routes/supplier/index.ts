import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Farmasi\SupplierObatIndex::__invoke
 * @see app/Livewire/Farmasi/SupplierObatIndex.php:7
 * @route '/farmasi/supplier-obat'
 */
export const obat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: obat.url(options),
    method: 'get',
})

obat.definition = {
    methods: ["get","head"],
    url: '/farmasi/supplier-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\SupplierObatIndex::__invoke
 * @see app/Livewire/Farmasi/SupplierObatIndex.php:7
 * @route '/farmasi/supplier-obat'
 */
obat.url = (options?: RouteQueryOptions) => {
    return obat.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\SupplierObatIndex::__invoke
 * @see app/Livewire/Farmasi/SupplierObatIndex.php:7
 * @route '/farmasi/supplier-obat'
 */
obat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: obat.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\SupplierObatIndex::__invoke
 * @see app/Livewire/Farmasi/SupplierObatIndex.php:7
 * @route '/farmasi/supplier-obat'
 */
obat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: obat.url(options),
    method: 'head',
})
const supplier = {
    obat: Object.assign(obat, obat),
}

export default supplier
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Farmasi\SupplierObatIndex::__invoke
 * @see app/Livewire/Farmasi/SupplierObatIndex.php:7
 * @route '/farmasi/supplier-obat'
 */
const SupplierObatIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: SupplierObatIndex.url(options),
    method: 'get',
})

SupplierObatIndex.definition = {
    methods: ["get","head"],
    url: '/farmasi/supplier-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\SupplierObatIndex::__invoke
 * @see app/Livewire/Farmasi/SupplierObatIndex.php:7
 * @route '/farmasi/supplier-obat'
 */
SupplierObatIndex.url = (options?: RouteQueryOptions) => {
    return SupplierObatIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\SupplierObatIndex::__invoke
 * @see app/Livewire/Farmasi/SupplierObatIndex.php:7
 * @route '/farmasi/supplier-obat'
 */
SupplierObatIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: SupplierObatIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\SupplierObatIndex::__invoke
 * @see app/Livewire/Farmasi/SupplierObatIndex.php:7
 * @route '/farmasi/supplier-obat'
 */
SupplierObatIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: SupplierObatIndex.url(options),
    method: 'head',
})
export default SupplierObatIndex
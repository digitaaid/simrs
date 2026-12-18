import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Keuangan\ManajemenKeuanganIndex::__invoke
 * @see app/Livewire/Keuangan/ManajemenKeuanganIndex.php:7
 * @route '/keuangan/manajemen'
 */
const ManajemenKeuanganIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ManajemenKeuanganIndex.url(options),
    method: 'get',
})

ManajemenKeuanganIndex.definition = {
    methods: ["get","head"],
    url: '/keuangan/manajemen',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Keuangan\ManajemenKeuanganIndex::__invoke
 * @see app/Livewire/Keuangan/ManajemenKeuanganIndex.php:7
 * @route '/keuangan/manajemen'
 */
ManajemenKeuanganIndex.url = (options?: RouteQueryOptions) => {
    return ManajemenKeuanganIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Keuangan\ManajemenKeuanganIndex::__invoke
 * @see app/Livewire/Keuangan/ManajemenKeuanganIndex.php:7
 * @route '/keuangan/manajemen'
 */
ManajemenKeuanganIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ManajemenKeuanganIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Keuangan\ManajemenKeuanganIndex::__invoke
 * @see app/Livewire/Keuangan/ManajemenKeuanganIndex.php:7
 * @route '/keuangan/manajemen'
 */
ManajemenKeuanganIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ManajemenKeuanganIndex.url(options),
    method: 'head',
})
export default ManajemenKeuanganIndex
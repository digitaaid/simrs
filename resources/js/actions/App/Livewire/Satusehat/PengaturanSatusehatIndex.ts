import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Satusehat\PengaturanSatusehatIndex::__invoke
 * @see app/Livewire/Satusehat/PengaturanSatusehatIndex.php:7
 * @route '/satusehat/pengaturan'
 */
const PengaturanSatusehatIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PengaturanSatusehatIndex.url(options),
    method: 'get',
})

PengaturanSatusehatIndex.definition = {
    methods: ["get","head"],
    url: '/satusehat/pengaturan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\PengaturanSatusehatIndex::__invoke
 * @see app/Livewire/Satusehat/PengaturanSatusehatIndex.php:7
 * @route '/satusehat/pengaturan'
 */
PengaturanSatusehatIndex.url = (options?: RouteQueryOptions) => {
    return PengaturanSatusehatIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\PengaturanSatusehatIndex::__invoke
 * @see app/Livewire/Satusehat/PengaturanSatusehatIndex.php:7
 * @route '/satusehat/pengaturan'
 */
PengaturanSatusehatIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PengaturanSatusehatIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\PengaturanSatusehatIndex::__invoke
 * @see app/Livewire/Satusehat/PengaturanSatusehatIndex.php:7
 * @route '/satusehat/pengaturan'
 */
PengaturanSatusehatIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PengaturanSatusehatIndex.url(options),
    method: 'head',
})
export default PengaturanSatusehatIndex
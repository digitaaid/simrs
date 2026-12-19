import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Satusehat\PengaturanSatusehatIndex::__invoke
 * @see app/Livewire/Satusehat/PengaturanSatusehatIndex.php:7
 * @route '/satusehat/pengaturan'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/satusehat/pengaturan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\PengaturanSatusehatIndex::__invoke
 * @see app/Livewire/Satusehat/PengaturanSatusehatIndex.php:7
 * @route '/satusehat/pengaturan'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\PengaturanSatusehatIndex::__invoke
 * @see app/Livewire/Satusehat/PengaturanSatusehatIndex.php:7
 * @route '/satusehat/pengaturan'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\PengaturanSatusehatIndex::__invoke
 * @see app/Livewire/Satusehat/PengaturanSatusehatIndex.php:7
 * @route '/satusehat/pengaturan'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const satusehat = {
    index: Object.assign(index, index),
}

export default satusehat
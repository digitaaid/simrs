import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Penunjang\FileUploadPasienIndex::__invoke
 * @see app/Livewire/Penunjang/FileUploadPasienIndex.php:7
 * @route '/upload-berkas'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/upload-berkas',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Penunjang\FileUploadPasienIndex::__invoke
 * @see app/Livewire/Penunjang/FileUploadPasienIndex.php:7
 * @route '/upload-berkas'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Penunjang\FileUploadPasienIndex::__invoke
 * @see app/Livewire/Penunjang/FileUploadPasienIndex.php:7
 * @route '/upload-berkas'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Penunjang\FileUploadPasienIndex::__invoke
 * @see app/Livewire/Penunjang/FileUploadPasienIndex.php:7
 * @route '/upload-berkas'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const uploadBerkas = {
    index: Object.assign(index, index),
}

export default uploadBerkas
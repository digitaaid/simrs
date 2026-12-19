import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Penunjang\FileUploadPasienIndex::__invoke
 * @see app/Livewire/Penunjang/FileUploadPasienIndex.php:7
 * @route '/upload-berkas'
 */
const FileUploadPasienIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: FileUploadPasienIndex.url(options),
    method: 'get',
})

FileUploadPasienIndex.definition = {
    methods: ["get","head"],
    url: '/upload-berkas',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Penunjang\FileUploadPasienIndex::__invoke
 * @see app/Livewire/Penunjang/FileUploadPasienIndex.php:7
 * @route '/upload-berkas'
 */
FileUploadPasienIndex.url = (options?: RouteQueryOptions) => {
    return FileUploadPasienIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Penunjang\FileUploadPasienIndex::__invoke
 * @see app/Livewire/Penunjang/FileUploadPasienIndex.php:7
 * @route '/upload-berkas'
 */
FileUploadPasienIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: FileUploadPasienIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Penunjang\FileUploadPasienIndex::__invoke
 * @see app/Livewire/Penunjang/FileUploadPasienIndex.php:7
 * @route '/upload-berkas'
 */
FileUploadPasienIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: FileUploadPasienIndex.url(options),
    method: 'head',
})
export default FileUploadPasienIndex
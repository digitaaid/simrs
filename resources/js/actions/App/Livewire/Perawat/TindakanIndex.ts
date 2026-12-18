import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Perawat\TindakanIndex::__invoke
 * @see app/Livewire/Perawat/TindakanIndex.php:7
 * @route '/tindakan'
 */
const TindakanIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: TindakanIndex.url(options),
    method: 'get',
})

TindakanIndex.definition = {
    methods: ["get","head"],
    url: '/tindakan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Perawat\TindakanIndex::__invoke
 * @see app/Livewire/Perawat/TindakanIndex.php:7
 * @route '/tindakan'
 */
TindakanIndex.url = (options?: RouteQueryOptions) => {
    return TindakanIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Perawat\TindakanIndex::__invoke
 * @see app/Livewire/Perawat/TindakanIndex.php:7
 * @route '/tindakan'
 */
TindakanIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: TindakanIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Perawat\TindakanIndex::__invoke
 * @see app/Livewire/Perawat/TindakanIndex.php:7
 * @route '/tindakan'
 */
TindakanIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: TindakanIndex.url(options),
    method: 'head',
})
export default TindakanIndex
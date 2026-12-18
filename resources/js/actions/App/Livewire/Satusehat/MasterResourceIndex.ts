import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Satusehat\MasterResourceIndex::__invoke
 * @see app/Livewire/Satusehat/MasterResourceIndex.php:7
 * @route '/satusehat/master-resource'
 */
const MasterResourceIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MasterResourceIndex.url(options),
    method: 'get',
})

MasterResourceIndex.definition = {
    methods: ["get","head"],
    url: '/satusehat/master-resource',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Satusehat\MasterResourceIndex::__invoke
 * @see app/Livewire/Satusehat/MasterResourceIndex.php:7
 * @route '/satusehat/master-resource'
 */
MasterResourceIndex.url = (options?: RouteQueryOptions) => {
    return MasterResourceIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Satusehat\MasterResourceIndex::__invoke
 * @see app/Livewire/Satusehat/MasterResourceIndex.php:7
 * @route '/satusehat/master-resource'
 */
MasterResourceIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: MasterResourceIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Satusehat\MasterResourceIndex::__invoke
 * @see app/Livewire/Satusehat/MasterResourceIndex.php:7
 * @route '/satusehat/master-resource'
 */
MasterResourceIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: MasterResourceIndex.url(options),
    method: 'head',
})
export default MasterResourceIndex
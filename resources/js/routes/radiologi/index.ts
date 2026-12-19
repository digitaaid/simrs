import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Radiologi\HasilRadiologiIndex::__invoke
 * @see app/Livewire/Radiologi/HasilRadiologiIndex.php:7
 * @route '/radiologi'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/radiologi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Radiologi\HasilRadiologiIndex::__invoke
 * @see app/Livewire/Radiologi/HasilRadiologiIndex.php:7
 * @route '/radiologi'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Radiologi\HasilRadiologiIndex::__invoke
 * @see app/Livewire/Radiologi/HasilRadiologiIndex.php:7
 * @route '/radiologi'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Radiologi\HasilRadiologiIndex::__invoke
 * @see app/Livewire/Radiologi/HasilRadiologiIndex.php:7
 * @route '/radiologi'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const radiologi = {
    index: Object.assign(index, index),
}

export default radiologi
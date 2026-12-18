import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Radiologi\HasilRadiologiIndex::__invoke
 * @see app/Livewire/Radiologi/HasilRadiologiIndex.php:7
 * @route '/radiologi'
 */
const HasilRadiologiIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: HasilRadiologiIndex.url(options),
    method: 'get',
})

HasilRadiologiIndex.definition = {
    methods: ["get","head"],
    url: '/radiologi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Radiologi\HasilRadiologiIndex::__invoke
 * @see app/Livewire/Radiologi/HasilRadiologiIndex.php:7
 * @route '/radiologi'
 */
HasilRadiologiIndex.url = (options?: RouteQueryOptions) => {
    return HasilRadiologiIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Radiologi\HasilRadiologiIndex::__invoke
 * @see app/Livewire/Radiologi/HasilRadiologiIndex.php:7
 * @route '/radiologi'
 */
HasilRadiologiIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: HasilRadiologiIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Radiologi\HasilRadiologiIndex::__invoke
 * @see app/Livewire/Radiologi/HasilRadiologiIndex.php:7
 * @route '/radiologi'
 */
HasilRadiologiIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: HasilRadiologiIndex.url(options),
    method: 'head',
})
export default HasilRadiologiIndex
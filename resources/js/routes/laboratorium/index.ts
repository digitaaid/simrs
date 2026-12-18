import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
/**
* @see \App\Livewire\Laboratorium\HasilLaboratoriumIndex::__invoke
 * @see app/Livewire/Laboratorium/HasilLaboratoriumIndex.php:7
 * @route '/laboratorium'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/laboratorium',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Laboratorium\HasilLaboratoriumIndex::__invoke
 * @see app/Livewire/Laboratorium/HasilLaboratoriumIndex.php:7
 * @route '/laboratorium'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Laboratorium\HasilLaboratoriumIndex::__invoke
 * @see app/Livewire/Laboratorium/HasilLaboratoriumIndex.php:7
 * @route '/laboratorium'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Laboratorium\HasilLaboratoriumIndex::__invoke
 * @see app/Livewire/Laboratorium/HasilLaboratoriumIndex.php:7
 * @route '/laboratorium'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const laboratorium = {
    index: Object.assign(index, index),
}

export default laboratorium
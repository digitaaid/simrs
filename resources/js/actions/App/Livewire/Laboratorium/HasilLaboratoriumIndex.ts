import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Laboratorium\HasilLaboratoriumIndex::__invoke
 * @see app/Livewire/Laboratorium/HasilLaboratoriumIndex.php:7
 * @route '/laboratorium'
 */
const HasilLaboratoriumIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: HasilLaboratoriumIndex.url(options),
    method: 'get',
})

HasilLaboratoriumIndex.definition = {
    methods: ["get","head"],
    url: '/laboratorium',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Laboratorium\HasilLaboratoriumIndex::__invoke
 * @see app/Livewire/Laboratorium/HasilLaboratoriumIndex.php:7
 * @route '/laboratorium'
 */
HasilLaboratoriumIndex.url = (options?: RouteQueryOptions) => {
    return HasilLaboratoriumIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Laboratorium\HasilLaboratoriumIndex::__invoke
 * @see app/Livewire/Laboratorium/HasilLaboratoriumIndex.php:7
 * @route '/laboratorium'
 */
HasilLaboratoriumIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: HasilLaboratoriumIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Laboratorium\HasilLaboratoriumIndex::__invoke
 * @see app/Livewire/Laboratorium/HasilLaboratoriumIndex.php:7
 * @route '/laboratorium'
 */
HasilLaboratoriumIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: HasilLaboratoriumIndex.url(options),
    method: 'head',
})
export default HasilLaboratoriumIndex
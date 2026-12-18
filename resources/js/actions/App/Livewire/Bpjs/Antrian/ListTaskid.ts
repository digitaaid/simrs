import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Antrian\ListTaskid::__invoke
 * @see app/Livewire/Bpjs/Antrian/ListTaskid.php:7
 * @route '/bpjs/antrian/listtaskid'
 */
const ListTaskid = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ListTaskid.url(options),
    method: 'get',
})

ListTaskid.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/listtaskid',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Antrian\ListTaskid::__invoke
 * @see app/Livewire/Bpjs/Antrian/ListTaskid.php:7
 * @route '/bpjs/antrian/listtaskid'
 */
ListTaskid.url = (options?: RouteQueryOptions) => {
    return ListTaskid.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Antrian\ListTaskid::__invoke
 * @see app/Livewire/Bpjs/Antrian/ListTaskid.php:7
 * @route '/bpjs/antrian/listtaskid'
 */
ListTaskid.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ListTaskid.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Antrian\ListTaskid::__invoke
 * @see app/Livewire/Bpjs/Antrian/ListTaskid.php:7
 * @route '/bpjs/antrian/listtaskid'
 */
ListTaskid.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ListTaskid.url(options),
    method: 'head',
})
export default ListTaskid
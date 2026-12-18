import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Antrian\RefPoliklinik::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefPoliklinik.php:7
 * @route '/bpjs/antrian/refpoliklinik'
 */
const RefPoliklinik = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RefPoliklinik.url(options),
    method: 'get',
})

RefPoliklinik.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/refpoliklinik',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Antrian\RefPoliklinik::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefPoliklinik.php:7
 * @route '/bpjs/antrian/refpoliklinik'
 */
RefPoliklinik.url = (options?: RouteQueryOptions) => {
    return RefPoliklinik.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Antrian\RefPoliklinik::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefPoliklinik.php:7
 * @route '/bpjs/antrian/refpoliklinik'
 */
RefPoliklinik.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RefPoliklinik.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Antrian\RefPoliklinik::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefPoliklinik.php:7
 * @route '/bpjs/antrian/refpoliklinik'
 */
RefPoliklinik.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: RefPoliklinik.url(options),
    method: 'head',
})
export default RefPoliklinik
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Antrian\RefDokter::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefDokter.php:7
 * @route '/bpjs/antrian/refdokter'
 */
const RefDokter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RefDokter.url(options),
    method: 'get',
})

RefDokter.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/refdokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Antrian\RefDokter::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefDokter.php:7
 * @route '/bpjs/antrian/refdokter'
 */
RefDokter.url = (options?: RouteQueryOptions) => {
    return RefDokter.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Antrian\RefDokter::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefDokter.php:7
 * @route '/bpjs/antrian/refdokter'
 */
RefDokter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: RefDokter.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Antrian\RefDokter::__invoke
 * @see app/Livewire/Bpjs/Antrian/RefDokter.php:7
 * @route '/bpjs/antrian/refdokter'
 */
RefDokter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: RefDokter.url(options),
    method: 'head',
})
export default RefDokter
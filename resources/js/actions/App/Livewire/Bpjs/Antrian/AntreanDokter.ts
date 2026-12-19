import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Antrian\AntreanDokter::__invoke
 * @see app/Livewire/Bpjs/Antrian/AntreanDokter.php:7
 * @route '/bpjs/antrian/antreandokter'
 */
const AntreanDokter = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AntreanDokter.url(options),
    method: 'get',
})

AntreanDokter.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/antreandokter',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Antrian\AntreanDokter::__invoke
 * @see app/Livewire/Bpjs/Antrian/AntreanDokter.php:7
 * @route '/bpjs/antrian/antreandokter'
 */
AntreanDokter.url = (options?: RouteQueryOptions) => {
    return AntreanDokter.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Antrian\AntreanDokter::__invoke
 * @see app/Livewire/Bpjs/Antrian/AntreanDokter.php:7
 * @route '/bpjs/antrian/antreandokter'
 */
AntreanDokter.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AntreanDokter.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Antrian\AntreanDokter::__invoke
 * @see app/Livewire/Bpjs/Antrian/AntreanDokter.php:7
 * @route '/bpjs/antrian/antreandokter'
 */
AntreanDokter.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: AntreanDokter.url(options),
    method: 'head',
})
export default AntreanDokter
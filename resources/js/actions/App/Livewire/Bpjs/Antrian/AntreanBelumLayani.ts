import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Antrian\AntreanBelumLayani::__invoke
 * @see app/Livewire/Bpjs/Antrian/AntreanBelumLayani.php:7
 * @route '/bpjs/antrian/antreanbelumlayani'
 */
const AntreanBelumLayani = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AntreanBelumLayani.url(options),
    method: 'get',
})

AntreanBelumLayani.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/antreanbelumlayani',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Antrian\AntreanBelumLayani::__invoke
 * @see app/Livewire/Bpjs/Antrian/AntreanBelumLayani.php:7
 * @route '/bpjs/antrian/antreanbelumlayani'
 */
AntreanBelumLayani.url = (options?: RouteQueryOptions) => {
    return AntreanBelumLayani.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Antrian\AntreanBelumLayani::__invoke
 * @see app/Livewire/Bpjs/Antrian/AntreanBelumLayani.php:7
 * @route '/bpjs/antrian/antreanbelumlayani'
 */
AntreanBelumLayani.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AntreanBelumLayani.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Antrian\AntreanBelumLayani::__invoke
 * @see app/Livewire/Bpjs/Antrian/AntreanBelumLayani.php:7
 * @route '/bpjs/antrian/antreanbelumlayani'
 */
AntreanBelumLayani.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: AntreanBelumLayani.url(options),
    method: 'head',
})
export default AntreanBelumLayani
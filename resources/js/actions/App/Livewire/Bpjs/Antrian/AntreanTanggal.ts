import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../wayfinder'
/**
* @see \App\Livewire\Bpjs\Antrian\AntreanTanggal::__invoke
 * @see app/Livewire/Bpjs/Antrian/AntreanTanggal.php:7
 * @route '/bpjs/antrian/antreantanggal'
 */
const AntreanTanggal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AntreanTanggal.url(options),
    method: 'get',
})

AntreanTanggal.definition = {
    methods: ["get","head"],
    url: '/bpjs/antrian/antreantanggal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Bpjs\Antrian\AntreanTanggal::__invoke
 * @see app/Livewire/Bpjs/Antrian/AntreanTanggal.php:7
 * @route '/bpjs/antrian/antreantanggal'
 */
AntreanTanggal.url = (options?: RouteQueryOptions) => {
    return AntreanTanggal.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Bpjs\Antrian\AntreanTanggal::__invoke
 * @see app/Livewire/Bpjs/Antrian/AntreanTanggal.php:7
 * @route '/bpjs/antrian/antreantanggal'
 */
AntreanTanggal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AntreanTanggal.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Bpjs\Antrian\AntreanTanggal::__invoke
 * @see app/Livewire/Bpjs/Antrian/AntreanTanggal.php:7
 * @route '/bpjs/antrian/antreantanggal'
 */
AntreanTanggal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: AntreanTanggal.url(options),
    method: 'head',
})
export default AntreanTanggal
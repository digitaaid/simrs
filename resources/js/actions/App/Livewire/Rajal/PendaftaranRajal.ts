import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Rajal\PendaftaranRajal::__invoke
 * @see app/Livewire/Rajal/PendaftaranRajal.php:7
 * @route '/rajal/pendaftaran'
 */
const PendaftaranRajal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PendaftaranRajal.url(options),
    method: 'get',
})

PendaftaranRajal.definition = {
    methods: ["get","head"],
    url: '/rajal/pendaftaran',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rajal\PendaftaranRajal::__invoke
 * @see app/Livewire/Rajal/PendaftaranRajal.php:7
 * @route '/rajal/pendaftaran'
 */
PendaftaranRajal.url = (options?: RouteQueryOptions) => {
    return PendaftaranRajal.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Rajal\PendaftaranRajal::__invoke
 * @see app/Livewire/Rajal/PendaftaranRajal.php:7
 * @route '/rajal/pendaftaran'
 */
PendaftaranRajal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PendaftaranRajal.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Rajal\PendaftaranRajal::__invoke
 * @see app/Livewire/Rajal/PendaftaranRajal.php:7
 * @route '/rajal/pendaftaran'
 */
PendaftaranRajal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PendaftaranRajal.url(options),
    method: 'head',
})
export default PendaftaranRajal
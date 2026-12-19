import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Rajal\PemeriksaanRajal::__invoke
 * @see app/Livewire/Rajal/PemeriksaanRajal.php:7
 * @route '/rajal/pemeriksaan'
 */
const PemeriksaanRajal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PemeriksaanRajal.url(options),
    method: 'get',
})

PemeriksaanRajal.definition = {
    methods: ["get","head"],
    url: '/rajal/pemeriksaan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rajal\PemeriksaanRajal::__invoke
 * @see app/Livewire/Rajal/PemeriksaanRajal.php:7
 * @route '/rajal/pemeriksaan'
 */
PemeriksaanRajal.url = (options?: RouteQueryOptions) => {
    return PemeriksaanRajal.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Rajal\PemeriksaanRajal::__invoke
 * @see app/Livewire/Rajal/PemeriksaanRajal.php:7
 * @route '/rajal/pemeriksaan'
 */
PemeriksaanRajal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PemeriksaanRajal.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Rajal\PemeriksaanRajal::__invoke
 * @see app/Livewire/Rajal/PemeriksaanRajal.php:7
 * @route '/rajal/pemeriksaan'
 */
PemeriksaanRajal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PemeriksaanRajal.url(options),
    method: 'head',
})
export default PemeriksaanRajal
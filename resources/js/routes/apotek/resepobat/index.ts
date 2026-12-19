import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Apotek\PenjualanObat::__invoke
 * @see app/Livewire/Apotek/PenjualanObat.php:7
 * @route '/rajal/farmasi/penjualanobat'
 */
export const rajal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(options),
    method: 'get',
})

rajal.definition = {
    methods: ["get","head"],
    url: '/rajal/farmasi/penjualanobat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Apotek\PenjualanObat::__invoke
 * @see app/Livewire/Apotek/PenjualanObat.php:7
 * @route '/rajal/farmasi/penjualanobat'
 */
rajal.url = (options?: RouteQueryOptions) => {
    return rajal.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Apotek\PenjualanObat::__invoke
 * @see app/Livewire/Apotek/PenjualanObat.php:7
 * @route '/rajal/farmasi/penjualanobat'
 */
rajal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Apotek\PenjualanObat::__invoke
 * @see app/Livewire/Apotek/PenjualanObat.php:7
 * @route '/rajal/farmasi/penjualanobat'
 */
rajal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajal.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/apotek/resep_obat_igd'
 */
export const igd = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(options),
    method: 'get',
})

igd.definition = {
    methods: ["get","head"],
    url: '/apotek/resep_obat_igd',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/apotek/resep_obat_igd'
 */
igd.url = (options?: RouteQueryOptions) => {
    return igd.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/apotek/resep_obat_igd'
 */
igd.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/apotek/resep_obat_igd'
 */
igd.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: igd.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/apotek/resep_obat_ranap'
 */
export const ranap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(options),
    method: 'get',
})

ranap.definition = {
    methods: ["get","head"],
    url: '/apotek/resep_obat_ranap',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/apotek/resep_obat_ranap'
 */
ranap.url = (options?: RouteQueryOptions) => {
    return ranap.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/apotek/resep_obat_ranap'
 */
ranap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/apotek/resep_obat_ranap'
 */
ranap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ranap.url(options),
    method: 'head',
})
const resepobat = {
    rajal: Object.assign(rajal, rajal),
igd: Object.assign(igd, igd),
ranap: Object.assign(ranap, ranap),
}

export default resepobat
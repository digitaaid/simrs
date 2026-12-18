import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../wayfinder'
import rajal from './rajal'
import ranap7ac389 from './ranap'
/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/igd/farmasi'
 */
export const igd = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(options),
    method: 'get',
})

igd.definition = {
    methods: ["get","head"],
    url: '/igd/farmasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/igd/farmasi'
 */
igd.url = (options?: RouteQueryOptions) => {
    return igd.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/igd/farmasi'
 */
igd.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: igd.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/igd/farmasi'
 */
igd.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: igd.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/ranap/farmasi'
 */
export const ranap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(options),
    method: 'get',
})

ranap.definition = {
    methods: ["get","head"],
    url: '/ranap/farmasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/ranap/farmasi'
 */
ranap.url = (options?: RouteQueryOptions) => {
    return ranap.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/ranap/farmasi'
 */
ranap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ranap.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/ranap/farmasi'
 */
ranap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ranap.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/farmasi/penerimaan-resep'
 */
export const penerimaanResep = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: penerimaanResep.url(options),
    method: 'get',
})

penerimaanResep.definition = {
    methods: ["get","head"],
    url: '/farmasi/penerimaan-resep',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/farmasi/penerimaan-resep'
 */
penerimaanResep.url = (options?: RouteQueryOptions) => {
    return penerimaanResep.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/farmasi/penerimaan-resep'
 */
penerimaanResep.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: penerimaanResep.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Rajal\FarmasiRajal::__invoke
 * @see app/Livewire/Rajal/FarmasiRajal.php:7
 * @route '/farmasi/penerimaan-resep'
 */
penerimaanResep.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: penerimaanResep.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Farmasi\StokObatIndex::__invoke
 * @see app/Livewire/Farmasi/StokObatIndex.php:7
 * @route '/farmasi/stok-obat'
 */
export const stokObat = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: stokObat.url(options),
    method: 'get',
})

stokObat.definition = {
    methods: ["get","head"],
    url: '/farmasi/stok-obat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Farmasi\StokObatIndex::__invoke
 * @see app/Livewire/Farmasi/StokObatIndex.php:7
 * @route '/farmasi/stok-obat'
 */
stokObat.url = (options?: RouteQueryOptions) => {
    return stokObat.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Farmasi\StokObatIndex::__invoke
 * @see app/Livewire/Farmasi/StokObatIndex.php:7
 * @route '/farmasi/stok-obat'
 */
stokObat.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: stokObat.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Farmasi\StokObatIndex::__invoke
 * @see app/Livewire/Farmasi/StokObatIndex.php:7
 * @route '/farmasi/stok-obat'
 */
stokObat.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: stokObat.url(options),
    method: 'head',
})
const farmasi = {
    rajal: Object.assign(rajal, rajal),
igd: Object.assign(igd, igd),
ranap: Object.assign(ranap, ranap7ac389),
penerimaanResep: Object.assign(penerimaanResep, penerimaanResep),
stokObat: Object.assign(stokObat, stokObat),
}

export default farmasi
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Absensi\LaporanAbsensi::__invoke
 * @see app/Livewire/Absensi/LaporanAbsensi.php:7
 * @route '/laporan-absensi'
 */
const LaporanAbsensi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LaporanAbsensi.url(options),
    method: 'get',
})

LaporanAbsensi.definition = {
    methods: ["get","head"],
    url: '/laporan-absensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Absensi\LaporanAbsensi::__invoke
 * @see app/Livewire/Absensi/LaporanAbsensi.php:7
 * @route '/laporan-absensi'
 */
LaporanAbsensi.url = (options?: RouteQueryOptions) => {
    return LaporanAbsensi.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Absensi\LaporanAbsensi::__invoke
 * @see app/Livewire/Absensi/LaporanAbsensi.php:7
 * @route '/laporan-absensi'
 */
LaporanAbsensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LaporanAbsensi.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Absensi\LaporanAbsensi::__invoke
 * @see app/Livewire/Absensi/LaporanAbsensi.php:7
 * @route '/laporan-absensi'
 */
LaporanAbsensi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: LaporanAbsensi.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Absensi\LaporanAbsensi::print
 * @see app/Livewire/Absensi/LaporanAbsensi.php:20
 * @route '/print-laporan-absensi'
 */
export const print = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(options),
    method: 'get',
})

print.definition = {
    methods: ["get","head"],
    url: '/print-laporan-absensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Absensi\LaporanAbsensi::print
 * @see app/Livewire/Absensi/LaporanAbsensi.php:20
 * @route '/print-laporan-absensi'
 */
print.url = (options?: RouteQueryOptions) => {
    return print.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Absensi\LaporanAbsensi::print
 * @see app/Livewire/Absensi/LaporanAbsensi.php:20
 * @route '/print-laporan-absensi'
 */
print.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Absensi\LaporanAbsensi::print
 * @see app/Livewire/Absensi/LaporanAbsensi.php:20
 * @route '/print-laporan-absensi'
 */
print.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print.url(options),
    method: 'head',
})
LaporanAbsensi.print = print

export default LaporanAbsensi
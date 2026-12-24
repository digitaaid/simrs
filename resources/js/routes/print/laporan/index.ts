import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import pengeluaran from './pengeluaran'
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:498
 * @route '/print-laporan-absensi'
 */
export const absensi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: absensi.url(options),
    method: 'get',
})

absensi.definition = {
    methods: ["get","head"],
    url: '/print-laporan-absensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:498
 * @route '/print-laporan-absensi'
 */
absensi.url = (options?: RouteQueryOptions) => {
    return absensi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:498
 * @route '/print-laporan-absensi'
 */
absensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: absensi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:498
 * @route '/print-laporan-absensi'
 */
absensi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: absensi.url(options),
    method: 'head',
})
const laporan = {
    absensi: Object.assign(absensi, absensi),
pengeluaran: Object.assign(pengeluaran, pengeluaran),
}

export default laporan
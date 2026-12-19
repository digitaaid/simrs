import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\KeuanganController::csv
 * @see app/Http/Controllers/KeuanganController.php:57
 * @route '/keuangan/export/csv'
 */
export const csv = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: csv.url(options),
    method: 'get',
})

csv.definition = {
    methods: ["get","head"],
    url: '/keuangan/export/csv',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\KeuanganController::csv
 * @see app/Http/Controllers/KeuanganController.php:57
 * @route '/keuangan/export/csv'
 */
csv.url = (options?: RouteQueryOptions) => {
    return csv.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\KeuanganController::csv
 * @see app/Http/Controllers/KeuanganController.php:57
 * @route '/keuangan/export/csv'
 */
csv.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: csv.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\KeuanganController::csv
 * @see app/Http/Controllers/KeuanganController.php:57
 * @route '/keuangan/export/csv'
 */
csv.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: csv.url(options),
    method: 'head',
})
const exportMethod = {
    csv: Object.assign(csv, csv),
}

export default exportMethod
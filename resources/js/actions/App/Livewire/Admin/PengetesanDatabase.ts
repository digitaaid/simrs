import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Admin\PengetesanDatabase::__invoke
 * @see app/Livewire/Admin/PengetesanDatabase.php:7
 * @route '/pengetesan-database'
 */
const PengetesanDatabase = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PengetesanDatabase.url(options),
    method: 'get',
})

PengetesanDatabase.definition = {
    methods: ["get","head"],
    url: '/pengetesan-database',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Admin\PengetesanDatabase::__invoke
 * @see app/Livewire/Admin/PengetesanDatabase.php:7
 * @route '/pengetesan-database'
 */
PengetesanDatabase.url = (options?: RouteQueryOptions) => {
    return PengetesanDatabase.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Admin\PengetesanDatabase::__invoke
 * @see app/Livewire/Admin/PengetesanDatabase.php:7
 * @route '/pengetesan-database'
 */
PengetesanDatabase.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PengetesanDatabase.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Admin\PengetesanDatabase::__invoke
 * @see app/Livewire/Admin/PengetesanDatabase.php:7
 * @route '/pengetesan-database'
 */
PengetesanDatabase.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PengetesanDatabase.url(options),
    method: 'head',
})
export default PengetesanDatabase
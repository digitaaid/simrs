import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Admin\LaravelSettingsIndex::__invoke
 * @see app/Livewire/Admin/LaravelSettingsIndex.php:7
 * @route '/pengaturan-spatie'
 */
const LaravelSettingsIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LaravelSettingsIndex.url(options),
    method: 'get',
})

LaravelSettingsIndex.definition = {
    methods: ["get","head"],
    url: '/pengaturan-spatie',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Admin\LaravelSettingsIndex::__invoke
 * @see app/Livewire/Admin/LaravelSettingsIndex.php:7
 * @route '/pengaturan-spatie'
 */
LaravelSettingsIndex.url = (options?: RouteQueryOptions) => {
    return LaravelSettingsIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Admin\LaravelSettingsIndex::__invoke
 * @see app/Livewire/Admin/LaravelSettingsIndex.php:7
 * @route '/pengaturan-spatie'
 */
LaravelSettingsIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: LaravelSettingsIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Admin\LaravelSettingsIndex::__invoke
 * @see app/Livewire/Admin/LaravelSettingsIndex.php:7
 * @route '/pengaturan-spatie'
 */
LaravelSettingsIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: LaravelSettingsIndex.url(options),
    method: 'head',
})
export default LaravelSettingsIndex
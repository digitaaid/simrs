import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Admin\LaravelSettingsIndex::__invoke
 * @see app/Livewire/Admin/LaravelSettingsIndex.php:7
 * @route '/pengaturan-spatie'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/pengaturan-spatie',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Admin\LaravelSettingsIndex::__invoke
 * @see app/Livewire/Admin/LaravelSettingsIndex.php:7
 * @route '/pengaturan-spatie'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Admin\LaravelSettingsIndex::__invoke
 * @see app/Livewire/Admin/LaravelSettingsIndex.php:7
 * @route '/pengaturan-spatie'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Admin\LaravelSettingsIndex::__invoke
 * @see app/Livewire/Admin/LaravelSettingsIndex.php:7
 * @route '/pengaturan-spatie'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
const spatie = {
    index: Object.assign(index, index),
}

export default spatie
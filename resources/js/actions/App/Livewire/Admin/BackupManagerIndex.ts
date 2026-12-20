import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Admin\BackupManagerIndex::__invoke
 * @see app/Livewire/Admin/BackupManagerIndex.php:7
 * @route '/backup-sistem'
 */
const BackupManagerIndex = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: BackupManagerIndex.url(options),
    method: 'get',
})

BackupManagerIndex.definition = {
    methods: ["get","head"],
    url: '/backup-sistem',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Admin\BackupManagerIndex::__invoke
 * @see app/Livewire/Admin/BackupManagerIndex.php:7
 * @route '/backup-sistem'
 */
BackupManagerIndex.url = (options?: RouteQueryOptions) => {
    return BackupManagerIndex.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Admin\BackupManagerIndex::__invoke
 * @see app/Livewire/Admin/BackupManagerIndex.php:7
 * @route '/backup-sistem'
 */
BackupManagerIndex.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: BackupManagerIndex.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Admin\BackupManagerIndex::__invoke
 * @see app/Livewire/Admin/BackupManagerIndex.php:7
 * @route '/backup-sistem'
 */
BackupManagerIndex.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: BackupManagerIndex.url(options),
    method: 'head',
})
export default BackupManagerIndex
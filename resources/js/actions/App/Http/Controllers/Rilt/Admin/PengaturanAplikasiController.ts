import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::index
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:35
 * @route '/pengaturan-aplikasi'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/pengaturan-aplikasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::index
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:35
 * @route '/pengaturan-aplikasi'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::index
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:35
 * @route '/pengaturan-aplikasi'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::index
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:35
 * @route '/pengaturan-aplikasi'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::update
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:139
 * @route '/pengaturan-aplikasi'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/pengaturan-aplikasi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::update
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:139
 * @route '/pengaturan-aplikasi'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::update
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:139
 * @route '/pengaturan-aplikasi'
 */
update.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::updateSettings
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:93
 * @route '/pengaturan-aplikasi/settings'
 */
export const updateSettings = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateSettings.url(options),
    method: 'post',
})

updateSettings.definition = {
    methods: ["post"],
    url: '/pengaturan-aplikasi/settings',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::updateSettings
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:93
 * @route '/pengaturan-aplikasi/settings'
 */
updateSettings.url = (options?: RouteQueryOptions) => {
    return updateSettings.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::updateSettings
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:93
 * @route '/pengaturan-aplikasi/settings'
 */
updateSettings.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateSettings.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::importMethod
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:207
 * @route '/pengaturan-aplikasi/import'
 */
export const importMethod = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

importMethod.definition = {
    methods: ["post"],
    url: '/pengaturan-aplikasi/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::importMethod
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:207
 * @route '/pengaturan-aplikasi/import'
 */
importMethod.url = (options?: RouteQueryOptions) => {
    return importMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::importMethod
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:207
 * @route '/pengaturan-aplikasi/import'
 */
importMethod.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::exportMethod
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:223
 * @route '/pengaturan-aplikasi/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/pengaturan-aplikasi/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::exportMethod
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:223
 * @route '/pengaturan-aplikasi/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::exportMethod
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:223
 * @route '/pengaturan-aplikasi/export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Admin\PengaturanAplikasiController::exportMethod
 * @see app/Http/Controllers/Rilt/Admin/PengaturanAplikasiController.php:223
 * @route '/pengaturan-aplikasi/export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})
const PengaturanAplikasiController = { index, update, updateSettings, importMethod, exportMethod, import: importMethod, export: exportMethod }

export default PengaturanAplikasiController
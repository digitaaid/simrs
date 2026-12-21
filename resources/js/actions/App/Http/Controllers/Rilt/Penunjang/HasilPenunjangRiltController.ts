import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::cariPasien
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:158
 * @route '/rilt/penunjang/api/pasien'
 */
export const cariPasien = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariPasien.url(options),
    method: 'get',
})

cariPasien.definition = {
    methods: ["get","head"],
    url: '/rilt/penunjang/api/pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::cariPasien
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:158
 * @route '/rilt/penunjang/api/pasien'
 */
cariPasien.url = (options?: RouteQueryOptions) => {
    return cariPasien.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::cariPasien
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:158
 * @route '/rilt/penunjang/api/pasien'
 */
cariPasien.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cariPasien.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::cariPasien
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:158
 * @route '/rilt/penunjang/api/pasien'
 */
cariPasien.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cariPasien.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:68
 * @route '/rilt/laboratorium'
 */
const indexa0b04b4658f0beb5ccdf427d8f13af7c = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexa0b04b4658f0beb5ccdf427d8f13af7c.url(options),
    method: 'get',
})

indexa0b04b4658f0beb5ccdf427d8f13af7c.definition = {
    methods: ["get","head"],
    url: '/rilt/laboratorium',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:68
 * @route '/rilt/laboratorium'
 */
indexa0b04b4658f0beb5ccdf427d8f13af7c.url = (options?: RouteQueryOptions) => {
    return indexa0b04b4658f0beb5ccdf427d8f13af7c.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:68
 * @route '/rilt/laboratorium'
 */
indexa0b04b4658f0beb5ccdf427d8f13af7c.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexa0b04b4658f0beb5ccdf427d8f13af7c.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:68
 * @route '/rilt/laboratorium'
 */
indexa0b04b4658f0beb5ccdf427d8f13af7c.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: indexa0b04b4658f0beb5ccdf427d8f13af7c.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:68
 * @route '/rilt/radiologi'
 */
const index6631c008c4269160b9cfe07874ed7117 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index6631c008c4269160b9cfe07874ed7117.url(options),
    method: 'get',
})

index6631c008c4269160b9cfe07874ed7117.definition = {
    methods: ["get","head"],
    url: '/rilt/radiologi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:68
 * @route '/rilt/radiologi'
 */
index6631c008c4269160b9cfe07874ed7117.url = (options?: RouteQueryOptions) => {
    return index6631c008c4269160b9cfe07874ed7117.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:68
 * @route '/rilt/radiologi'
 */
index6631c008c4269160b9cfe07874ed7117.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index6631c008c4269160b9cfe07874ed7117.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:68
 * @route '/rilt/radiologi'
 */
index6631c008c4269160b9cfe07874ed7117.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index6631c008c4269160b9cfe07874ed7117.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:68
 * @route '/rilt/penunjang-lainnya'
 */
const index788faa525cadde8f56a3cd39a06e5b1f = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index788faa525cadde8f56a3cd39a06e5b1f.url(options),
    method: 'get',
})

index788faa525cadde8f56a3cd39a06e5b1f.definition = {
    methods: ["get","head"],
    url: '/rilt/penunjang-lainnya',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:68
 * @route '/rilt/penunjang-lainnya'
 */
index788faa525cadde8f56a3cd39a06e5b1f.url = (options?: RouteQueryOptions) => {
    return index788faa525cadde8f56a3cd39a06e5b1f.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:68
 * @route '/rilt/penunjang-lainnya'
 */
index788faa525cadde8f56a3cd39a06e5b1f.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index788faa525cadde8f56a3cd39a06e5b1f.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::index
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:68
 * @route '/rilt/penunjang-lainnya'
 */
index788faa525cadde8f56a3cd39a06e5b1f.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index788faa525cadde8f56a3cd39a06e5b1f.url(options),
    method: 'head',
})

/**
* Multiple routes resolve to \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::index, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `index['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
export const index = {
    '/rilt/laboratorium': indexa0b04b4658f0beb5ccdf427d8f13af7c,
    '/rilt/radiologi': index6631c008c4269160b9cfe07874ed7117,
    '/rilt/penunjang-lainnya': index788faa525cadde8f56a3cd39a06e5b1f,
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:136
 * @route '/rilt/laboratorium'
 */
const storea0b04b4658f0beb5ccdf427d8f13af7c = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storea0b04b4658f0beb5ccdf427d8f13af7c.url(options),
    method: 'post',
})

storea0b04b4658f0beb5ccdf427d8f13af7c.definition = {
    methods: ["post"],
    url: '/rilt/laboratorium',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:136
 * @route '/rilt/laboratorium'
 */
storea0b04b4658f0beb5ccdf427d8f13af7c.url = (options?: RouteQueryOptions) => {
    return storea0b04b4658f0beb5ccdf427d8f13af7c.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:136
 * @route '/rilt/laboratorium'
 */
storea0b04b4658f0beb5ccdf427d8f13af7c.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storea0b04b4658f0beb5ccdf427d8f13af7c.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:136
 * @route '/rilt/radiologi'
 */
const store6631c008c4269160b9cfe07874ed7117 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store6631c008c4269160b9cfe07874ed7117.url(options),
    method: 'post',
})

store6631c008c4269160b9cfe07874ed7117.definition = {
    methods: ["post"],
    url: '/rilt/radiologi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:136
 * @route '/rilt/radiologi'
 */
store6631c008c4269160b9cfe07874ed7117.url = (options?: RouteQueryOptions) => {
    return store6631c008c4269160b9cfe07874ed7117.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:136
 * @route '/rilt/radiologi'
 */
store6631c008c4269160b9cfe07874ed7117.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store6631c008c4269160b9cfe07874ed7117.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:136
 * @route '/rilt/penunjang-lainnya'
 */
const store788faa525cadde8f56a3cd39a06e5b1f = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store788faa525cadde8f56a3cd39a06e5b1f.url(options),
    method: 'post',
})

store788faa525cadde8f56a3cd39a06e5b1f.definition = {
    methods: ["post"],
    url: '/rilt/penunjang-lainnya',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:136
 * @route '/rilt/penunjang-lainnya'
 */
store788faa525cadde8f56a3cd39a06e5b1f.url = (options?: RouteQueryOptions) => {
    return store788faa525cadde8f56a3cd39a06e5b1f.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::store
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:136
 * @route '/rilt/penunjang-lainnya'
 */
store788faa525cadde8f56a3cd39a06e5b1f.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store788faa525cadde8f56a3cd39a06e5b1f.url(options),
    method: 'post',
})

/**
* Multiple routes resolve to \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::store, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `store['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
export const store = {
    '/rilt/laboratorium': storea0b04b4658f0beb5ccdf427d8f13af7c,
    '/rilt/radiologi': store6631c008c4269160b9cfe07874ed7117,
    '/rilt/penunjang-lainnya': store788faa525cadde8f56a3cd39a06e5b1f,
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:182
 * @route '/rilt/laboratorium/export'
 */
const exportMethod391a039b32ab1830f133a5e26b602d9c = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod391a039b32ab1830f133a5e26b602d9c.url(options),
    method: 'get',
})

exportMethod391a039b32ab1830f133a5e26b602d9c.definition = {
    methods: ["get","head"],
    url: '/rilt/laboratorium/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:182
 * @route '/rilt/laboratorium/export'
 */
exportMethod391a039b32ab1830f133a5e26b602d9c.url = (options?: RouteQueryOptions) => {
    return exportMethod391a039b32ab1830f133a5e26b602d9c.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:182
 * @route '/rilt/laboratorium/export'
 */
exportMethod391a039b32ab1830f133a5e26b602d9c.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod391a039b32ab1830f133a5e26b602d9c.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:182
 * @route '/rilt/laboratorium/export'
 */
exportMethod391a039b32ab1830f133a5e26b602d9c.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod391a039b32ab1830f133a5e26b602d9c.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:182
 * @route '/rilt/radiologi/export'
 */
const exportMethod62c63edc6e9291ea1a557bda913cd515 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod62c63edc6e9291ea1a557bda913cd515.url(options),
    method: 'get',
})

exportMethod62c63edc6e9291ea1a557bda913cd515.definition = {
    methods: ["get","head"],
    url: '/rilt/radiologi/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:182
 * @route '/rilt/radiologi/export'
 */
exportMethod62c63edc6e9291ea1a557bda913cd515.url = (options?: RouteQueryOptions) => {
    return exportMethod62c63edc6e9291ea1a557bda913cd515.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:182
 * @route '/rilt/radiologi/export'
 */
exportMethod62c63edc6e9291ea1a557bda913cd515.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod62c63edc6e9291ea1a557bda913cd515.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:182
 * @route '/rilt/radiologi/export'
 */
exportMethod62c63edc6e9291ea1a557bda913cd515.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod62c63edc6e9291ea1a557bda913cd515.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:182
 * @route '/rilt/penunjang-lainnya/export'
 */
const exportMethodeafc28c9b6e3e2c7db9650f7ac119a54 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethodeafc28c9b6e3e2c7db9650f7ac119a54.url(options),
    method: 'get',
})

exportMethodeafc28c9b6e3e2c7db9650f7ac119a54.definition = {
    methods: ["get","head"],
    url: '/rilt/penunjang-lainnya/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:182
 * @route '/rilt/penunjang-lainnya/export'
 */
exportMethodeafc28c9b6e3e2c7db9650f7ac119a54.url = (options?: RouteQueryOptions) => {
    return exportMethodeafc28c9b6e3e2c7db9650f7ac119a54.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:182
 * @route '/rilt/penunjang-lainnya/export'
 */
exportMethodeafc28c9b6e3e2c7db9650f7ac119a54.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethodeafc28c9b6e3e2c7db9650f7ac119a54.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::exportMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:182
 * @route '/rilt/penunjang-lainnya/export'
 */
exportMethodeafc28c9b6e3e2c7db9650f7ac119a54.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethodeafc28c9b6e3e2c7db9650f7ac119a54.url(options),
    method: 'head',
})

/**
* Multiple routes resolve to \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::export, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `exportMethod['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
export const exportMethod = {
    '/rilt/laboratorium/export': exportMethod391a039b32ab1830f133a5e26b602d9c,
    '/rilt/radiologi/export': exportMethod62c63edc6e9291ea1a557bda913cd515,
    '/rilt/penunjang-lainnya/export': exportMethodeafc28c9b6e3e2c7db9650f7ac119a54,
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:198
 * @route '/rilt/laboratorium/import'
 */
const importMethodeb0ee15e13db18624984d1dc3e2b491f = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethodeb0ee15e13db18624984d1dc3e2b491f.url(options),
    method: 'post',
})

importMethodeb0ee15e13db18624984d1dc3e2b491f.definition = {
    methods: ["post"],
    url: '/rilt/laboratorium/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:198
 * @route '/rilt/laboratorium/import'
 */
importMethodeb0ee15e13db18624984d1dc3e2b491f.url = (options?: RouteQueryOptions) => {
    return importMethodeb0ee15e13db18624984d1dc3e2b491f.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:198
 * @route '/rilt/laboratorium/import'
 */
importMethodeb0ee15e13db18624984d1dc3e2b491f.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethodeb0ee15e13db18624984d1dc3e2b491f.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:198
 * @route '/rilt/radiologi/import'
 */
const importMethode1b4431dd100cff017e371ff51a83fcc = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethode1b4431dd100cff017e371ff51a83fcc.url(options),
    method: 'post',
})

importMethode1b4431dd100cff017e371ff51a83fcc.definition = {
    methods: ["post"],
    url: '/rilt/radiologi/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:198
 * @route '/rilt/radiologi/import'
 */
importMethode1b4431dd100cff017e371ff51a83fcc.url = (options?: RouteQueryOptions) => {
    return importMethode1b4431dd100cff017e371ff51a83fcc.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:198
 * @route '/rilt/radiologi/import'
 */
importMethode1b4431dd100cff017e371ff51a83fcc.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethode1b4431dd100cff017e371ff51a83fcc.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:198
 * @route '/rilt/penunjang-lainnya/import'
 */
const importMethod4ab532a794b649a9642b0881420965f2 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod4ab532a794b649a9642b0881420965f2.url(options),
    method: 'post',
})

importMethod4ab532a794b649a9642b0881420965f2.definition = {
    methods: ["post"],
    url: '/rilt/penunjang-lainnya/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:198
 * @route '/rilt/penunjang-lainnya/import'
 */
importMethod4ab532a794b649a9642b0881420965f2.url = (options?: RouteQueryOptions) => {
    return importMethod4ab532a794b649a9642b0881420965f2.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::importMethod
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:198
 * @route '/rilt/penunjang-lainnya/import'
 */
importMethod4ab532a794b649a9642b0881420965f2.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importMethod4ab532a794b649a9642b0881420965f2.url(options),
    method: 'post',
})

/**
* Multiple routes resolve to \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::import, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `importMethod['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
export const importMethod = {
    '/rilt/laboratorium/import': importMethodeb0ee15e13db18624984d1dc3e2b491f,
    '/rilt/radiologi/import': importMethode1b4431dd100cff017e371ff51a83fcc,
    '/rilt/penunjang-lainnya/import': importMethod4ab532a794b649a9642b0881420965f2,
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:141
 * @route '/rilt/laboratorium/{id}'
 */
const update52966f2514981facc735d714c451a9de = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update52966f2514981facc735d714c451a9de.url(args, options),
    method: 'post',
})

update52966f2514981facc735d714c451a9de.definition = {
    methods: ["post"],
    url: '/rilt/laboratorium/{id}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:141
 * @route '/rilt/laboratorium/{id}'
 */
update52966f2514981facc735d714c451a9de.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return update52966f2514981facc735d714c451a9de.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:141
 * @route '/rilt/laboratorium/{id}'
 */
update52966f2514981facc735d714c451a9de.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update52966f2514981facc735d714c451a9de.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:141
 * @route '/rilt/radiologi/{id}'
 */
const update31049ef9c2279693c24d479e9c8f7103 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update31049ef9c2279693c24d479e9c8f7103.url(args, options),
    method: 'post',
})

update31049ef9c2279693c24d479e9c8f7103.definition = {
    methods: ["post"],
    url: '/rilt/radiologi/{id}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:141
 * @route '/rilt/radiologi/{id}'
 */
update31049ef9c2279693c24d479e9c8f7103.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return update31049ef9c2279693c24d479e9c8f7103.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:141
 * @route '/rilt/radiologi/{id}'
 */
update31049ef9c2279693c24d479e9c8f7103.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update31049ef9c2279693c24d479e9c8f7103.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:141
 * @route '/rilt/penunjang-lainnya/{id}'
 */
const updatee24694eb1154beada16b44eeae9f8a59 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatee24694eb1154beada16b44eeae9f8a59.url(args, options),
    method: 'post',
})

updatee24694eb1154beada16b44eeae9f8a59.definition = {
    methods: ["post"],
    url: '/rilt/penunjang-lainnya/{id}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:141
 * @route '/rilt/penunjang-lainnya/{id}'
 */
updatee24694eb1154beada16b44eeae9f8a59.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return updatee24694eb1154beada16b44eeae9f8a59.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::update
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:141
 * @route '/rilt/penunjang-lainnya/{id}'
 */
updatee24694eb1154beada16b44eeae9f8a59.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatee24694eb1154beada16b44eeae9f8a59.url(args, options),
    method: 'post',
})

/**
* Multiple routes resolve to \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::update, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `update['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
export const update = {
    '/rilt/laboratorium/{id}': update52966f2514981facc735d714c451a9de,
    '/rilt/radiologi/{id}': update31049ef9c2279693c24d479e9c8f7103,
    '/rilt/penunjang-lainnya/{id}': updatee24694eb1154beada16b44eeae9f8a59,
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:146
 * @route '/rilt/laboratorium/{id}'
 */
const destroy52966f2514981facc735d714c451a9de = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy52966f2514981facc735d714c451a9de.url(args, options),
    method: 'delete',
})

destroy52966f2514981facc735d714c451a9de.definition = {
    methods: ["delete"],
    url: '/rilt/laboratorium/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:146
 * @route '/rilt/laboratorium/{id}'
 */
destroy52966f2514981facc735d714c451a9de.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return destroy52966f2514981facc735d714c451a9de.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:146
 * @route '/rilt/laboratorium/{id}'
 */
destroy52966f2514981facc735d714c451a9de.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy52966f2514981facc735d714c451a9de.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:146
 * @route '/rilt/radiologi/{id}'
 */
const destroy31049ef9c2279693c24d479e9c8f7103 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy31049ef9c2279693c24d479e9c8f7103.url(args, options),
    method: 'delete',
})

destroy31049ef9c2279693c24d479e9c8f7103.definition = {
    methods: ["delete"],
    url: '/rilt/radiologi/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:146
 * @route '/rilt/radiologi/{id}'
 */
destroy31049ef9c2279693c24d479e9c8f7103.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return destroy31049ef9c2279693c24d479e9c8f7103.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:146
 * @route '/rilt/radiologi/{id}'
 */
destroy31049ef9c2279693c24d479e9c8f7103.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy31049ef9c2279693c24d479e9c8f7103.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:146
 * @route '/rilt/penunjang-lainnya/{id}'
 */
const destroye24694eb1154beada16b44eeae9f8a59 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroye24694eb1154beada16b44eeae9f8a59.url(args, options),
    method: 'delete',
})

destroye24694eb1154beada16b44eeae9f8a59.definition = {
    methods: ["delete"],
    url: '/rilt/penunjang-lainnya/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:146
 * @route '/rilt/penunjang-lainnya/{id}'
 */
destroye24694eb1154beada16b44eeae9f8a59.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return destroye24694eb1154beada16b44eeae9f8a59.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::destroy
 * @see app/Http/Controllers/Rilt/Penunjang/HasilPenunjangRiltController.php:146
 * @route '/rilt/penunjang-lainnya/{id}'
 */
destroye24694eb1154beada16b44eeae9f8a59.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroye24694eb1154beada16b44eeae9f8a59.url(args, options),
    method: 'delete',
})

/**
* Multiple routes resolve to \App\Http\Controllers\Rilt\Penunjang\HasilPenunjangRiltController::destroy, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `destroy['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
export const destroy = {
    '/rilt/laboratorium/{id}': destroy52966f2514981facc735d714c451a9de,
    '/rilt/radiologi/{id}': destroy31049ef9c2279693c24d479e9c8f7103,
    '/rilt/penunjang-lainnya/{id}': destroye24694eb1154beada16b44eeae9f8a59,
}

const HasilPenunjangRiltController = { cariPasien, index, store, exportMethod, importMethod, update, destroy, export: exportMethod, import: importMethod }

export default HasilPenunjangRiltController
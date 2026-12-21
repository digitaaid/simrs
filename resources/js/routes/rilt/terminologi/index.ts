import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \Illuminate\Routing\RedirectController::__invoke
 * @see vendor/laravel/framework/src/Illuminate/Routing/RedirectController.php:17
 * @route '/rilt/terminologi'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head","post","put","patch","delete","options","query"],
    url: '/rilt/terminologi',
} satisfies RouteDefinition<["get","head","post","put","patch","delete","options","query"]>

/**
* @see \Illuminate\Routing\RedirectController::__invoke
 * @see vendor/laravel/framework/src/Illuminate/Routing/RedirectController.php:17
 * @route '/rilt/terminologi'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Illuminate\Routing\RedirectController::__invoke
 * @see vendor/laravel/framework/src/Illuminate/Routing/RedirectController.php:17
 * @route '/rilt/terminologi'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \Illuminate\Routing\RedirectController::__invoke
 * @see vendor/laravel/framework/src/Illuminate/Routing/RedirectController.php:17
 * @route '/rilt/terminologi'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})
/**
* @see \Illuminate\Routing\RedirectController::__invoke
 * @see vendor/laravel/framework/src/Illuminate/Routing/RedirectController.php:17
 * @route '/rilt/terminologi'
 */
index.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: index.url(options),
    method: 'post',
})
/**
* @see \Illuminate\Routing\RedirectController::__invoke
 * @see vendor/laravel/framework/src/Illuminate/Routing/RedirectController.php:17
 * @route '/rilt/terminologi'
 */
index.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: index.url(options),
    method: 'put',
})
/**
* @see \Illuminate\Routing\RedirectController::__invoke
 * @see vendor/laravel/framework/src/Illuminate/Routing/RedirectController.php:17
 * @route '/rilt/terminologi'
 */
index.patch = (options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: index.url(options),
    method: 'patch',
})
/**
* @see \Illuminate\Routing\RedirectController::__invoke
 * @see vendor/laravel/framework/src/Illuminate/Routing/RedirectController.php:17
 * @route '/rilt/terminologi'
 */
index.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: index.url(options),
    method: 'delete',
})
/**
* @see \Illuminate\Routing\RedirectController::__invoke
 * @see vendor/laravel/framework/src/Illuminate/Routing/RedirectController.php:17
 * @route '/rilt/terminologi'
 */
index.options = (options?: RouteQueryOptions): RouteDefinition<'options'> => ({
    url: index.url(options),
    method: 'options',
})
/**
* @see \Illuminate\Routing\RedirectController::__invoke
 * @see vendor/laravel/framework/src/Illuminate/Routing/RedirectController.php:17
 * @route '/rilt/terminologi'
 */
index.query = (options?: RouteQueryOptions): RouteDefinition<'query'> => ({
    url: index.url(options),
    method: 'query',
})

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::snomed
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/snomed'
 */
export const snomed = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: snomed.url(options),
    method: 'get',
})

snomed.definition = {
    methods: ["get","head"],
    url: '/rilt/terminologi/snomed',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::snomed
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/snomed'
 */
snomed.url = (options?: RouteQueryOptions) => {
    return snomed.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::snomed
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/snomed'
 */
snomed.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: snomed.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\TerminologiController::snomed
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/snomed'
 */
snomed.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: snomed.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::kfa
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/kfa'
 */
export const kfa = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kfa.url(options),
    method: 'get',
})

kfa.definition = {
    methods: ["get","head"],
    url: '/rilt/terminologi/kfa',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::kfa
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/kfa'
 */
kfa.url = (options?: RouteQueryOptions) => {
    return kfa.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::kfa
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/kfa'
 */
kfa.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kfa.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\TerminologiController::kfa
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/kfa'
 */
kfa.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: kfa.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::loinc
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/loinc'
 */
export const loinc = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: loinc.url(options),
    method: 'get',
})

loinc.definition = {
    methods: ["get","head"],
    url: '/rilt/terminologi/loinc',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::loinc
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/loinc'
 */
loinc.url = (options?: RouteQueryOptions) => {
    return loinc.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::loinc
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/loinc'
 */
loinc.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: loinc.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\TerminologiController::loinc
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/loinc'
 */
loinc.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: loinc.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::kptl
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/kptl'
 */
export const kptl = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kptl.url(options),
    method: 'get',
})

kptl.definition = {
    methods: ["get","head"],
    url: '/rilt/terminologi/kptl',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::kptl
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/kptl'
 */
kptl.url = (options?: RouteQueryOptions) => {
    return kptl.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::kptl
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/kptl'
 */
kptl.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: kptl.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\TerminologiController::kptl
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/kptl'
 */
kptl.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: kptl.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::icd10
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/icd-10'
 */
export const icd10 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: icd10.url(options),
    method: 'get',
})

icd10.definition = {
    methods: ["get","head"],
    url: '/rilt/terminologi/icd-10',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::icd10
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/icd-10'
 */
icd10.url = (options?: RouteQueryOptions) => {
    return icd10.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::icd10
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/icd-10'
 */
icd10.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: icd10.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\TerminologiController::icd10
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/icd-10'
 */
icd10.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: icd10.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::icd9
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/icd-9'
 */
export const icd9 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: icd9.url(options),
    method: 'get',
})

icd9.definition = {
    methods: ["get","head"],
    url: '/rilt/terminologi/icd-9',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::icd9
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/icd-9'
 */
icd9.url = (options?: RouteQueryOptions) => {
    return icd9.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::icd9
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/icd-9'
 */
icd9.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: icd9.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\TerminologiController::icd9
 * @see app/Http/Controllers/Rilt/TerminologiController.php:16
 * @route '/rilt/terminologi/icd-9'
 */
icd9.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: icd9.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::testKoneksi
 * @see app/Http/Controllers/Rilt/TerminologiController.php:28
 * @route '/rilt/terminologi/test-koneksi'
 */
export const testKoneksi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

testKoneksi.definition = {
    methods: ["post"],
    url: '/rilt/terminologi/test-koneksi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::testKoneksi
 * @see app/Http/Controllers/Rilt/TerminologiController.php:28
 * @route '/rilt/terminologi/test-koneksi'
 */
testKoneksi.url = (options?: RouteQueryOptions) => {
    return testKoneksi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::testKoneksi
 * @see app/Http/Controllers/Rilt/TerminologiController.php:28
 * @route '/rilt/terminologi/test-koneksi'
 */
testKoneksi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: testKoneksi.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::search
 * @see app/Http/Controllers/Rilt/TerminologiController.php:46
 * @route '/rilt/terminologi/search'
 */
export const search = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: search.url(options),
    method: 'post',
})

search.definition = {
    methods: ["post"],
    url: '/rilt/terminologi/search',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::search
 * @see app/Http/Controllers/Rilt/TerminologiController.php:46
 * @route '/rilt/terminologi/search'
 */
search.url = (options?: RouteQueryOptions) => {
    return search.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::search
 * @see app/Http/Controllers/Rilt/TerminologiController.php:46
 * @route '/rilt/terminologi/search'
 */
search.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: search.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::lookup
 * @see app/Http/Controllers/Rilt/TerminologiController.php:94
 * @route '/rilt/terminologi/lookup'
 */
export const lookup = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookup.url(options),
    method: 'post',
})

lookup.definition = {
    methods: ["post"],
    url: '/rilt/terminologi/lookup',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::lookup
 * @see app/Http/Controllers/Rilt/TerminologiController.php:94
 * @route '/rilt/terminologi/lookup'
 */
lookup.url = (options?: RouteQueryOptions) => {
    return lookup.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\TerminologiController::lookup
 * @see app/Http/Controllers/Rilt/TerminologiController.php:94
 * @route '/rilt/terminologi/lookup'
 */
lookup.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookup.url(options),
    method: 'post',
})
const terminologi = {
    index: Object.assign(index, index),
snomed: Object.assign(snomed, snomed),
kfa: Object.assign(kfa, kfa),
loinc: Object.assign(loinc, loinc),
kptl: Object.assign(kptl, kptl),
icd10: Object.assign(icd10, icd10),
icd9: Object.assign(icd9, icd9),
testKoneksi: Object.assign(testKoneksi, testKoneksi),
search: Object.assign(search, search),
lookup: Object.assign(lookup, lookup),
}

export default terminologi
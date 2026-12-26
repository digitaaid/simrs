import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import updatePulang7f4b6e from './update-pulang'
import internalF89d8f from './internal'
import persetujuan from './persetujuan'
import fingerprint from './fingerprint'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::detail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1752
 * @route '/bpjs/vclaim/sep/detail'
 */
export const detail = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: detail.url(options),
    method: 'post',
})

detail.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/detail',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::detail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1752
 * @route '/bpjs/vclaim/sep/detail'
 */
detail.url = (options?: RouteQueryOptions) => {
    return detail.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::detail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1752
 * @route '/bpjs/vclaim/sep/detail'
 */
detail.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: detail.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lastByRujukan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1780
 * @route '/bpjs/vclaim/sep/last-by-rujukan'
 */
export const lastByRujukan = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lastByRujukan.url(options),
    method: 'post',
})

lastByRujukan.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/last-by-rujukan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lastByRujukan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1780
 * @route '/bpjs/vclaim/sep/last-by-rujukan'
 */
lastByRujukan.url = (options?: RouteQueryOptions) => {
    return lastByRujukan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::lastByRujukan
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1780
 * @route '/bpjs/vclaim/sep/last-by-rujukan'
 */
lastByRujukan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lastByRujukan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::insert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1808
 * @route '/bpjs/vclaim/sep/insert'
 */
export const insert = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: insert.url(options),
    method: 'post',
})

insert.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/insert',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::insert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1808
 * @route '/bpjs/vclaim/sep/insert'
 */
insert.url = (options?: RouteQueryOptions) => {
    return insert.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::insert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1808
 * @route '/bpjs/vclaim/sep/insert'
 */
insert.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: insert.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1876
 * @route '/bpjs/vclaim/sep/update'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/update',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1876
 * @route '/bpjs/vclaim/sep/update'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1876
 * @route '/bpjs/vclaim/sep/update'
 */
update.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::updatePulang
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1973
 * @route '/bpjs/vclaim/sep/update-pulang'
 */
export const updatePulang = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePulang.url(options),
    method: 'post',
})

updatePulang.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/update-pulang',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::updatePulang
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1973
 * @route '/bpjs/vclaim/sep/update-pulang'
 */
updatePulang.url = (options?: RouteQueryOptions) => {
    return updatePulang.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::updatePulang
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1973
 * @route '/bpjs/vclaim/sep/update-pulang'
 */
updatePulang.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updatePulang.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2054
 * @route '/bpjs/vclaim/sep'
 */
export const deleteMethod = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(options),
    method: 'delete',
})

deleteMethod.definition = {
    methods: ["delete"],
    url: '/bpjs/vclaim/sep',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2054
 * @route '/bpjs/vclaim/sep'
 */
deleteMethod.url = (options?: RouteQueryOptions) => {
    return deleteMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2054
 * @route '/bpjs/vclaim/sep'
 */
deleteMethod.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::internal
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2085
 * @route '/bpjs/vclaim/sep/internal'
 */
export const internal = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: internal.url(options),
    method: 'post',
})

internal.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/internal',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::internal
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2085
 * @route '/bpjs/vclaim/sep/internal'
 */
internal.url = (options?: RouteQueryOptions) => {
    return internal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::internal
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2085
 * @route '/bpjs/vclaim/sep/internal'
 */
internal.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: internal.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::inacbg
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2152
 * @route '/bpjs/vclaim/sep/inacbg'
 */
export const inacbg = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: inacbg.url(options),
    method: 'post',
})

inacbg.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/inacbg',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::inacbg
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2152
 * @route '/bpjs/vclaim/sep/inacbg'
 */
inacbg.url = (options?: RouteQueryOptions) => {
    return inacbg.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::inacbg
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2152
 * @route '/bpjs/vclaim/sep/inacbg'
 */
inacbg.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: inacbg.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suplesiJr
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2180
 * @route '/bpjs/vclaim/sep/suplesi-jr'
 */
export const suplesiJr = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suplesiJr.url(options),
    method: 'post',
})

suplesiJr.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/suplesi-jr',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suplesiJr
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2180
 * @route '/bpjs/vclaim/sep/suplesi-jr'
 */
suplesiJr.url = (options?: RouteQueryOptions) => {
    return suplesiJr.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::suplesiJr
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2180
 * @route '/bpjs/vclaim/sep/suplesi-jr'
 */
suplesiJr.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: suplesiJr.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::kllInduk
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2211
 * @route '/bpjs/vclaim/sep/kll-induk'
 */
export const kllInduk = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: kllInduk.url(options),
    method: 'post',
})

kllInduk.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/sep/kll-induk',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::kllInduk
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2211
 * @route '/bpjs/vclaim/sep/kll-induk'
 */
kllInduk.url = (options?: RouteQueryOptions) => {
    return kllInduk.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::kllInduk
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:2211
 * @route '/bpjs/vclaim/sep/kll-induk'
 */
kllInduk.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: kllInduk.url(options),
    method: 'post',
})
const sep = {
    detail: Object.assign(detail, detail),
lastByRujukan: Object.assign(lastByRujukan, lastByRujukan),
insert: Object.assign(insert, insert),
update: Object.assign(update, update),
updatePulang: Object.assign(updatePulang, updatePulang7f4b6e),
delete: Object.assign(deleteMethod, deleteMethod),
internal: Object.assign(internal, internalF89d8f),
inacbg: Object.assign(inacbg, inacbg),
suplesiJr: Object.assign(suplesiJr, suplesiJr),
kllInduk: Object.assign(kllInduk, kllInduk),
persetujuan: Object.assign(persetujuan, persetujuan),
fingerprint: Object.assign(fingerprint, fingerprint),
}

export default sep
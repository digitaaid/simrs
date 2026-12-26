import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import spri from './spri'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::detail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:820
 * @route '/bpjs/vclaim/surat-kontrol/detail'
 */
export const detail = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: detail.url(options),
    method: 'post',
})

detail.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/surat-kontrol/detail',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::detail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:820
 * @route '/bpjs/vclaim/surat-kontrol/detail'
 */
detail.url = (options?: RouteQueryOptions) => {
    return detail.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::detail
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:820
 * @route '/bpjs/vclaim/surat-kontrol/detail'
 */
detail.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: detail.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::cariSep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:849
 * @route '/bpjs/vclaim/surat-kontrol/cari-sep'
 */
export const cariSep = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cariSep.url(options),
    method: 'post',
})

cariSep.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/surat-kontrol/cari-sep',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::cariSep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:849
 * @route '/bpjs/vclaim/surat-kontrol/cari-sep'
 */
cariSep.url = (options?: RouteQueryOptions) => {
    return cariSep.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::cariSep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:849
 * @route '/bpjs/vclaim/surat-kontrol/cari-sep'
 */
cariSep.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: cariSep.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::byNoka
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:878
 * @route '/bpjs/vclaim/surat-kontrol/by-noka'
 */
export const byNoka = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: byNoka.url(options),
    method: 'post',
})

byNoka.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/surat-kontrol/by-noka',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::byNoka
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:878
 * @route '/bpjs/vclaim/surat-kontrol/by-noka'
 */
byNoka.url = (options?: RouteQueryOptions) => {
    return byNoka.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::byNoka
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:878
 * @route '/bpjs/vclaim/surat-kontrol/by-noka'
 */
byNoka.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: byNoka.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::poli
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:918
 * @route '/bpjs/vclaim/surat-kontrol/poli'
 */
export const poli = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: poli.url(options),
    method: 'post',
})

poli.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/surat-kontrol/poli',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::poli
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:918
 * @route '/bpjs/vclaim/surat-kontrol/poli'
 */
poli.url = (options?: RouteQueryOptions) => {
    return poli.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::poli
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:918
 * @route '/bpjs/vclaim/surat-kontrol/poli'
 */
poli.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: poli.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::dokter
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:954
 * @route '/bpjs/vclaim/surat-kontrol/dokter'
 */
export const dokter = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: dokter.url(options),
    method: 'post',
})

dokter.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/surat-kontrol/dokter',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::dokter
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:954
 * @route '/bpjs/vclaim/surat-kontrol/dokter'
 */
dokter.url = (options?: RouteQueryOptions) => {
    return dokter.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::dokter
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:954
 * @route '/bpjs/vclaim/surat-kontrol/dokter'
 */
dokter.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: dokter.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::insert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:991
 * @route '/bpjs/vclaim/surat-kontrol/insert'
 */
export const insert = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: insert.url(options),
    method: 'post',
})

insert.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/surat-kontrol/insert',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::insert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:991
 * @route '/bpjs/vclaim/surat-kontrol/insert'
 */
insert.url = (options?: RouteQueryOptions) => {
    return insert.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::insert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:991
 * @route '/bpjs/vclaim/surat-kontrol/insert'
 */
insert.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: insert.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1038
 * @route '/bpjs/vclaim/surat-kontrol/update'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/surat-kontrol/update',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1038
 * @route '/bpjs/vclaim/surat-kontrol/update'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1038
 * @route '/bpjs/vclaim/surat-kontrol/update'
 */
update.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:789
 * @route '/bpjs/vclaim/surat-kontrol'
 */
export const deleteMethod = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(options),
    method: 'delete',
})

deleteMethod.definition = {
    methods: ["delete"],
    url: '/bpjs/vclaim/surat-kontrol',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:789
 * @route '/bpjs/vclaim/surat-kontrol'
 */
deleteMethod.url = (options?: RouteQueryOptions) => {
    return deleteMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:789
 * @route '/bpjs/vclaim/surat-kontrol'
 */
deleteMethod.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(options),
    method: 'delete',
})
const suratkontrol = {
    detail: Object.assign(detail, detail),
cariSep: Object.assign(cariSep, cariSep),
byNoka: Object.assign(byNoka, byNoka),
poli: Object.assign(poli, poli),
dokter: Object.assign(dokter, dokter),
insert: Object.assign(insert, insert),
update: Object.assign(update, update),
spri: Object.assign(spri, spri),
delete: Object.assign(deleteMethod, deleteMethod),
}

export default suratkontrol
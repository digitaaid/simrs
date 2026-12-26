import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
import keluar from './keluar'
import khusus from './khusus'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::insert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1245
 * @route '/bpjs/vclaim/rujukan/insert'
 */
export const insert = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: insert.url(options),
    method: 'post',
})

insert.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/rujukan/insert',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::insert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1245
 * @route '/bpjs/vclaim/rujukan/insert'
 */
insert.url = (options?: RouteQueryOptions) => {
    return insert.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::insert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1245
 * @route '/bpjs/vclaim/rujukan/insert'
 */
insert.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: insert.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1294
 * @route '/bpjs/vclaim/rujukan/update'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/rujukan/update',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1294
 * @route '/bpjs/vclaim/rujukan/update'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1294
 * @route '/bpjs/vclaim/rujukan/update'
 */
update.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1343
 * @route '/bpjs/vclaim/rujukan'
 */
export const deleteMethod = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(options),
    method: 'delete',
})

deleteMethod.definition = {
    methods: ["delete"],
    url: '/bpjs/vclaim/rujukan',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1343
 * @route '/bpjs/vclaim/rujukan'
 */
deleteMethod.url = (options?: RouteQueryOptions) => {
    return deleteMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::deleteMethod
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1343
 * @route '/bpjs/vclaim/rujukan'
 */
deleteMethod.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: deleteMethod.url(options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::jumlahSep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1436
 * @route '/bpjs/vclaim/rujukan/jumlah-sep'
 */
export const jumlahSep = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: jumlahSep.url(options),
    method: 'post',
})

jumlahSep.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/rujukan/jumlah-sep',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::jumlahSep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1436
 * @route '/bpjs/vclaim/rujukan/jumlah-sep'
 */
jumlahSep.url = (options?: RouteQueryOptions) => {
    return jumlahSep.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::jumlahSep
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1436
 * @route '/bpjs/vclaim/rujukan/jumlah-sep'
 */
jumlahSep.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: jumlahSep.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::spesialistik
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1570
 * @route '/bpjs/vclaim/rujukan/spesialistik'
 */
export const spesialistik = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: spesialistik.url(options),
    method: 'post',
})

spesialistik.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/rujukan/spesialistik',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::spesialistik
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1570
 * @route '/bpjs/vclaim/rujukan/spesialistik'
 */
spesialistik.url = (options?: RouteQueryOptions) => {
    return spesialistik.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::spesialistik
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1570
 * @route '/bpjs/vclaim/rujukan/spesialistik'
 */
spesialistik.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: spesialistik.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sarana
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1603
 * @route '/bpjs/vclaim/rujukan/sarana'
 */
export const sarana = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sarana.url(options),
    method: 'post',
})

sarana.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/rujukan/sarana',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sarana
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1603
 * @route '/bpjs/vclaim/rujukan/sarana'
 */
sarana.url = (options?: RouteQueryOptions) => {
    return sarana.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::sarana
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1603
 * @route '/bpjs/vclaim/rujukan/sarana'
 */
sarana.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sarana.url(options),
    method: 'post',
})
const rujukan = {
    insert: Object.assign(insert, insert),
update: Object.assign(update, update),
delete: Object.assign(deleteMethod, deleteMethod),
keluar: Object.assign(keluar, keluar),
jumlahSep: Object.assign(jumlahSep, jumlahSep),
khusus: Object.assign(khusus, khusus),
spesialistik: Object.assign(spesialistik, spesialistik),
sarana: Object.assign(sarana, sarana),
}

export default rujukan
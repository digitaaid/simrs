import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::insert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1087
 * @route '/bpjs/vclaim/surat-kontrol/spri/insert'
 */
export const insert = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: insert.url(options),
    method: 'post',
})

insert.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/surat-kontrol/spri/insert',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::insert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1087
 * @route '/bpjs/vclaim/surat-kontrol/spri/insert'
 */
insert.url = (options?: RouteQueryOptions) => {
    return insert.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::insert
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1087
 * @route '/bpjs/vclaim/surat-kontrol/spri/insert'
 */
insert.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: insert.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1123
 * @route '/bpjs/vclaim/surat-kontrol/spri/update'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/bpjs/vclaim/surat-kontrol/spri/update',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1123
 * @route '/bpjs/vclaim/surat-kontrol/spri/update'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\VclaimRiltController::update
 * @see app/Http/Controllers/Rilt/Bpjs/VclaimRiltController.php:1123
 * @route '/bpjs/vclaim/surat-kontrol/spri/update'
 */
update.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})
const spri = {
    insert: Object.assign(insert, insert),
update: Object.assign(update, update),
}

export default spri
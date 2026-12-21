import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::refKelas
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:19
 * @route '/rilt/bpjs/aplicare/refkelas'
 */
export const refKelas = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refKelas.url(options),
    method: 'get',
})

refKelas.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/aplicare/refkelas',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::refKelas
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:19
 * @route '/rilt/bpjs/aplicare/refkelas'
 */
refKelas.url = (options?: RouteQueryOptions) => {
    return refKelas.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::refKelas
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:19
 * @route '/rilt/bpjs/aplicare/refkelas'
 */
refKelas.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: refKelas.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::refKelas
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:19
 * @route '/rilt/bpjs/aplicare/refkelas'
 */
refKelas.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: refKelas.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::ketersediaanKamar
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:36
 * @route '/rilt/bpjs/aplicare/ketersediaankamar'
 */
export const ketersediaanKamar = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ketersediaanKamar.url(options),
    method: 'get',
})

ketersediaanKamar.definition = {
    methods: ["get","head"],
    url: '/rilt/bpjs/aplicare/ketersediaankamar',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::ketersediaanKamar
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:36
 * @route '/rilt/bpjs/aplicare/ketersediaankamar'
 */
ketersediaanKamar.url = (options?: RouteQueryOptions) => {
    return ketersediaanKamar.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::ketersediaanKamar
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:36
 * @route '/rilt/bpjs/aplicare/ketersediaankamar'
 */
ketersediaanKamar.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: ketersediaanKamar.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::ketersediaanKamar
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:36
 * @route '/rilt/bpjs/aplicare/ketersediaankamar'
 */
ketersediaanKamar.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: ketersediaanKamar.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::saveRuangan
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:81
 * @route '/rilt/bpjs/aplicare/ketersediaankamar/save'
 */
export const saveRuangan = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveRuangan.url(options),
    method: 'post',
})

saveRuangan.definition = {
    methods: ["post"],
    url: '/rilt/bpjs/aplicare/ketersediaankamar/save',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::saveRuangan
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:81
 * @route '/rilt/bpjs/aplicare/ketersediaankamar/save'
 */
saveRuangan.url = (options?: RouteQueryOptions) => {
    return saveRuangan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::saveRuangan
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:81
 * @route '/rilt/bpjs/aplicare/ketersediaankamar/save'
 */
saveRuangan.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveRuangan.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::hapusRuangan
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:126
 * @route '/rilt/bpjs/aplicare/ketersediaankamar'
 */
export const hapusRuangan = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: hapusRuangan.url(options),
    method: 'delete',
})

hapusRuangan.definition = {
    methods: ["delete"],
    url: '/rilt/bpjs/aplicare/ketersediaankamar',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::hapusRuangan
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:126
 * @route '/rilt/bpjs/aplicare/ketersediaankamar'
 */
hapusRuangan.url = (options?: RouteQueryOptions) => {
    return hapusRuangan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::hapusRuangan
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:126
 * @route '/rilt/bpjs/aplicare/ketersediaankamar'
 */
hapusRuangan.delete = (options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: hapusRuangan.url(options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::syncBed
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:148
 * @route '/rilt/bpjs/aplicare/ketersediaankamar/sync-bed'
 */
export const syncBed = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncBed.url(options),
    method: 'post',
})

syncBed.definition = {
    methods: ["post"],
    url: '/rilt/bpjs/aplicare/ketersediaankamar/sync-bed',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::syncBed
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:148
 * @route '/rilt/bpjs/aplicare/ketersediaankamar/sync-bed'
 */
syncBed.url = (options?: RouteQueryOptions) => {
    return syncBed.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Bpjs\AplicaresRiltController::syncBed
 * @see app/Http/Controllers/Rilt/Bpjs/AplicaresRiltController.php:148
 * @route '/rilt/bpjs/aplicare/ketersediaankamar/sync-bed'
 */
syncBed.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: syncBed.url(options),
    method: 'post',
})
const AplicaresRiltController = { refKelas, ketersediaanKamar, saveRuangan, hapusRuangan, syncBed }

export default AplicaresRiltController
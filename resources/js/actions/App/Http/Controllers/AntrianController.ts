import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\AntrianController::token
 * @see app/Http/Controllers/AntrianController.php:632
 * @route '/api/antrian/token'
 */
export const token = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: token.url(options),
    method: 'get',
})

token.definition = {
    methods: ["get","head"],
    url: '/api/antrian/token',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AntrianController::token
 * @see app/Http/Controllers/AntrianController.php:632
 * @route '/api/antrian/token'
 */
token.url = (options?: RouteQueryOptions) => {
    return token.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::token
 * @see app/Http/Controllers/AntrianController.php:632
 * @route '/api/antrian/token'
 */
token.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: token.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AntrianController::token
 * @see app/Http/Controllers/AntrianController.php:632
 * @route '/api/antrian/token'
 */
token.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: token.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\AntrianController::status_antrian
 * @see app/Http/Controllers/AntrianController.php:656
 * @route '/api/antrian/statusantrean'
 */
export const status_antrian = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: status_antrian.url(options),
    method: 'post',
})

status_antrian.definition = {
    methods: ["post"],
    url: '/api/antrian/statusantrean',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AntrianController::status_antrian
 * @see app/Http/Controllers/AntrianController.php:656
 * @route '/api/antrian/statusantrean'
 */
status_antrian.url = (options?: RouteQueryOptions) => {
    return status_antrian.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::status_antrian
 * @see app/Http/Controllers/AntrianController.php:656
 * @route '/api/antrian/statusantrean'
 */
status_antrian.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: status_antrian.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\AntrianController::ambil_antrian_mjkn
 * @see app/Http/Controllers/AntrianController.php:822
 * @route '/api/antrian/ambilantrean'
 */
export const ambil_antrian_mjkn = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: ambil_antrian_mjkn.url(options),
    method: 'post',
})

ambil_antrian_mjkn.definition = {
    methods: ["post"],
    url: '/api/antrian/ambilantrean',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AntrianController::ambil_antrian_mjkn
 * @see app/Http/Controllers/AntrianController.php:822
 * @route '/api/antrian/ambilantrean'
 */
ambil_antrian_mjkn.url = (options?: RouteQueryOptions) => {
    return ambil_antrian_mjkn.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::ambil_antrian_mjkn
 * @see app/Http/Controllers/AntrianController.php:822
 * @route '/api/antrian/ambilantrean'
 */
ambil_antrian_mjkn.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: ambil_antrian_mjkn.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\AntrianController::sisa_antrian
 * @see app/Http/Controllers/AntrianController.php:1017
 * @route '/api/antrian/sisaantrean'
 */
export const sisa_antrian = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sisa_antrian.url(options),
    method: 'post',
})

sisa_antrian.definition = {
    methods: ["post"],
    url: '/api/antrian/sisaantrean',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AntrianController::sisa_antrian
 * @see app/Http/Controllers/AntrianController.php:1017
 * @route '/api/antrian/sisaantrean'
 */
sisa_antrian.url = (options?: RouteQueryOptions) => {
    return sisa_antrian.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::sisa_antrian
 * @see app/Http/Controllers/AntrianController.php:1017
 * @route '/api/antrian/sisaantrean'
 */
sisa_antrian.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sisa_antrian.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\AntrianController::batal_antrian
 * @see app/Http/Controllers/AntrianController.php:1063
 * @route '/api/antrian/batalantrean'
 */
export const batal_antrian = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batal_antrian.url(options),
    method: 'post',
})

batal_antrian.definition = {
    methods: ["post"],
    url: '/api/antrian/batalantrean',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AntrianController::batal_antrian
 * @see app/Http/Controllers/AntrianController.php:1063
 * @route '/api/antrian/batalantrean'
 */
batal_antrian.url = (options?: RouteQueryOptions) => {
    return batal_antrian.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::batal_antrian
 * @see app/Http/Controllers/AntrianController.php:1063
 * @route '/api/antrian/batalantrean'
 */
batal_antrian.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batal_antrian.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\AntrianController::checkin_antrian
 * @see app/Http/Controllers/AntrianController.php:1165
 * @route '/api/antrian/checkin'
 */
export const checkin_antrian = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: checkin_antrian.url(options),
    method: 'post',
})

checkin_antrian.definition = {
    methods: ["post"],
    url: '/api/antrian/checkin',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AntrianController::checkin_antrian
 * @see app/Http/Controllers/AntrianController.php:1165
 * @route '/api/antrian/checkin'
 */
checkin_antrian.url = (options?: RouteQueryOptions) => {
    return checkin_antrian.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::checkin_antrian
 * @see app/Http/Controllers/AntrianController.php:1165
 * @route '/api/antrian/checkin'
 */
checkin_antrian.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: checkin_antrian.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\AntrianController::info_pasien_baru
 * @see app/Http/Controllers/AntrianController.php:1234
 * @route '/api/antrian/infopasienbaru'
 */
export const info_pasien_baru = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: info_pasien_baru.url(options),
    method: 'post',
})

info_pasien_baru.definition = {
    methods: ["post"],
    url: '/api/antrian/infopasienbaru',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AntrianController::info_pasien_baru
 * @see app/Http/Controllers/AntrianController.php:1234
 * @route '/api/antrian/infopasienbaru'
 */
info_pasien_baru.url = (options?: RouteQueryOptions) => {
    return info_pasien_baru.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::info_pasien_baru
 * @see app/Http/Controllers/AntrianController.php:1234
 * @route '/api/antrian/infopasienbaru'
 */
info_pasien_baru.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: info_pasien_baru.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\AntrianController::ambil_antrian_farmasi
 * @see app/Http/Controllers/AntrianController.php:1308
 * @route '/api/antrian/ambilantreanfarmasi'
 */
export const ambil_antrian_farmasi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: ambil_antrian_farmasi.url(options),
    method: 'post',
})

ambil_antrian_farmasi.definition = {
    methods: ["post"],
    url: '/api/antrian/ambilantreanfarmasi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AntrianController::ambil_antrian_farmasi
 * @see app/Http/Controllers/AntrianController.php:1308
 * @route '/api/antrian/ambilantreanfarmasi'
 */
ambil_antrian_farmasi.url = (options?: RouteQueryOptions) => {
    return ambil_antrian_farmasi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::ambil_antrian_farmasi
 * @see app/Http/Controllers/AntrianController.php:1308
 * @route '/api/antrian/ambilantreanfarmasi'
 */
ambil_antrian_farmasi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: ambil_antrian_farmasi.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\AntrianController::status_antrian_farmasi
 * @see app/Http/Controllers/AntrianController.php:1345
 * @route '/api/antrian/statusantreanfarmasi'
 */
export const status_antrian_farmasi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: status_antrian_farmasi.url(options),
    method: 'post',
})

status_antrian_farmasi.definition = {
    methods: ["post"],
    url: '/api/antrian/statusantreanfarmasi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AntrianController::status_antrian_farmasi
 * @see app/Http/Controllers/AntrianController.php:1345
 * @route '/api/antrian/statusantreanfarmasi'
 */
status_antrian_farmasi.url = (options?: RouteQueryOptions) => {
    return status_antrian_farmasi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::status_antrian_farmasi
 * @see app/Http/Controllers/AntrianController.php:1345
 * @route '/api/antrian/statusantreanfarmasi'
 */
status_antrian_farmasi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: status_antrian_farmasi.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\AntrianController::displayAntrian
 * @see app/Http/Controllers/AntrianController.php:20
 * @route '/livewire/displayantrian'
 */
export const displayAntrian = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayAntrian.url(options),
    method: 'get',
})

displayAntrian.definition = {
    methods: ["get","head"],
    url: '/livewire/displayantrian',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AntrianController::displayAntrian
 * @see app/Http/Controllers/AntrianController.php:20
 * @route '/livewire/displayantrian'
 */
displayAntrian.url = (options?: RouteQueryOptions) => {
    return displayAntrian.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::displayAntrian
 * @see app/Http/Controllers/AntrianController.php:20
 * @route '/livewire/displayantrian'
 */
displayAntrian.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayAntrian.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AntrianController::displayAntrian
 * @see app/Http/Controllers/AntrianController.php:20
 * @route '/livewire/displayantrian'
 */
displayAntrian.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: displayAntrian.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\AntrianController::updatenomorantrean
 * @see app/Http/Controllers/AntrianController.php:118
 * @route '/updatenomorantrean'
 */
export const updatenomorantrean = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: updatenomorantrean.url(options),
    method: 'get',
})

updatenomorantrean.definition = {
    methods: ["get","head"],
    url: '/updatenomorantrean',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AntrianController::updatenomorantrean
 * @see app/Http/Controllers/AntrianController.php:118
 * @route '/updatenomorantrean'
 */
updatenomorantrean.url = (options?: RouteQueryOptions) => {
    return updatenomorantrean.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::updatenomorantrean
 * @see app/Http/Controllers/AntrianController.php:118
 * @route '/updatenomorantrean'
 */
updatenomorantrean.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: updatenomorantrean.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AntrianController::updatenomorantrean
 * @see app/Http/Controllers/AntrianController.php:118
 * @route '/updatenomorantrean'
 */
updatenomorantrean.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: updatenomorantrean.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\AntrianController::displaynomor
 * @see app/Http/Controllers/AntrianController.php:34
 * @route '/displaynomor'
 */
export const displaynomor = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displaynomor.url(options),
    method: 'get',
})

displaynomor.definition = {
    methods: ["get","head"],
    url: '/displaynomor',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AntrianController::displaynomor
 * @see app/Http/Controllers/AntrianController.php:34
 * @route '/displaynomor'
 */
displaynomor.url = (options?: RouteQueryOptions) => {
    return displaynomor.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::displaynomor
 * @see app/Http/Controllers/AntrianController.php:34
 * @route '/displaynomor'
 */
displaynomor.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displaynomor.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AntrianController::displaynomor
 * @see app/Http/Controllers/AntrianController.php:34
 * @route '/displaynomor'
 */
displaynomor.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: displaynomor.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\AntrianController::getdisplayantrian
 * @see app/Http/Controllers/AntrianController.php:0
 * @route '/getdisplayantrian'
 */
export const getdisplayantrian = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getdisplayantrian.url(options),
    method: 'get',
})

getdisplayantrian.definition = {
    methods: ["get","head"],
    url: '/getdisplayantrian',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AntrianController::getdisplayantrian
 * @see app/Http/Controllers/AntrianController.php:0
 * @route '/getdisplayantrian'
 */
getdisplayantrian.url = (options?: RouteQueryOptions) => {
    return getdisplayantrian.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::getdisplayantrian
 * @see app/Http/Controllers/AntrianController.php:0
 * @route '/getdisplayantrian'
 */
getdisplayantrian.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: getdisplayantrian.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AntrianController::getdisplayantrian
 * @see app/Http/Controllers/AntrianController.php:0
 * @route '/getdisplayantrian'
 */
getdisplayantrian.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: getdisplayantrian.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\AntrianController::displayantrianfarmasi
 * @see app/Http/Controllers/AntrianController.php:67
 * @route '/livewire/displayantrianfarmasi'
 */
export const displayantrianfarmasi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayantrianfarmasi.url(options),
    method: 'get',
})

displayantrianfarmasi.definition = {
    methods: ["get","head"],
    url: '/livewire/displayantrianfarmasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AntrianController::displayantrianfarmasi
 * @see app/Http/Controllers/AntrianController.php:67
 * @route '/livewire/displayantrianfarmasi'
 */
displayantrianfarmasi.url = (options?: RouteQueryOptions) => {
    return displayantrianfarmasi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::displayantrianfarmasi
 * @see app/Http/Controllers/AntrianController.php:67
 * @route '/livewire/displayantrianfarmasi'
 */
displayantrianfarmasi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayantrianfarmasi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AntrianController::displayantrianfarmasi
 * @see app/Http/Controllers/AntrianController.php:67
 * @route '/livewire/displayantrianfarmasi'
 */
displayantrianfarmasi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: displayantrianfarmasi.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\AntrianController::displaynomorfarmasi
 * @see app/Http/Controllers/AntrianController.php:82
 * @route '/displaynomorfarmasi'
 */
export const displaynomorfarmasi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displaynomorfarmasi.url(options),
    method: 'get',
})

displaynomorfarmasi.definition = {
    methods: ["get","head"],
    url: '/displaynomorfarmasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AntrianController::displaynomorfarmasi
 * @see app/Http/Controllers/AntrianController.php:82
 * @route '/displaynomorfarmasi'
 */
displaynomorfarmasi.url = (options?: RouteQueryOptions) => {
    return displaynomorfarmasi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::displaynomorfarmasi
 * @see app/Http/Controllers/AntrianController.php:82
 * @route '/displaynomorfarmasi'
 */
displaynomorfarmasi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displaynomorfarmasi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AntrianController::displaynomorfarmasi
 * @see app/Http/Controllers/AntrianController.php:82
 * @route '/displaynomorfarmasi'
 */
displaynomorfarmasi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: displaynomorfarmasi.url(options),
    method: 'head',
})
const AntrianController = { token, status_antrian, ambil_antrian_mjkn, sisa_antrian, batal_antrian, checkin_antrian, info_pasien_baru, ambil_antrian_farmasi, status_antrian_farmasi, displayAntrian, updatenomorantrean, displaynomor, getdisplayantrian, displayantrianfarmasi, displaynomorfarmasi }

export default AntrianController
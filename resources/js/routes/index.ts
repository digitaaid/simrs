import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../wayfinder'
/**
* @see \App\Http\Controllers\AntrianController::token
 * @see app/Http/Controllers/AntrianController.php:560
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
 * @see app/Http/Controllers/AntrianController.php:560
 * @route '/api/antrian/token'
 */
token.url = (options?: RouteQueryOptions) => {
    return token.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::token
 * @see app/Http/Controllers/AntrianController.php:560
 * @route '/api/antrian/token'
 */
token.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: token.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AntrianController::token
 * @see app/Http/Controllers/AntrianController.php:560
 * @route '/api/antrian/token'
 */
token.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: token.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\AntrianController::statusantrean
 * @see app/Http/Controllers/AntrianController.php:581
 * @route '/api/antrian/statusantrean'
 */
export const statusantrean = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: statusantrean.url(options),
    method: 'post',
})

statusantrean.definition = {
    methods: ["post"],
    url: '/api/antrian/statusantrean',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AntrianController::statusantrean
 * @see app/Http/Controllers/AntrianController.php:581
 * @route '/api/antrian/statusantrean'
 */
statusantrean.url = (options?: RouteQueryOptions) => {
    return statusantrean.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::statusantrean
 * @see app/Http/Controllers/AntrianController.php:581
 * @route '/api/antrian/statusantrean'
 */
statusantrean.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: statusantrean.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\AntrianController::ambilantrean
 * @see app/Http/Controllers/AntrianController.php:739
 * @route '/api/antrian/ambilantrean'
 */
export const ambilantrean = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: ambilantrean.url(options),
    method: 'post',
})

ambilantrean.definition = {
    methods: ["post"],
    url: '/api/antrian/ambilantrean',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AntrianController::ambilantrean
 * @see app/Http/Controllers/AntrianController.php:739
 * @route '/api/antrian/ambilantrean'
 */
ambilantrean.url = (options?: RouteQueryOptions) => {
    return ambilantrean.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::ambilantrean
 * @see app/Http/Controllers/AntrianController.php:739
 * @route '/api/antrian/ambilantrean'
 */
ambilantrean.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: ambilantrean.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\AntrianController::sisaantrean
 * @see app/Http/Controllers/AntrianController.php:923
 * @route '/api/antrian/sisaantrean'
 */
export const sisaantrean = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sisaantrean.url(options),
    method: 'post',
})

sisaantrean.definition = {
    methods: ["post"],
    url: '/api/antrian/sisaantrean',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AntrianController::sisaantrean
 * @see app/Http/Controllers/AntrianController.php:923
 * @route '/api/antrian/sisaantrean'
 */
sisaantrean.url = (options?: RouteQueryOptions) => {
    return sisaantrean.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::sisaantrean
 * @see app/Http/Controllers/AntrianController.php:923
 * @route '/api/antrian/sisaantrean'
 */
sisaantrean.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: sisaantrean.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\AntrianController::batalantrean
 * @see app/Http/Controllers/AntrianController.php:959
 * @route '/api/antrian/batalantrean'
 */
export const batalantrean = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batalantrean.url(options),
    method: 'post',
})

batalantrean.definition = {
    methods: ["post"],
    url: '/api/antrian/batalantrean',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AntrianController::batalantrean
 * @see app/Http/Controllers/AntrianController.php:959
 * @route '/api/antrian/batalantrean'
 */
batalantrean.url = (options?: RouteQueryOptions) => {
    return batalantrean.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::batalantrean
 * @see app/Http/Controllers/AntrianController.php:959
 * @route '/api/antrian/batalantrean'
 */
batalantrean.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: batalantrean.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\AntrianController::checkin
 * @see app/Http/Controllers/AntrianController.php:1034
 * @route '/api/antrian/checkin'
 */
export const checkin = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: checkin.url(options),
    method: 'post',
})

checkin.definition = {
    methods: ["post"],
    url: '/api/antrian/checkin',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AntrianController::checkin
 * @see app/Http/Controllers/AntrianController.php:1034
 * @route '/api/antrian/checkin'
 */
checkin.url = (options?: RouteQueryOptions) => {
    return checkin.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::checkin
 * @see app/Http/Controllers/AntrianController.php:1034
 * @route '/api/antrian/checkin'
 */
checkin.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: checkin.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\AntrianController::infopasienbaru
 * @see app/Http/Controllers/AntrianController.php:1096
 * @route '/api/antrian/infopasienbaru'
 */
export const infopasienbaru = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: infopasienbaru.url(options),
    method: 'post',
})

infopasienbaru.definition = {
    methods: ["post"],
    url: '/api/antrian/infopasienbaru',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AntrianController::infopasienbaru
 * @see app/Http/Controllers/AntrianController.php:1096
 * @route '/api/antrian/infopasienbaru'
 */
infopasienbaru.url = (options?: RouteQueryOptions) => {
    return infopasienbaru.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::infopasienbaru
 * @see app/Http/Controllers/AntrianController.php:1096
 * @route '/api/antrian/infopasienbaru'
 */
infopasienbaru.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: infopasienbaru.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\JadwalOperasiController::jadwaloperasi
 * @see app/Http/Controllers/JadwalOperasiController.php:11
 * @route '/api/antrian/jadwaloperasi'
 */
export const jadwaloperasi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: jadwaloperasi.url(options),
    method: 'post',
})

jadwaloperasi.definition = {
    methods: ["post"],
    url: '/api/antrian/jadwaloperasi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\JadwalOperasiController::jadwaloperasi
 * @see app/Http/Controllers/JadwalOperasiController.php:11
 * @route '/api/antrian/jadwaloperasi'
 */
jadwaloperasi.url = (options?: RouteQueryOptions) => {
    return jadwaloperasi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\JadwalOperasiController::jadwaloperasi
 * @see app/Http/Controllers/JadwalOperasiController.php:11
 * @route '/api/antrian/jadwaloperasi'
 */
jadwaloperasi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: jadwaloperasi.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\JadwalOperasiController::jadwaloperasipasien
 * @see app/Http/Controllers/JadwalOperasiController.php:51
 * @route '/api/antrian/jadwaloperasipasien'
 */
export const jadwaloperasipasien = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: jadwaloperasipasien.url(options),
    method: 'post',
})

jadwaloperasipasien.definition = {
    methods: ["post"],
    url: '/api/antrian/jadwaloperasipasien',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\JadwalOperasiController::jadwaloperasipasien
 * @see app/Http/Controllers/JadwalOperasiController.php:51
 * @route '/api/antrian/jadwaloperasipasien'
 */
jadwaloperasipasien.url = (options?: RouteQueryOptions) => {
    return jadwaloperasipasien.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\JadwalOperasiController::jadwaloperasipasien
 * @see app/Http/Controllers/JadwalOperasiController.php:51
 * @route '/api/antrian/jadwaloperasipasien'
 */
jadwaloperasipasien.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: jadwaloperasipasien.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\AntrianController::ambilantreanfarmasi
 * @see app/Http/Controllers/AntrianController.php:1166
 * @route '/api/antrian/ambilantreanfarmasi'
 */
export const ambilantreanfarmasi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: ambilantreanfarmasi.url(options),
    method: 'post',
})

ambilantreanfarmasi.definition = {
    methods: ["post"],
    url: '/api/antrian/ambilantreanfarmasi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AntrianController::ambilantreanfarmasi
 * @see app/Http/Controllers/AntrianController.php:1166
 * @route '/api/antrian/ambilantreanfarmasi'
 */
ambilantreanfarmasi.url = (options?: RouteQueryOptions) => {
    return ambilantreanfarmasi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::ambilantreanfarmasi
 * @see app/Http/Controllers/AntrianController.php:1166
 * @route '/api/antrian/ambilantreanfarmasi'
 */
ambilantreanfarmasi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: ambilantreanfarmasi.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\AntrianController::statusantreanfarmasi
 * @see app/Http/Controllers/AntrianController.php:1199
 * @route '/api/antrian/statusantreanfarmasi'
 */
export const statusantreanfarmasi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: statusantreanfarmasi.url(options),
    method: 'post',
})

statusantreanfarmasi.definition = {
    methods: ["post"],
    url: '/api/antrian/statusantreanfarmasi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AntrianController::statusantreanfarmasi
 * @see app/Http/Controllers/AntrianController.php:1199
 * @route '/api/antrian/statusantreanfarmasi'
 */
statusantreanfarmasi.url = (options?: RouteQueryOptions) => {
    return statusantreanfarmasi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::statusantreanfarmasi
 * @see app/Http/Controllers/AntrianController.php:1199
 * @route '/api/antrian/statusantreanfarmasi'
 */
statusantreanfarmasi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: statusantreanfarmasi.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Auth\LoginController::login
 * @see app/Http/Controllers/Auth/LoginController.php:19
 * @route '/login'
 */
export const login = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: login.url(options),
    method: 'get',
})

login.definition = {
    methods: ["get","head"],
    url: '/login',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Auth\LoginController::login
 * @see app/Http/Controllers/Auth/LoginController.php:19
 * @route '/login'
 */
login.url = (options?: RouteQueryOptions) => {
    return login.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Auth\LoginController::login
 * @see app/Http/Controllers/Auth/LoginController.php:19
 * @route '/login'
 */
login.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: login.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Auth\LoginController::login
 * @see app/Http/Controllers/Auth/LoginController.php:19
 * @route '/login'
 */
login.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: login.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Auth\LoginController::logout
 * @see app/Http/Controllers/Auth/LoginController.php:137
 * @route '/logout'
 */
export const logout = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
})

logout.definition = {
    methods: ["post"],
    url: '/logout',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Auth\LoginController::logout
 * @see app/Http/Controllers/Auth/LoginController.php:137
 * @route '/logout'
 */
logout.url = (options?: RouteQueryOptions) => {
    return logout.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Auth\LoginController::logout
 * @see app/Http/Controllers/Auth/LoginController.php:137
 * @route '/logout'
 */
logout.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Auth\RegisterController::register
 * @see app/Http/Controllers/Auth/RegisterController.php:19
 * @route '/register'
 */
export const register = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: register.url(options),
    method: 'get',
})

register.definition = {
    methods: ["get","head"],
    url: '/register',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Auth\RegisterController::register
 * @see app/Http/Controllers/Auth/RegisterController.php:19
 * @route '/register'
 */
register.url = (options?: RouteQueryOptions) => {
    return register.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Auth\RegisterController::register
 * @see app/Http/Controllers/Auth/RegisterController.php:19
 * @route '/register'
 */
register.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: register.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Auth\RegisterController::register
 * @see app/Http/Controllers/Auth/RegisterController.php:19
 * @route '/register'
 */
register.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: register.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\HomeController::landingpage
 * @see app/Http/Controllers/HomeController.php:13
 * @route '/'
 */
export const landingpage = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: landingpage.url(options),
    method: 'get',
})

landingpage.definition = {
    methods: ["get","head"],
    url: '/',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\HomeController::landingpage
 * @see app/Http/Controllers/HomeController.php:13
 * @route '/'
 */
landingpage.url = (options?: RouteQueryOptions) => {
    return landingpage.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\HomeController::landingpage
 * @see app/Http/Controllers/HomeController.php:13
 * @route '/'
 */
landingpage.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: landingpage.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\HomeController::landingpage
 * @see app/Http/Controllers/HomeController.php:13
 * @route '/'
 */
landingpage.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: landingpage.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\AntrianController::displayantrian
 * @see app/Http/Controllers/AntrianController.php:20
 * @route '/displayantrian'
 */
export const displayantrian = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayantrian.url(options),
    method: 'get',
})

displayantrian.definition = {
    methods: ["get","head"],
    url: '/displayantrian',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AntrianController::displayantrian
 * @see app/Http/Controllers/AntrianController.php:20
 * @route '/displayantrian'
 */
displayantrian.url = (options?: RouteQueryOptions) => {
    return displayantrian.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::displayantrian
 * @see app/Http/Controllers/AntrianController.php:20
 * @route '/displayantrian'
 */
displayantrian.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayantrian.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AntrianController::displayantrian
 * @see app/Http/Controllers/AntrianController.php:20
 * @route '/displayantrian'
 */
displayantrian.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: displayantrian.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\AntrianController::updatenomorantrean
 * @see app/Http/Controllers/AntrianController.php:108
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
 * @see app/Http/Controllers/AntrianController.php:108
 * @route '/updatenomorantrean'
 */
updatenomorantrean.url = (options?: RouteQueryOptions) => {
    return updatenomorantrean.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::updatenomorantrean
 * @see app/Http/Controllers/AntrianController.php:108
 * @route '/updatenomorantrean'
 */
updatenomorantrean.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: updatenomorantrean.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AntrianController::updatenomorantrean
 * @see app/Http/Controllers/AntrianController.php:108
 * @route '/updatenomorantrean'
 */
updatenomorantrean.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: updatenomorantrean.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\AntrianController::displaynomor
 * @see app/Http/Controllers/AntrianController.php:31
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
 * @see app/Http/Controllers/AntrianController.php:31
 * @route '/displaynomor'
 */
displaynomor.url = (options?: RouteQueryOptions) => {
    return displaynomor.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::displaynomor
 * @see app/Http/Controllers/AntrianController.php:31
 * @route '/displaynomor'
 */
displaynomor.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displaynomor.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AntrianController::displaynomor
 * @see app/Http/Controllers/AntrianController.php:31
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
 * @see app/Http/Controllers/AntrianController.php:62
 * @route '/displayantrianfarmasi'
 */
export const displayantrianfarmasi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayantrianfarmasi.url(options),
    method: 'get',
})

displayantrianfarmasi.definition = {
    methods: ["get","head"],
    url: '/displayantrianfarmasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AntrianController::displayantrianfarmasi
 * @see app/Http/Controllers/AntrianController.php:62
 * @route '/displayantrianfarmasi'
 */
displayantrianfarmasi.url = (options?: RouteQueryOptions) => {
    return displayantrianfarmasi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::displayantrianfarmasi
 * @see app/Http/Controllers/AntrianController.php:62
 * @route '/displayantrianfarmasi'
 */
displayantrianfarmasi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayantrianfarmasi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AntrianController::displayantrianfarmasi
 * @see app/Http/Controllers/AntrianController.php:62
 * @route '/displayantrianfarmasi'
 */
displayantrianfarmasi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: displayantrianfarmasi.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\AntrianController::displaynomorfarmasi
 * @see app/Http/Controllers/AntrianController.php:74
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
 * @see app/Http/Controllers/AntrianController.php:74
 * @route '/displaynomorfarmasi'
 */
displaynomorfarmasi.url = (options?: RouteQueryOptions) => {
    return displaynomorfarmasi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AntrianController::displaynomorfarmasi
 * @see app/Http/Controllers/AntrianController.php:74
 * @route '/displaynomorfarmasi'
 */
displaynomorfarmasi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displaynomorfarmasi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AntrianController::displaynomorfarmasi
 * @see app/Http/Controllers/AntrianController.php:74
 * @route '/displaynomorfarmasi'
 */
displaynomorfarmasi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: displaynomorfarmasi.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Ranap\DisplayRanap::__invoke
 * @see app/Livewire/Ranap/DisplayRanap.php:7
 * @route '/displayranap'
 */
export const displayranap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayranap.url(options),
    method: 'get',
})

displayranap.definition = {
    methods: ["get","head"],
    url: '/displayranap',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Ranap\DisplayRanap::__invoke
 * @see app/Livewire/Ranap/DisplayRanap.php:7
 * @route '/displayranap'
 */
displayranap.url = (options?: RouteQueryOptions) => {
    return displayranap.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Ranap\DisplayRanap::__invoke
 * @see app/Livewire/Ranap/DisplayRanap.php:7
 * @route '/displayranap'
 */
displayranap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: displayranap.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Ranap\DisplayRanap::__invoke
 * @see app/Livewire/Ranap/DisplayRanap.php:7
 * @route '/displayranap'
 */
displayranap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: displayranap.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Antrian\DaftarAntrian::__invoke
 * @see app/Livewire/Antrian/DaftarAntrian.php:7
 * @route '/daftarantrian'
 */
export const daftarantrian = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: daftarantrian.url(options),
    method: 'get',
})

daftarantrian.definition = {
    methods: ["get","head"],
    url: '/daftarantrian',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Antrian\DaftarAntrian::__invoke
 * @see app/Livewire/Antrian/DaftarAntrian.php:7
 * @route '/daftarantrian'
 */
daftarantrian.url = (options?: RouteQueryOptions) => {
    return daftarantrian.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Antrian\DaftarAntrian::__invoke
 * @see app/Livewire/Antrian/DaftarAntrian.php:7
 * @route '/daftarantrian'
 */
daftarantrian.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: daftarantrian.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Antrian\DaftarAntrian::__invoke
 * @see app/Livewire/Antrian/DaftarAntrian.php:7
 * @route '/daftarantrian'
 */
daftarantrian.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: daftarantrian.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\PendaftaranController::antrianonline
 * @see app/Http/Controllers/PendaftaranController.php:16
 * @route '/antrianonline/{kodebooking}'
 */
export const antrianonline = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antrianonline.url(args, options),
    method: 'get',
})

antrianonline.definition = {
    methods: ["get","head"],
    url: '/antrianonline/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\PendaftaranController::antrianonline
 * @see app/Http/Controllers/PendaftaranController.php:16
 * @route '/antrianonline/{kodebooking}'
 */
antrianonline.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { kodebooking: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    kodebooking: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        kodebooking: args.kodebooking,
                }

    return antrianonline.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\PendaftaranController::antrianonline
 * @see app/Http/Controllers/PendaftaranController.php:16
 * @route '/antrianonline/{kodebooking}'
 */
antrianonline.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: antrianonline.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\PendaftaranController::antrianonline
 * @see app/Http/Controllers/PendaftaranController.php:16
 * @route '/antrianonline/{kodebooking}'
 */
antrianonline.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: antrianonline.url(args, options),
    method: 'head',
})

/**
* @see \App\Livewire\User\HomeIndex::__invoke
 * @see app/Livewire/User/HomeIndex.php:7
 * @route '/home'
 */
export const home = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: home.url(options),
    method: 'get',
})

home.definition = {
    methods: ["get","head"],
    url: '/home',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\User\HomeIndex::__invoke
 * @see app/Livewire/User/HomeIndex.php:7
 * @route '/home'
 */
home.url = (options?: RouteQueryOptions) => {
    return home.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\User\HomeIndex::__invoke
 * @see app/Livewire/User/HomeIndex.php:7
 * @route '/home'
 */
home.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: home.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\User\HomeIndex::__invoke
 * @see app/Livewire/User/HomeIndex.php:7
 * @route '/home'
 */
home.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: home.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\User\ProfilIndex::__invoke
 * @see app/Livewire/User/ProfilIndex.php:7
 * @route '/profil'
 */
export const profil = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: profil.url(options),
    method: 'get',
})

profil.definition = {
    methods: ["get","head"],
    url: '/profil',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\User\ProfilIndex::__invoke
 * @see app/Livewire/User/ProfilIndex.php:7
 * @route '/profil'
 */
profil.url = (options?: RouteQueryOptions) => {
    return profil.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\User\ProfilIndex::__invoke
 * @see app/Livewire/User/ProfilIndex.php:7
 * @route '/profil'
 */
profil.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: profil.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\User\ProfilIndex::__invoke
 * @see app/Livewire/User/ProfilIndex.php:7
 * @route '/profil'
 */
profil.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: profil.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Pendaftaran\DashboardPendaftaran::__invoke
 * @see app/Livewire/Pendaftaran/DashboardPendaftaran.php:7
 * @route '/dashboard'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})

dashboard.definition = {
    methods: ["get","head"],
    url: '/dashboard',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Pendaftaran\DashboardPendaftaran::__invoke
 * @see app/Livewire/Pendaftaran/DashboardPendaftaran.php:7
 * @route '/dashboard'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Pendaftaran\DashboardPendaftaran::__invoke
 * @see app/Livewire/Pendaftaran/DashboardPendaftaran.php:7
 * @route '/dashboard'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Pendaftaran\DashboardPendaftaran::__invoke
 * @see app/Livewire/Pendaftaran/DashboardPendaftaran.php:7
 * @route '/dashboard'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\User\LogAktifitas::__invoke
 * @see app/Livewire/User/LogAktifitas.php:7
 * @route '/log-aktifitas'
 */
export const logAktifitas = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: logAktifitas.url(options),
    method: 'get',
})

logAktifitas.definition = {
    methods: ["get","head"],
    url: '/log-aktifitas',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\User\LogAktifitas::__invoke
 * @see app/Livewire/User/LogAktifitas.php:7
 * @route '/log-aktifitas'
 */
logAktifitas.url = (options?: RouteQueryOptions) => {
    return logAktifitas.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\User\LogAktifitas::__invoke
 * @see app/Livewire/User/LogAktifitas.php:7
 * @route '/log-aktifitas'
 */
logAktifitas.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: logAktifitas.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\User\LogAktifitas::__invoke
 * @see app/Livewire/User/LogAktifitas.php:7
 * @route '/log-aktifitas'
 */
logAktifitas.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: logAktifitas.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Admin\MonitoringPerforma::__invoke
 * @see app/Livewire/Admin/MonitoringPerforma.php:7
 * @route '/monitoring-performa'
 */
export const monitoringPerforma = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringPerforma.url(options),
    method: 'get',
})

monitoringPerforma.definition = {
    methods: ["get","head"],
    url: '/monitoring-performa',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Admin\MonitoringPerforma::__invoke
 * @see app/Livewire/Admin/MonitoringPerforma.php:7
 * @route '/monitoring-performa'
 */
monitoringPerforma.url = (options?: RouteQueryOptions) => {
    return monitoringPerforma.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Admin\MonitoringPerforma::__invoke
 * @see app/Livewire/Admin/MonitoringPerforma.php:7
 * @route '/monitoring-performa'
 */
monitoringPerforma.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: monitoringPerforma.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Admin\MonitoringPerforma::__invoke
 * @see app/Livewire/Admin/MonitoringPerforma.php:7
 * @route '/monitoring-performa'
 */
monitoringPerforma.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: monitoringPerforma.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Admin\HealthCheckIndex::__invoke
 * @see app/Livewire/Admin/HealthCheckIndex.php:7
 * @route '/health-check'
 */
export const healthCheck = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: healthCheck.url(options),
    method: 'get',
})

healthCheck.definition = {
    methods: ["get","head"],
    url: '/health-check',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Admin\HealthCheckIndex::__invoke
 * @see app/Livewire/Admin/HealthCheckIndex.php:7
 * @route '/health-check'
 */
healthCheck.url = (options?: RouteQueryOptions) => {
    return healthCheck.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Admin\HealthCheckIndex::__invoke
 * @see app/Livewire/Admin/HealthCheckIndex.php:7
 * @route '/health-check'
 */
healthCheck.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: healthCheck.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Admin\HealthCheckIndex::__invoke
 * @see app/Livewire/Admin/HealthCheckIndex.php:7
 * @route '/health-check'
 */
healthCheck.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: healthCheck.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Admin\BackupManagerIndex::__invoke
 * @see app/Livewire/Admin/BackupManagerIndex.php:7
 * @route '/backup-sistem'
 */
export const backupSistem = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: backupSistem.url(options),
    method: 'get',
})

backupSistem.definition = {
    methods: ["get","head"],
    url: '/backup-sistem',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Admin\BackupManagerIndex::__invoke
 * @see app/Livewire/Admin/BackupManagerIndex.php:7
 * @route '/backup-sistem'
 */
backupSistem.url = (options?: RouteQueryOptions) => {
    return backupSistem.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Admin\BackupManagerIndex::__invoke
 * @see app/Livewire/Admin/BackupManagerIndex.php:7
 * @route '/backup-sistem'
 */
backupSistem.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: backupSistem.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Admin\BackupManagerIndex::__invoke
 * @see app/Livewire/Admin/BackupManagerIndex.php:7
 * @route '/backup-sistem'
 */
backupSistem.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: backupSistem.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Admin\PengetesanAplikasi::__invoke
 * @see app/Livewire/Admin/PengetesanAplikasi.php:7
 * @route '/pengetesan-aplikasi'
 */
export const pengetesanAplikasi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengetesanAplikasi.url(options),
    method: 'get',
})

pengetesanAplikasi.definition = {
    methods: ["get","head"],
    url: '/pengetesan-aplikasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Admin\PengetesanAplikasi::__invoke
 * @see app/Livewire/Admin/PengetesanAplikasi.php:7
 * @route '/pengetesan-aplikasi'
 */
pengetesanAplikasi.url = (options?: RouteQueryOptions) => {
    return pengetesanAplikasi.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Admin\PengetesanAplikasi::__invoke
 * @see app/Livewire/Admin/PengetesanAplikasi.php:7
 * @route '/pengetesan-aplikasi'
 */
pengetesanAplikasi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengetesanAplikasi.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Admin\PengetesanAplikasi::__invoke
 * @see app/Livewire/Admin/PengetesanAplikasi.php:7
 * @route '/pengetesan-aplikasi'
 */
pengetesanAplikasi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pengetesanAplikasi.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Admin\PengetesanDatabase::__invoke
 * @see app/Livewire/Admin/PengetesanDatabase.php:7
 * @route '/pengetesan-database'
 */
export const pengetesanDatabase = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengetesanDatabase.url(options),
    method: 'get',
})

pengetesanDatabase.definition = {
    methods: ["get","head"],
    url: '/pengetesan-database',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Admin\PengetesanDatabase::__invoke
 * @see app/Livewire/Admin/PengetesanDatabase.php:7
 * @route '/pengetesan-database'
 */
pengetesanDatabase.url = (options?: RouteQueryOptions) => {
    return pengetesanDatabase.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Admin\PengetesanDatabase::__invoke
 * @see app/Livewire/Admin/PengetesanDatabase.php:7
 * @route '/pengetesan-database'
 */
pengetesanDatabase.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pengetesanDatabase.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Admin\PengetesanDatabase::__invoke
 * @see app/Livewire/Admin/PengetesanDatabase.php:7
 * @route '/pengetesan-database'
 */
pengetesanDatabase.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pengetesanDatabase.url(options),
    method: 'head',
})
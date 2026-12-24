import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::proses
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:30
 * @route '/rilt/absensi-proses'
 */
export const proses = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(options),
    method: 'get',
})

proses.definition = {
    methods: ["get","head"],
    url: '/rilt/absensi-proses',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::proses
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:30
 * @route '/rilt/absensi-proses'
 */
proses.url = (options?: RouteQueryOptions) => {
    return proses.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::proses
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:30
 * @route '/rilt/absensi-proses'
 */
proses.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: proses.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::proses
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:30
 * @route '/rilt/absensi-proses'
 */
proses.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: proses.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absenMasuk
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:86
 * @route '/rilt/absensi-proses/{shiftPegawai}/masuk'
 */
export const absenMasuk = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: absenMasuk.url(args, options),
    method: 'post',
})

absenMasuk.definition = {
    methods: ["post"],
    url: '/rilt/absensi-proses/{shiftPegawai}/masuk',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absenMasuk
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:86
 * @route '/rilt/absensi-proses/{shiftPegawai}/masuk'
 */
absenMasuk.url = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { shiftPegawai: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { shiftPegawai: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    shiftPegawai: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        shiftPegawai: typeof args.shiftPegawai === 'object'
                ? args.shiftPegawai.id
                : args.shiftPegawai,
                }

    return absenMasuk.definition.url
            .replace('{shiftPegawai}', parsedArgs.shiftPegawai.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absenMasuk
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:86
 * @route '/rilt/absensi-proses/{shiftPegawai}/masuk'
 */
absenMasuk.post = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: absenMasuk.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absenPulang
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:94
 * @route '/rilt/absensi-proses/{shiftPegawai}/pulang'
 */
export const absenPulang = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: absenPulang.url(args, options),
    method: 'post',
})

absenPulang.definition = {
    methods: ["post"],
    url: '/rilt/absensi-proses/{shiftPegawai}/pulang',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absenPulang
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:94
 * @route '/rilt/absensi-proses/{shiftPegawai}/pulang'
 */
absenPulang.url = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { shiftPegawai: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { shiftPegawai: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    shiftPegawai: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        shiftPegawai: typeof args.shiftPegawai === 'object'
                ? args.shiftPegawai.id
                : args.shiftPegawai,
                }

    return absenPulang.definition.url
            .replace('{shiftPegawai}', parsedArgs.shiftPegawai.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::absenPulang
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:94
 * @route '/rilt/absensi-proses/{shiftPegawai}/pulang'
 */
absenPulang.post = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: absenPulang.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::lokasiSaya
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:102
 * @route '/rilt/lokasi-saya'
 */
export const lokasiSaya = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lokasiSaya.url(options),
    method: 'get',
})

lokasiSaya.definition = {
    methods: ["get","head"],
    url: '/rilt/lokasi-saya',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::lokasiSaya
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:102
 * @route '/rilt/lokasi-saya'
 */
lokasiSaya.url = (options?: RouteQueryOptions) => {
    return lokasiSaya.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::lokasiSaya
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:102
 * @route '/rilt/lokasi-saya'
 */
lokasiSaya.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lokasiSaya.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::lokasiSaya
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:102
 * @route '/rilt/lokasi-saya'
 */
lokasiSaya.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: lokasiSaya.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::lokasiAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:118
 * @route '/rilt/lokasi-absensi'
 */
export const lokasiAbsensi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lokasiAbsensi.url(options),
    method: 'get',
})

lokasiAbsensi.definition = {
    methods: ["get","head"],
    url: '/rilt/lokasi-absensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::lokasiAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:118
 * @route '/rilt/lokasi-absensi'
 */
lokasiAbsensi.url = (options?: RouteQueryOptions) => {
    return lokasiAbsensi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::lokasiAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:118
 * @route '/rilt/lokasi-absensi'
 */
lokasiAbsensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: lokasiAbsensi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::lokasiAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:118
 * @route '/rilt/lokasi-absensi'
 */
lokasiAbsensi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: lokasiAbsensi.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saveLokasiAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:134
 * @route '/rilt/lokasi-absensi'
 */
export const saveLokasiAbsensi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveLokasiAbsensi.url(options),
    method: 'post',
})

saveLokasiAbsensi.definition = {
    methods: ["post"],
    url: '/rilt/lokasi-absensi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saveLokasiAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:134
 * @route '/rilt/lokasi-absensi'
 */
saveLokasiAbsensi.url = (options?: RouteQueryOptions) => {
    return saveLokasiAbsensi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saveLokasiAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:134
 * @route '/rilt/lokasi-absensi'
 */
saveLokasiAbsensi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveLokasiAbsensi.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::shiftAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:154
 * @route '/rilt/shift-absensi'
 */
export const shiftAbsensi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: shiftAbsensi.url(options),
    method: 'get',
})

shiftAbsensi.definition = {
    methods: ["get","head"],
    url: '/rilt/shift-absensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::shiftAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:154
 * @route '/rilt/shift-absensi'
 */
shiftAbsensi.url = (options?: RouteQueryOptions) => {
    return shiftAbsensi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::shiftAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:154
 * @route '/rilt/shift-absensi'
 */
shiftAbsensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: shiftAbsensi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::shiftAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:154
 * @route '/rilt/shift-absensi'
 */
shiftAbsensi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: shiftAbsensi.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saveShiftAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:173
 * @route '/rilt/shift-absensi'
 */
export const saveShiftAbsensi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveShiftAbsensi.url(options),
    method: 'post',
})

saveShiftAbsensi.definition = {
    methods: ["post"],
    url: '/rilt/shift-absensi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saveShiftAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:173
 * @route '/rilt/shift-absensi'
 */
saveShiftAbsensi.url = (options?: RouteQueryOptions) => {
    return saveShiftAbsensi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saveShiftAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:173
 * @route '/rilt/shift-absensi'
 */
saveShiftAbsensi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveShiftAbsensi.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::destroyShiftAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:199
 * @route '/rilt/shift-absensi/{shift}'
 */
export const destroyShiftAbsensi = (args: { shift: number | { id: number } } | [shift: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyShiftAbsensi.url(args, options),
    method: 'delete',
})

destroyShiftAbsensi.definition = {
    methods: ["delete"],
    url: '/rilt/shift-absensi/{shift}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::destroyShiftAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:199
 * @route '/rilt/shift-absensi/{shift}'
 */
destroyShiftAbsensi.url = (args: { shift: number | { id: number } } | [shift: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { shift: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { shift: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    shift: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        shift: typeof args.shift === 'object'
                ? args.shift.id
                : args.shift,
                }

    return destroyShiftAbsensi.definition.url
            .replace('{shift}', parsedArgs.shift.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::destroyShiftAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:199
 * @route '/rilt/shift-absensi/{shift}'
 */
destroyShiftAbsensi.delete = (args: { shift: number | { id: number } } | [shift: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyShiftAbsensi.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::importShiftAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:210
 * @route '/rilt/shift-absensi/import'
 */
export const importShiftAbsensi = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importShiftAbsensi.url(options),
    method: 'post',
})

importShiftAbsensi.definition = {
    methods: ["post"],
    url: '/rilt/shift-absensi/import',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::importShiftAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:210
 * @route '/rilt/shift-absensi/import'
 */
importShiftAbsensi.url = (options?: RouteQueryOptions) => {
    return importShiftAbsensi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::importShiftAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:210
 * @route '/rilt/shift-absensi/import'
 */
importShiftAbsensi.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: importShiftAbsensi.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::exportShiftAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:224
 * @route '/rilt/shift-absensi/export'
 */
export const exportShiftAbsensi = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportShiftAbsensi.url(options),
    method: 'get',
})

exportShiftAbsensi.definition = {
    methods: ["get","head"],
    url: '/rilt/shift-absensi/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::exportShiftAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:224
 * @route '/rilt/shift-absensi/export'
 */
exportShiftAbsensi.url = (options?: RouteQueryOptions) => {
    return exportShiftAbsensi.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::exportShiftAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:224
 * @route '/rilt/shift-absensi/export'
 */
exportShiftAbsensi.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportShiftAbsensi.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::exportShiftAbsensi
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:224
 * @route '/rilt/shift-absensi/export'
 */
exportShiftAbsensi.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportShiftAbsensi.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::shiftPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:232
 * @route '/rilt/shift-pegawai'
 */
export const shiftPegawai = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: shiftPegawai.url(options),
    method: 'get',
})

shiftPegawai.definition = {
    methods: ["get","head"],
    url: '/rilt/shift-pegawai',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::shiftPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:232
 * @route '/rilt/shift-pegawai'
 */
shiftPegawai.url = (options?: RouteQueryOptions) => {
    return shiftPegawai.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::shiftPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:232
 * @route '/rilt/shift-pegawai'
 */
shiftPegawai.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: shiftPegawai.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::shiftPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:232
 * @route '/rilt/shift-pegawai'
 */
shiftPegawai.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: shiftPegawai.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saveShiftPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:283
 * @route '/rilt/shift-pegawai'
 */
export const saveShiftPegawai = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveShiftPegawai.url(options),
    method: 'post',
})

saveShiftPegawai.definition = {
    methods: ["post"],
    url: '/rilt/shift-pegawai',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saveShiftPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:283
 * @route '/rilt/shift-pegawai'
 */
saveShiftPegawai.url = (options?: RouteQueryOptions) => {
    return saveShiftPegawai.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saveShiftPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:283
 * @route '/rilt/shift-pegawai'
 */
saveShiftPegawai.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveShiftPegawai.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::shiftPegawaiEdit
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:324
 * @route '/rilt/shift-pegawai-edit'
 */
export const shiftPegawaiEdit = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: shiftPegawaiEdit.url(options),
    method: 'get',
})

shiftPegawaiEdit.definition = {
    methods: ["get","head"],
    url: '/rilt/shift-pegawai-edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::shiftPegawaiEdit
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:324
 * @route '/rilt/shift-pegawai-edit'
 */
shiftPegawaiEdit.url = (options?: RouteQueryOptions) => {
    return shiftPegawaiEdit.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::shiftPegawaiEdit
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:324
 * @route '/rilt/shift-pegawai-edit'
 */
shiftPegawaiEdit.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: shiftPegawaiEdit.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::shiftPegawaiEdit
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:324
 * @route '/rilt/shift-pegawai-edit'
 */
shiftPegawaiEdit.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: shiftPegawaiEdit.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saveShiftPegawaiBulk
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:370
 * @route '/rilt/shift-pegawai-edit/bulk'
 */
export const saveShiftPegawaiBulk = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveShiftPegawaiBulk.url(options),
    method: 'post',
})

saveShiftPegawaiBulk.definition = {
    methods: ["post"],
    url: '/rilt/shift-pegawai-edit/bulk',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saveShiftPegawaiBulk
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:370
 * @route '/rilt/shift-pegawai-edit/bulk'
 */
saveShiftPegawaiBulk.url = (options?: RouteQueryOptions) => {
    return saveShiftPegawaiBulk.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::saveShiftPegawaiBulk
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:370
 * @route '/rilt/shift-pegawai-edit/bulk'
 */
saveShiftPegawaiBulk.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: saveShiftPegawaiBulk.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::resetMasuk
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:405
 * @route '/rilt/shift-pegawai-edit/{shiftPegawai}/reset-masuk'
 */
export const resetMasuk = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resetMasuk.url(args, options),
    method: 'post',
})

resetMasuk.definition = {
    methods: ["post"],
    url: '/rilt/shift-pegawai-edit/{shiftPegawai}/reset-masuk',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::resetMasuk
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:405
 * @route '/rilt/shift-pegawai-edit/{shiftPegawai}/reset-masuk'
 */
resetMasuk.url = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { shiftPegawai: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { shiftPegawai: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    shiftPegawai: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        shiftPegawai: typeof args.shiftPegawai === 'object'
                ? args.shiftPegawai.id
                : args.shiftPegawai,
                }

    return resetMasuk.definition.url
            .replace('{shiftPegawai}', parsedArgs.shiftPegawai.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::resetMasuk
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:405
 * @route '/rilt/shift-pegawai-edit/{shiftPegawai}/reset-masuk'
 */
resetMasuk.post = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resetMasuk.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::resetPulang
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:423
 * @route '/rilt/shift-pegawai-edit/{shiftPegawai}/reset-pulang'
 */
export const resetPulang = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resetPulang.url(args, options),
    method: 'post',
})

resetPulang.definition = {
    methods: ["post"],
    url: '/rilt/shift-pegawai-edit/{shiftPegawai}/reset-pulang',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::resetPulang
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:423
 * @route '/rilt/shift-pegawai-edit/{shiftPegawai}/reset-pulang'
 */
resetPulang.url = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { shiftPegawai: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { shiftPegawai: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    shiftPegawai: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        shiftPegawai: typeof args.shiftPegawai === 'object'
                ? args.shiftPegawai.id
                : args.shiftPegawai,
                }

    return resetPulang.definition.url
            .replace('{shiftPegawai}', parsedArgs.shiftPegawai.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::resetPulang
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:423
 * @route '/rilt/shift-pegawai-edit/{shiftPegawai}/reset-pulang'
 */
resetPulang.post = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: resetPulang.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::destroyShiftPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:441
 * @route '/rilt/shift-pegawai-edit/{shiftPegawai}'
 */
export const destroyShiftPegawai = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyShiftPegawai.url(args, options),
    method: 'delete',
})

destroyShiftPegawai.definition = {
    methods: ["delete"],
    url: '/rilt/shift-pegawai-edit/{shiftPegawai}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::destroyShiftPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:441
 * @route '/rilt/shift-pegawai-edit/{shiftPegawai}'
 */
destroyShiftPegawai.url = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { shiftPegawai: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { shiftPegawai: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    shiftPegawai: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        shiftPegawai: typeof args.shiftPegawai === 'object'
                ? args.shiftPegawai.id
                : args.shiftPegawai,
                }

    return destroyShiftPegawai.definition.url
            .replace('{shiftPegawai}', parsedArgs.shiftPegawai.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::destroyShiftPegawai
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:441
 * @route '/rilt/shift-pegawai-edit/{shiftPegawai}'
 */
destroyShiftPegawai.delete = (args: { shiftPegawai: number | { id: number } } | [shiftPegawai: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyShiftPegawai.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::laporan
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:455
 * @route '/rilt/laporan-absensi'
 */
export const laporan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporan.url(options),
    method: 'get',
})

laporan.definition = {
    methods: ["get","head"],
    url: '/rilt/laporan-absensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::laporan
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:455
 * @route '/rilt/laporan-absensi'
 */
laporan.url = (options?: RouteQueryOptions) => {
    return laporan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::laporan
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:455
 * @route '/rilt/laporan-absensi'
 */
laporan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: laporan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::laporan
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:455
 * @route '/rilt/laporan-absensi'
 */
laporan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: laporan.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::printLaporan
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:498
 * @route '/rilt/print-laporan-absensi'
 */
export const printLaporan = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printLaporan.url(options),
    method: 'get',
})

printLaporan.definition = {
    methods: ["get","head"],
    url: '/rilt/print-laporan-absensi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::printLaporan
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:498
 * @route '/rilt/print-laporan-absensi'
 */
printLaporan.url = (options?: RouteQueryOptions) => {
    return printLaporan.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::printLaporan
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:498
 * @route '/rilt/print-laporan-absensi'
 */
printLaporan.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printLaporan.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::printLaporan
 * @see app/Http/Controllers/Rilt/Absensi/AbsensiController.php:498
 * @route '/rilt/print-laporan-absensi'
 */
printLaporan.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: printLaporan.url(options),
    method: 'head',
})
const AbsensiController = { proses, absenMasuk, absenPulang, lokasiSaya, lokasiAbsensi, saveLokasiAbsensi, shiftAbsensi, saveShiftAbsensi, destroyShiftAbsensi, importShiftAbsensi, exportShiftAbsensi, shiftPegawai, saveShiftPegawai, shiftPegawaiEdit, saveShiftPegawaiBulk, resetMasuk, resetPulang, destroyShiftPegawai, laporan, printLaporan }

export default AbsensiController
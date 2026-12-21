import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::masuk
 * @see [unknown]:0
 * @route '/rilt/absensi-proses/{shiftPegawai}/masuk'
 */
export const masuk = (args: { shiftPegawai: string | number } | [shiftPegawai: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: masuk.url(args, options),
    method: 'post',
})

masuk.definition = {
    methods: ["post"],
    url: '/rilt/absensi-proses/{shiftPegawai}/masuk',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::masuk
 * @see [unknown]:0
 * @route '/rilt/absensi-proses/{shiftPegawai}/masuk'
 */
masuk.url = (args: { shiftPegawai: string | number } | [shiftPegawai: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { shiftPegawai: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    shiftPegawai: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        shiftPegawai: args.shiftPegawai,
                }

    return masuk.definition.url
            .replace('{shiftPegawai}', parsedArgs.shiftPegawai.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::masuk
 * @see [unknown]:0
 * @route '/rilt/absensi-proses/{shiftPegawai}/masuk'
 */
masuk.post = (args: { shiftPegawai: string | number } | [shiftPegawai: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: masuk.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::pulang
 * @see [unknown]:0
 * @route '/rilt/absensi-proses/{shiftPegawai}/pulang'
 */
export const pulang = (args: { shiftPegawai: string | number } | [shiftPegawai: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: pulang.url(args, options),
    method: 'post',
})

pulang.definition = {
    methods: ["post"],
    url: '/rilt/absensi-proses/{shiftPegawai}/pulang',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::pulang
 * @see [unknown]:0
 * @route '/rilt/absensi-proses/{shiftPegawai}/pulang'
 */
pulang.url = (args: { shiftPegawai: string | number } | [shiftPegawai: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { shiftPegawai: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    shiftPegawai: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        shiftPegawai: args.shiftPegawai,
                }

    return pulang.definition.url
            .replace('{shiftPegawai}', parsedArgs.shiftPegawai.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Absensi\AbsensiController::pulang
 * @see [unknown]:0
 * @route '/rilt/absensi-proses/{shiftPegawai}/pulang'
 */
pulang.post = (args: { shiftPegawai: string | number } | [shiftPegawai: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: pulang.url(args, options),
    method: 'post',
})
const proses = {
    masuk: Object.assign(masuk, masuk),
pulang: Object.assign(pulang, pulang),
}

export default proses
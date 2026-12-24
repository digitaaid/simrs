import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::generate
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:522
 * @route '/rilt/keuangan/kepegawaian/generate'
 */
export const generate = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: generate.url(options),
    method: 'post',
})

generate.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/kepegawaian/generate',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::generate
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:522
 * @route '/rilt/keuangan/kepegawaian/generate'
 */
generate.url = (options?: RouteQueryOptions) => {
    return generate.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::generate
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:522
 * @route '/rilt/keuangan/kepegawaian/generate'
 */
generate.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: generate.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::slip
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:599
 * @route '/rilt/keuangan/kepegawaian/slip'
 */
export const slip = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: slip.url(options),
    method: 'post',
})

slip.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/kepegawaian/slip',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::slip
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:599
 * @route '/rilt/keuangan/kepegawaian/slip'
 */
slip.url = (options?: RouteQueryOptions) => {
    return slip.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::slip
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:599
 * @route '/rilt/keuangan/kepegawaian/slip'
 */
slip.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: slip.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::setujui
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:661
 * @route '/rilt/keuangan/kepegawaian/{payroll}/setujui'
 */
export const setujui = (args: { payroll: number | { id: number } } | [payroll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: setujui.url(args, options),
    method: 'post',
})

setujui.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/kepegawaian/{payroll}/setujui',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::setujui
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:661
 * @route '/rilt/keuangan/kepegawaian/{payroll}/setujui'
 */
setujui.url = (args: { payroll: number | { id: number } } | [payroll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { payroll: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { payroll: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    payroll: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        payroll: typeof args.payroll === 'object'
                ? args.payroll.id
                : args.payroll,
                }

    return setujui.definition.url
            .replace('{payroll}', parsedArgs.payroll.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::setujui
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:661
 * @route '/rilt/keuangan/kepegawaian/{payroll}/setujui'
 */
setujui.post = (args: { payroll: number | { id: number } } | [payroll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: setujui.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::bayar
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:673
 * @route '/rilt/keuangan/kepegawaian/{payroll}/bayar'
 */
export const bayar = (args: { payroll: number | { id: number } } | [payroll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bayar.url(args, options),
    method: 'post',
})

bayar.definition = {
    methods: ["post"],
    url: '/rilt/keuangan/kepegawaian/{payroll}/bayar',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::bayar
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:673
 * @route '/rilt/keuangan/kepegawaian/{payroll}/bayar'
 */
bayar.url = (args: { payroll: number | { id: number } } | [payroll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { payroll: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { payroll: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    payroll: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        payroll: typeof args.payroll === 'object'
                ? args.payroll.id
                : args.payroll,
                }

    return bayar.definition.url
            .replace('{payroll}', parsedArgs.payroll.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::bayar
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:673
 * @route '/rilt/keuangan/kepegawaian/{payroll}/bayar'
 */
bayar.post = (args: { payroll: number | { id: number } } | [payroll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: bayar.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::destroy
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:718
 * @route '/rilt/keuangan/kepegawaian/{payroll}'
 */
export const destroy = (args: { payroll: number | { id: number } } | [payroll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/rilt/keuangan/kepegawaian/{payroll}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::destroy
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:718
 * @route '/rilt/keuangan/kepegawaian/{payroll}'
 */
destroy.url = (args: { payroll: number | { id: number } } | [payroll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { payroll: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { payroll: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    payroll: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        payroll: typeof args.payroll === 'object'
                ? args.payroll.id
                : args.payroll,
                }

    return destroy.definition.url
            .replace('{payroll}', parsedArgs.payroll.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Rilt\Keuangan\KeuanganRiltController::destroy
 * @see app/Http/Controllers/Rilt/Keuangan/KeuanganRiltController.php:718
 * @route '/rilt/keuangan/kepegawaian/{payroll}'
 */
destroy.delete = (args: { payroll: number | { id: number } } | [payroll: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})
const kepegawaian = {
    generate: Object.assign(generate, generate),
slip: Object.assign(slip, slip),
setujui: Object.assign(setujui, setujui),
bayar: Object.assign(bayar, bayar),
destroy: Object.assign(destroy, destroy),
}

export default kepegawaian
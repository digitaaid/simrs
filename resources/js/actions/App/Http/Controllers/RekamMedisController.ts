import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\RekamMedisController::resumerajal
 * @see app/Http/Controllers/RekamMedisController.php:22
 * @route '/resumerajal/{kodebooking}'
 */
export const resumerajal = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: resumerajal.url(args, options),
    method: 'get',
})

resumerajal.definition = {
    methods: ["get","head"],
    url: '/resumerajal/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::resumerajal
 * @see app/Http/Controllers/RekamMedisController.php:22
 * @route '/resumerajal/{kodebooking}'
 */
resumerajal.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return resumerajal.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::resumerajal
 * @see app/Http/Controllers/RekamMedisController.php:22
 * @route '/resumerajal/{kodebooking}'
 */
resumerajal.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: resumerajal.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::resumerajal
 * @see app/Http/Controllers/RekamMedisController.php:22
 * @route '/resumerajal/{kodebooking}'
 */
resumerajal.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: resumerajal.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::resumerajalf
 * @see app/Http/Controllers/RekamMedisController.php:43
 * @route '/resumerajalf/{kodebooking}'
 */
export const resumerajalf = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: resumerajalf.url(args, options),
    method: 'get',
})

resumerajalf.definition = {
    methods: ["get","head"],
    url: '/resumerajalf/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::resumerajalf
 * @see app/Http/Controllers/RekamMedisController.php:43
 * @route '/resumerajalf/{kodebooking}'
 */
resumerajalf.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return resumerajalf.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::resumerajalf
 * @see app/Http/Controllers/RekamMedisController.php:43
 * @route '/resumerajalf/{kodebooking}'
 */
resumerajalf.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: resumerajalf.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::resumerajalf
 * @see app/Http/Controllers/RekamMedisController.php:43
 * @route '/resumerajalf/{kodebooking}'
 */
resumerajalf.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: resumerajalf.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_cpptranap
 * @see app/Http/Controllers/RekamMedisController.php:135
 * @route '/print_cpptranap'
 */
export const print_cpptranap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_cpptranap.url(options),
    method: 'get',
})

print_cpptranap.definition = {
    methods: ["get","head"],
    url: '/print_cpptranap',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_cpptranap
 * @see app/Http/Controllers/RekamMedisController.php:135
 * @route '/print_cpptranap'
 */
print_cpptranap.url = (options?: RouteQueryOptions) => {
    return print_cpptranap.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_cpptranap
 * @see app/Http/Controllers/RekamMedisController.php:135
 * @route '/print_cpptranap'
 */
print_cpptranap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_cpptranap.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_cpptranap
 * @see app/Http/Controllers/RekamMedisController.php:135
 * @route '/print_cpptranap'
 */
print_cpptranap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_cpptranap.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_handover_ranap
 * @see app/Http/Controllers/RekamMedisController.php:155
 * @route '/print_handoverranap'
 */
export const print_handover_ranap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_handover_ranap.url(options),
    method: 'get',
})

print_handover_ranap.definition = {
    methods: ["get","head"],
    url: '/print_handoverranap',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_handover_ranap
 * @see app/Http/Controllers/RekamMedisController.php:155
 * @route '/print_handoverranap'
 */
print_handover_ranap.url = (options?: RouteQueryOptions) => {
    return print_handover_ranap.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_handover_ranap
 * @see app/Http/Controllers/RekamMedisController.php:155
 * @route '/print_handoverranap'
 */
print_handover_ranap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_handover_ranap.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_handover_ranap
 * @see app/Http/Controllers/RekamMedisController.php:155
 * @route '/print_handoverranap'
 */
print_handover_ranap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_handover_ranap.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_discharge_planning_ranap
 * @see app/Http/Controllers/RekamMedisController.php:173
 * @route '/print_dischargeplanningranap'
 */
export const print_discharge_planning_ranap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_discharge_planning_ranap.url(options),
    method: 'get',
})

print_discharge_planning_ranap.definition = {
    methods: ["get","head"],
    url: '/print_dischargeplanningranap',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_discharge_planning_ranap
 * @see app/Http/Controllers/RekamMedisController.php:173
 * @route '/print_dischargeplanningranap'
 */
print_discharge_planning_ranap.url = (options?: RouteQueryOptions) => {
    return print_discharge_planning_ranap.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_discharge_planning_ranap
 * @see app/Http/Controllers/RekamMedisController.php:173
 * @route '/print_dischargeplanningranap'
 */
print_discharge_planning_ranap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_discharge_planning_ranap.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_discharge_planning_ranap
 * @see app/Http/Controllers/RekamMedisController.php:173
 * @route '/print_dischargeplanningranap'
 */
print_discharge_planning_ranap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_discharge_planning_ranap.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_resumeranap
 * @see app/Http/Controllers/RekamMedisController.php:191
 * @route '/print_resumeranap'
 */
export const print_resumeranap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_resumeranap.url(options),
    method: 'get',
})

print_resumeranap.definition = {
    methods: ["get","head"],
    url: '/print_resumeranap',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_resumeranap
 * @see app/Http/Controllers/RekamMedisController.php:191
 * @route '/print_resumeranap'
 */
print_resumeranap.url = (options?: RouteQueryOptions) => {
    return print_resumeranap.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_resumeranap
 * @see app/Http/Controllers/RekamMedisController.php:191
 * @route '/print_resumeranap'
 */
print_resumeranap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_resumeranap.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_resumeranap
 * @see app/Http/Controllers/RekamMedisController.php:191
 * @route '/print_resumeranap'
 */
print_resumeranap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_resumeranap.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::rajal_print
 * @see app/Http/Controllers/RekamMedisController.php:66
 * @route '/rekammedis/rajal_print/{kodebooking}'
 */
export const rajal_print = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal_print.url(args, options),
    method: 'get',
})

rajal_print.definition = {
    methods: ["get","head"],
    url: '/rekammedis/rajal_print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::rajal_print
 * @see app/Http/Controllers/RekamMedisController.php:66
 * @route '/rekammedis/rajal_print/{kodebooking}'
 */
rajal_print.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return rajal_print.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::rajal_print
 * @see app/Http/Controllers/RekamMedisController.php:66
 * @route '/rekammedis/rajal_print/{kodebooking}'
 */
rajal_print.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal_print.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::rajal_print
 * @see app/Http/Controllers/RekamMedisController.php:66
 * @route '/rekammedis/rajal_print/{kodebooking}'
 */
rajal_print.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajal_print.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::rajal_printf
 * @see app/Http/Controllers/RekamMedisController.php:130
 * @route '/rekammedis/rajal_printf/{kodebooking}'
 */
export const rajal_printf = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal_printf.url(args, options),
    method: 'get',
})

rajal_printf.definition = {
    methods: ["get","head"],
    url: '/rekammedis/rajal_printf/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::rajal_printf
 * @see app/Http/Controllers/RekamMedisController.php:130
 * @route '/rekammedis/rajal_printf/{kodebooking}'
 */
rajal_printf.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return rajal_printf.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::rajal_printf
 * @see app/Http/Controllers/RekamMedisController.php:130
 * @route '/rekammedis/rajal_printf/{kodebooking}'
 */
rajal_printf.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: rajal_printf.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::rajal_printf
 * @see app/Http/Controllers/RekamMedisController.php:130
 * @route '/rekammedis/rajal_printf/{kodebooking}'
 */
rajal_printf.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: rajal_printf.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_triase_igd
 * @see app/Http/Controllers/RekamMedisController.php:211
 * @route '/igd/triase/print/{kodebooking}'
 */
export const print_triase_igd = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_triase_igd.url(args, options),
    method: 'get',
})

print_triase_igd.definition = {
    methods: ["get","head"],
    url: '/igd/triase/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_triase_igd
 * @see app/Http/Controllers/RekamMedisController.php:211
 * @route '/igd/triase/print/{kodebooking}'
 */
print_triase_igd.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print_triase_igd.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_triase_igd
 * @see app/Http/Controllers/RekamMedisController.php:211
 * @route '/igd/triase/print/{kodebooking}'
 */
print_triase_igd.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_triase_igd.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_triase_igd
 * @see app/Http/Controllers/RekamMedisController.php:211
 * @route '/igd/triase/print/{kodebooking}'
 */
print_triase_igd.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_triase_igd.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_igd
 * @see app/Http/Controllers/RekamMedisController.php:227
 * @route '/igd/asesmen/print/{kodebooking}'
 */
export const print_asesmen_igd = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_asesmen_igd.url(args, options),
    method: 'get',
})

print_asesmen_igd.definition = {
    methods: ["get","head"],
    url: '/igd/asesmen/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_igd
 * @see app/Http/Controllers/RekamMedisController.php:227
 * @route '/igd/asesmen/print/{kodebooking}'
 */
print_asesmen_igd.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print_asesmen_igd.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_igd
 * @see app/Http/Controllers/RekamMedisController.php:227
 * @route '/igd/asesmen/print/{kodebooking}'
 */
print_asesmen_igd.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_asesmen_igd.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_igd
 * @see app/Http/Controllers/RekamMedisController.php:227
 * @route '/igd/asesmen/print/{kodebooking}'
 */
print_asesmen_igd.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_asesmen_igd.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_keperawatan_igd
 * @see app/Http/Controllers/RekamMedisController.php:249
 * @route '/igd/asesmen-keperawatan/print/{kodebooking}'
 */
export const print_asesmen_keperawatan_igd = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_asesmen_keperawatan_igd.url(args, options),
    method: 'get',
})

print_asesmen_keperawatan_igd.definition = {
    methods: ["get","head"],
    url: '/igd/asesmen-keperawatan/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_keperawatan_igd
 * @see app/Http/Controllers/RekamMedisController.php:249
 * @route '/igd/asesmen-keperawatan/print/{kodebooking}'
 */
print_asesmen_keperawatan_igd.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print_asesmen_keperawatan_igd.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_keperawatan_igd
 * @see app/Http/Controllers/RekamMedisController.php:249
 * @route '/igd/asesmen-keperawatan/print/{kodebooking}'
 */
print_asesmen_keperawatan_igd.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_asesmen_keperawatan_igd.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_keperawatan_igd
 * @see app/Http/Controllers/RekamMedisController.php:249
 * @route '/igd/asesmen-keperawatan/print/{kodebooking}'
 */
print_asesmen_keperawatan_igd.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_asesmen_keperawatan_igd.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_keperawatan_rajal
 * @see app/Http/Controllers/RekamMedisController.php:271
 * @route '/rajal/asesmen-keperawatan/print/{kodebooking}'
 */
export const print_asesmen_keperawatan_rajal = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_asesmen_keperawatan_rajal.url(args, options),
    method: 'get',
})

print_asesmen_keperawatan_rajal.definition = {
    methods: ["get","head"],
    url: '/rajal/asesmen-keperawatan/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_keperawatan_rajal
 * @see app/Http/Controllers/RekamMedisController.php:271
 * @route '/rajal/asesmen-keperawatan/print/{kodebooking}'
 */
print_asesmen_keperawatan_rajal.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print_asesmen_keperawatan_rajal.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_keperawatan_rajal
 * @see app/Http/Controllers/RekamMedisController.php:271
 * @route '/rajal/asesmen-keperawatan/print/{kodebooking}'
 */
print_asesmen_keperawatan_rajal.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_asesmen_keperawatan_rajal.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_keperawatan_rajal
 * @see app/Http/Controllers/RekamMedisController.php:271
 * @route '/rajal/asesmen-keperawatan/print/{kodebooking}'
 */
print_asesmen_keperawatan_rajal.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_asesmen_keperawatan_rajal.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_medis_rajal
 * @see app/Http/Controllers/RekamMedisController.php:289
 * @route '/rajal/asesmen-medis/print/{kodebooking}'
 */
export const print_asesmen_medis_rajal = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_asesmen_medis_rajal.url(args, options),
    method: 'get',
})

print_asesmen_medis_rajal.definition = {
    methods: ["get","head"],
    url: '/rajal/asesmen-medis/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_medis_rajal
 * @see app/Http/Controllers/RekamMedisController.php:289
 * @route '/rajal/asesmen-medis/print/{kodebooking}'
 */
print_asesmen_medis_rajal.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print_asesmen_medis_rajal.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_medis_rajal
 * @see app/Http/Controllers/RekamMedisController.php:289
 * @route '/rajal/asesmen-medis/print/{kodebooking}'
 */
print_asesmen_medis_rajal.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_asesmen_medis_rajal.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_medis_rajal
 * @see app/Http/Controllers/RekamMedisController.php:289
 * @route '/rajal/asesmen-medis/print/{kodebooking}'
 */
print_asesmen_medis_rajal.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_asesmen_medis_rajal.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_berkas_rajal
 * @see app/Http/Controllers/RekamMedisController.php:309
 * @route '/rajal/berkas/print/{kodebooking}'
 */
export const print_berkas_rajal = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_berkas_rajal.url(args, options),
    method: 'get',
})

print_berkas_rajal.definition = {
    methods: ["get","head"],
    url: '/rajal/berkas/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_berkas_rajal
 * @see app/Http/Controllers/RekamMedisController.php:309
 * @route '/rajal/berkas/print/{kodebooking}'
 */
print_berkas_rajal.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print_berkas_rajal.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_berkas_rajal
 * @see app/Http/Controllers/RekamMedisController.php:309
 * @route '/rajal/berkas/print/{kodebooking}'
 */
print_berkas_rajal.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_berkas_rajal.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_berkas_rajal
 * @see app/Http/Controllers/RekamMedisController.php:309
 * @route '/rajal/berkas/print/{kodebooking}'
 */
print_berkas_rajal.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_berkas_rajal.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_observasi_igd
 * @see app/Http/Controllers/RekamMedisController.php:422
 * @route '/igd/observasi/print/{kodebooking}'
 */
export const print_observasi_igd = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_observasi_igd.url(args, options),
    method: 'get',
})

print_observasi_igd.definition = {
    methods: ["get","head"],
    url: '/igd/observasi/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_observasi_igd
 * @see app/Http/Controllers/RekamMedisController.php:422
 * @route '/igd/observasi/print/{kodebooking}'
 */
print_observasi_igd.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print_observasi_igd.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_observasi_igd
 * @see app/Http/Controllers/RekamMedisController.php:422
 * @route '/igd/observasi/print/{kodebooking}'
 */
print_observasi_igd.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_observasi_igd.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_observasi_igd
 * @see app/Http/Controllers/RekamMedisController.php:422
 * @route '/igd/observasi/print/{kodebooking}'
 */
print_observasi_igd.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_observasi_igd.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_discharge_planning_igd
 * @see app/Http/Controllers/RekamMedisController.php:436
 * @route '/igd/discharge-planning/print/{kodebooking}'
 */
export const print_discharge_planning_igd = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_discharge_planning_igd.url(args, options),
    method: 'get',
})

print_discharge_planning_igd.definition = {
    methods: ["get","head"],
    url: '/igd/discharge-planning/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_discharge_planning_igd
 * @see app/Http/Controllers/RekamMedisController.php:436
 * @route '/igd/discharge-planning/print/{kodebooking}'
 */
print_discharge_planning_igd.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print_discharge_planning_igd.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_discharge_planning_igd
 * @see app/Http/Controllers/RekamMedisController.php:436
 * @route '/igd/discharge-planning/print/{kodebooking}'
 */
print_discharge_planning_igd.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_discharge_planning_igd.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_discharge_planning_igd
 * @see app/Http/Controllers/RekamMedisController.php:436
 * @route '/igd/discharge-planning/print/{kodebooking}'
 */
print_discharge_planning_igd.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_discharge_planning_igd.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_resume_medis_igd
 * @see app/Http/Controllers/RekamMedisController.php:454
 * @route '/igd/resume-medis/print/{kodebooking}'
 */
export const print_resume_medis_igd = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_resume_medis_igd.url(args, options),
    method: 'get',
})

print_resume_medis_igd.definition = {
    methods: ["get","head"],
    url: '/igd/resume-medis/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_resume_medis_igd
 * @see app/Http/Controllers/RekamMedisController.php:454
 * @route '/igd/resume-medis/print/{kodebooking}'
 */
print_resume_medis_igd.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print_resume_medis_igd.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_resume_medis_igd
 * @see app/Http/Controllers/RekamMedisController.php:454
 * @route '/igd/resume-medis/print/{kodebooking}'
 */
print_resume_medis_igd.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_resume_medis_igd.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_resume_medis_igd
 * @see app/Http/Controllers/RekamMedisController.php:454
 * @route '/igd/resume-medis/print/{kodebooking}'
 */
print_resume_medis_igd.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_resume_medis_igd.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_berkas_igd
 * @see app/Http/Controllers/RekamMedisController.php:468
 * @route '/igd/berkas/print/{kodebooking}'
 */
export const print_berkas_igd = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_berkas_igd.url(args, options),
    method: 'get',
})

print_berkas_igd.definition = {
    methods: ["get","head"],
    url: '/igd/berkas/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_berkas_igd
 * @see app/Http/Controllers/RekamMedisController.php:468
 * @route '/igd/berkas/print/{kodebooking}'
 */
print_berkas_igd.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print_berkas_igd.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_berkas_igd
 * @see app/Http/Controllers/RekamMedisController.php:468
 * @route '/igd/berkas/print/{kodebooking}'
 */
print_berkas_igd.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_berkas_igd.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_berkas_igd
 * @see app/Http/Controllers/RekamMedisController.php:468
 * @route '/igd/berkas/print/{kodebooking}'
 */
print_berkas_igd.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_berkas_igd.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_spri_ranap
 * @see app/Http/Controllers/RekamMedisController.php:524
 * @route '/ranap/spri/print/{id}'
 */
export const print_spri_ranap = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_spri_ranap.url(args, options),
    method: 'get',
})

print_spri_ranap.definition = {
    methods: ["get","head"],
    url: '/ranap/spri/print/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_spri_ranap
 * @see app/Http/Controllers/RekamMedisController.php:524
 * @route '/ranap/spri/print/{id}'
 */
print_spri_ranap.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return print_spri_ranap.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_spri_ranap
 * @see app/Http/Controllers/RekamMedisController.php:524
 * @route '/ranap/spri/print/{id}'
 */
print_spri_ranap.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_spri_ranap.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_spri_ranap
 * @see app/Http/Controllers/RekamMedisController.php:524
 * @route '/ranap/spri/print/{id}'
 */
print_spri_ranap.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_spri_ranap.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_ranap
 * @see app/Http/Controllers/RekamMedisController.php:533
 * @route '/ranap/asesmen/print/{kodebooking}'
 */
export const print_asesmen_ranap = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_asesmen_ranap.url(args, options),
    method: 'get',
})

print_asesmen_ranap.definition = {
    methods: ["get","head"],
    url: '/ranap/asesmen/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_ranap
 * @see app/Http/Controllers/RekamMedisController.php:533
 * @route '/ranap/asesmen/print/{kodebooking}'
 */
print_asesmen_ranap.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print_asesmen_ranap.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_ranap
 * @see app/Http/Controllers/RekamMedisController.php:533
 * @route '/ranap/asesmen/print/{kodebooking}'
 */
print_asesmen_ranap.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_asesmen_ranap.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_asesmen_ranap
 * @see app/Http/Controllers/RekamMedisController.php:533
 * @route '/ranap/asesmen/print/{kodebooking}'
 */
print_asesmen_ranap.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_asesmen_ranap.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_implementasi_evaluasi_ranap
 * @see app/Http/Controllers/RekamMedisController.php:555
 * @route '/ranap/implementasi-evaluasi/print/{kodebooking}'
 */
export const print_implementasi_evaluasi_ranap = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_implementasi_evaluasi_ranap.url(args, options),
    method: 'get',
})

print_implementasi_evaluasi_ranap.definition = {
    methods: ["get","head"],
    url: '/ranap/implementasi-evaluasi/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_implementasi_evaluasi_ranap
 * @see app/Http/Controllers/RekamMedisController.php:555
 * @route '/ranap/implementasi-evaluasi/print/{kodebooking}'
 */
print_implementasi_evaluasi_ranap.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print_implementasi_evaluasi_ranap.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_implementasi_evaluasi_ranap
 * @see app/Http/Controllers/RekamMedisController.php:555
 * @route '/ranap/implementasi-evaluasi/print/{kodebooking}'
 */
print_implementasi_evaluasi_ranap.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_implementasi_evaluasi_ranap.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_implementasi_evaluasi_ranap
 * @see app/Http/Controllers/RekamMedisController.php:555
 * @route '/ranap/implementasi-evaluasi/print/{kodebooking}'
 */
print_implementasi_evaluasi_ranap.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_implementasi_evaluasi_ranap.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_grafik_ranap
 * @see app/Http/Controllers/RekamMedisController.php:568
 * @route '/ranap/grafik/print/{kodebooking}'
 */
export const print_grafik_ranap = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_grafik_ranap.url(args, options),
    method: 'get',
})

print_grafik_ranap.definition = {
    methods: ["get","head"],
    url: '/ranap/grafik/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_grafik_ranap
 * @see app/Http/Controllers/RekamMedisController.php:568
 * @route '/ranap/grafik/print/{kodebooking}'
 */
print_grafik_ranap.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print_grafik_ranap.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_grafik_ranap
 * @see app/Http/Controllers/RekamMedisController.php:568
 * @route '/ranap/grafik/print/{kodebooking}'
 */
print_grafik_ranap.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_grafik_ranap.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_grafik_ranap
 * @see app/Http/Controllers/RekamMedisController.php:568
 * @route '/ranap/grafik/print/{kodebooking}'
 */
print_grafik_ranap.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_grafik_ranap.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_perintah_lisan_ranap
 * @see app/Http/Controllers/RekamMedisController.php:587
 * @route '/ranap/perintah-lisan/print/{kodebooking}'
 */
export const print_perintah_lisan_ranap = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_perintah_lisan_ranap.url(args, options),
    method: 'get',
})

print_perintah_lisan_ranap.definition = {
    methods: ["get","head"],
    url: '/ranap/perintah-lisan/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_perintah_lisan_ranap
 * @see app/Http/Controllers/RekamMedisController.php:587
 * @route '/ranap/perintah-lisan/print/{kodebooking}'
 */
print_perintah_lisan_ranap.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print_perintah_lisan_ranap.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_perintah_lisan_ranap
 * @see app/Http/Controllers/RekamMedisController.php:587
 * @route '/ranap/perintah-lisan/print/{kodebooking}'
 */
print_perintah_lisan_ranap.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_perintah_lisan_ranap.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_perintah_lisan_ranap
 * @see app/Http/Controllers/RekamMedisController.php:587
 * @route '/ranap/perintah-lisan/print/{kodebooking}'
 */
print_perintah_lisan_ranap.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_perintah_lisan_ranap.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print_resume_keperawatan_ranap
 * @see app/Http/Controllers/RekamMedisController.php:600
 * @route '/ranap/resume-keperawatan/print/{kodebooking}'
 */
export const print_resume_keperawatan_ranap = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_resume_keperawatan_ranap.url(args, options),
    method: 'get',
})

print_resume_keperawatan_ranap.definition = {
    methods: ["get","head"],
    url: '/ranap/resume-keperawatan/print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print_resume_keperawatan_ranap
 * @see app/Http/Controllers/RekamMedisController.php:600
 * @route '/ranap/resume-keperawatan/print/{kodebooking}'
 */
print_resume_keperawatan_ranap.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print_resume_keperawatan_ranap.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print_resume_keperawatan_ranap
 * @see app/Http/Controllers/RekamMedisController.php:600
 * @route '/ranap/resume-keperawatan/print/{kodebooking}'
 */
print_resume_keperawatan_ranap.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_resume_keperawatan_ranap.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print_resume_keperawatan_ranap
 * @see app/Http/Controllers/RekamMedisController.php:600
 * @route '/ranap/resume-keperawatan/print/{kodebooking}'
 */
print_resume_keperawatan_ranap.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_resume_keperawatan_ranap.url(args, options),
    method: 'head',
})
const RekamMedisController = { resumerajal, resumerajalf, print_cpptranap, print_handover_ranap, print_discharge_planning_ranap, print_resumeranap, rajal_print, rajal_printf, print_triase_igd, print_asesmen_igd, print_asesmen_keperawatan_igd, print_asesmen_keperawatan_rajal, print_asesmen_medis_rajal, print_berkas_rajal, print_observasi_igd, print_discharge_planning_igd, print_resume_medis_igd, print_berkas_igd, print_spri_ranap, print_asesmen_ranap, print_implementasi_evaluasi_ranap, print_grafik_ranap, print_perintah_lisan_ranap, print_resume_keperawatan_ranap }

export default RekamMedisController
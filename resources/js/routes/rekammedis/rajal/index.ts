import { queryParams, type RouteQueryOptions, type RouteDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Livewire\Rekammedis\RekamMedisRajalEdit::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRajalEdit.php:7
 * @route '/livewire/rekam-medis/rajal/edit/{kodebooking}'
 */
export const edit = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/livewire/rekam-medis/rajal/edit/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Rekammedis\RekamMedisRajalEdit::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRajalEdit.php:7
 * @route '/livewire/rekam-medis/rajal/edit/{kodebooking}'
 */
edit.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return edit.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Livewire\Rekammedis\RekamMedisRajalEdit::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRajalEdit.php:7
 * @route '/livewire/rekam-medis/rajal/edit/{kodebooking}'
 */
edit.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Livewire\Rekammedis\RekamMedisRajalEdit::__invoke
 * @see app/Livewire/Rekammedis/RekamMedisRajalEdit.php:7
 * @route '/livewire/rekam-medis/rajal/edit/{kodebooking}'
 */
edit.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::print
 * @see app/Http/Controllers/RekamMedisController.php:66
 * @route '/rekammedis/rajal_print/{kodebooking}'
 */
export const print = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(args, options),
    method: 'get',
})

print.definition = {
    methods: ["get","head"],
    url: '/rekammedis/rajal_print/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::print
 * @see app/Http/Controllers/RekamMedisController.php:66
 * @route '/rekammedis/rajal_print/{kodebooking}'
 */
print.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return print.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::print
 * @see app/Http/Controllers/RekamMedisController.php:66
 * @route '/rekammedis/rajal_print/{kodebooking}'
 */
print.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::print
 * @see app/Http/Controllers/RekamMedisController.php:66
 * @route '/rekammedis/rajal_print/{kodebooking}'
 */
print.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print.url(args, options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\RekamMedisController::printf
 * @see app/Http/Controllers/RekamMedisController.php:130
 * @route '/rekammedis/rajal_printf/{kodebooking}'
 */
export const printf = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printf.url(args, options),
    method: 'get',
})

printf.definition = {
    methods: ["get","head"],
    url: '/rekammedis/rajal_printf/{kodebooking}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RekamMedisController::printf
 * @see app/Http/Controllers/RekamMedisController.php:130
 * @route '/rekammedis/rajal_printf/{kodebooking}'
 */
printf.url = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return printf.definition.url
            .replace('{kodebooking}', parsedArgs.kodebooking.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\RekamMedisController::printf
 * @see app/Http/Controllers/RekamMedisController.php:130
 * @route '/rekammedis/rajal_printf/{kodebooking}'
 */
printf.get = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: printf.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RekamMedisController::printf
 * @see app/Http/Controllers/RekamMedisController.php:130
 * @route '/rekammedis/rajal_printf/{kodebooking}'
 */
printf.head = (args: { kodebooking: string | number } | [kodebooking: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: printf.url(args, options),
    method: 'head',
})
const rajal = {
    edit: Object.assign(edit, edit),
print: Object.assign(print, print),
printf: Object.assign(printf, printf),
}

export default rajal
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../../wayfinder'
/**
* @see \App\Livewire\Pasien\PasienLabel::__invoke
 * @see app/Livewire/Pasien/PasienLabel.php:7
 * @route '/label-pasien'
 */
const PasienLabel = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PasienLabel.url(options),
    method: 'get',
})

PasienLabel.definition = {
    methods: ["get","head"],
    url: '/label-pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Pasien\PasienLabel::__invoke
 * @see app/Livewire/Pasien/PasienLabel.php:7
 * @route '/label-pasien'
 */
PasienLabel.url = (options?: RouteQueryOptions) => {
    return PasienLabel.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Pasien\PasienLabel::__invoke
 * @see app/Livewire/Pasien/PasienLabel.php:7
 * @route '/label-pasien'
 */
PasienLabel.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PasienLabel.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Pasien\PasienLabel::__invoke
 * @see app/Livewire/Pasien/PasienLabel.php:7
 * @route '/label-pasien'
 */
PasienLabel.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PasienLabel.url(options),
    method: 'head',
})

/**
* @see \App\Livewire\Pasien\PasienLabel::print_label
 * @see app/Livewire/Pasien/PasienLabel.php:16
 * @route '/pasien/print_label_pasien'
 */
export const print_label = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_label.url(options),
    method: 'get',
})

print_label.definition = {
    methods: ["get","head"],
    url: '/pasien/print_label_pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Pasien\PasienLabel::print_label
 * @see app/Livewire/Pasien/PasienLabel.php:16
 * @route '/pasien/print_label_pasien'
 */
print_label.url = (options?: RouteQueryOptions) => {
    return print_label.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Pasien\PasienLabel::print_label
 * @see app/Livewire/Pasien/PasienLabel.php:16
 * @route '/pasien/print_label_pasien'
 */
print_label.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print_label.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Pasien\PasienLabel::print_label
 * @see app/Livewire/Pasien/PasienLabel.php:16
 * @route '/pasien/print_label_pasien'
 */
print_label.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print_label.url(options),
    method: 'head',
})
PasienLabel.print_label = print_label

export default PasienLabel
import { queryParams, type RouteQueryOptions, type RouteDefinition } from './../../../wayfinder'
/**
* @see \App\Livewire\Pasien\PasienLabel::pasien
 * @see app/Livewire/Pasien/PasienLabel.php:16
 * @route '/pasien/print_label_pasien'
 */
export const pasien = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pasien.url(options),
    method: 'get',
})

pasien.definition = {
    methods: ["get","head"],
    url: '/pasien/print_label_pasien',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Livewire\Pasien\PasienLabel::pasien
 * @see app/Livewire/Pasien/PasienLabel.php:16
 * @route '/pasien/print_label_pasien'
 */
pasien.url = (options?: RouteQueryOptions) => {
    return pasien.definition.url + queryParams(options)
}

/**
* @see \App\Livewire\Pasien\PasienLabel::pasien
 * @see app/Livewire/Pasien/PasienLabel.php:16
 * @route '/pasien/print_label_pasien'
 */
pasien.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pasien.url(options),
    method: 'get',
})
/**
* @see \App\Livewire\Pasien\PasienLabel::pasien
 * @see app/Livewire/Pasien/PasienLabel.php:16
 * @route '/pasien/print_label_pasien'
 */
pasien.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pasien.url(options),
    method: 'head',
})
const label = {
    pasien: Object.assign(pasien, pasien),
}

export default label
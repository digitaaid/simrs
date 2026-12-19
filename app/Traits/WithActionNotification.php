<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Validation\ValidationException;

trait WithActionNotification
{
    /**
     * Tampilkan notifikasi sukses melalui flash() dan toast event Livewire.
     */
    protected function notifySuccess(string $message, string $title = 'Berhasil')
    {
        $this->dispatch('app-notify', type: 'success', title: $title, message: $message);

        return flash($message, 'success');
    }

    /**
     * Tampilkan notifikasi error melalui flash() dan toast event Livewire.
     */
    protected function notifyError(string $message, string $title = 'Gagal')
    {
        $this->dispatch('app-notify', type: 'error', title: $title, message: $message);

        return flash($message, 'danger');
    }

    /**
     * Tampilkan notifikasi peringatan melalui flash() dan toast event Livewire.
     */
    protected function notifyWarning(string $message, string $title = 'Peringatan')
    {
        $this->dispatch('app-notify', type: 'warning', title: $title, message: $message);

        return flash($message, 'warning');
    }

    /**
     * Jalankan validasi Livewire dan kirim ringkasan error ke toast + flash bila gagal.
     *
     * @throws ValidationException
     */
    protected function validateWithNotify(array $rules, array $messages = [], array $attributes = []): array
    {
        try {
            return $this->validate($rules, $messages, $attributes);
        } catch (ValidationException $e) {
            $errorMsg = implode(' ', $e->validator->errors()->all());
            $this->notifyError($errorMsg, 'Validasi Gagal');
            throw $e;
        }
    }
}

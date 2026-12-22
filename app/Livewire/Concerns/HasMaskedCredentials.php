<?php

declare(strict_types=1);

namespace App\Livewire\Concerns;

use App\Support\ApiAuditLogger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait HasMaskedCredentials
{
    public bool $hasUserKey = false;

    public bool $hasSecretKey = false;

    public string $maskedUserKey = '';

    public string $maskedSecretKey = '';

    public ?string $revealedUserKey = null;

    public ?string $revealedSecretKey = null;

    public bool $showUserKey = false;

    public bool $showSecretKey = false;

    /**
     * Label modul untuk keperluan pesan UI dan ActivityLog.
     */
    abstract protected function credentialModuleLabel(): string;

    /**
     * Ambil record model pengaturan saat ini dari database.
     */
    abstract protected function resolveCredentialRecord(): ?Model;

    /**
     * Cek apakah user saat ini berhak melihat nilai penuh kredensial (unmask).
     */
    public function getCanRevealCredentialsProperty(): bool
    {
        $user = Auth::user();

        return $user !== null && $user->hasAnyRole(['Super Admin', 'Admin Super']);
    }

    /**
     * Segarkan status keberadaan dan preview masking kredensial tanpa memuat nilai asli ke state Livewire.
     */
    protected function syncCredentialMasks(?Model $record): void
    {
        $rawUserKey = (string) ($record?->getAttribute('userKey') ?? '');
        $rawSecretKey = (string) ($record?->getAttribute('secretKey') ?? '');

        $this->hasUserKey = $rawUserKey !== '';
        $this->hasSecretKey = $rawSecretKey !== '';
        $this->maskedUserKey = $this->hasUserKey ? ApiAuditLogger::maskIdentifier($rawUserKey) : '';
        $this->maskedSecretKey = $this->hasSecretKey ? ApiAuditLogger::maskIdentifier($rawSecretKey) : '';
        $this->hideAllCredentials();
    }

    /**
     * Bersihkan nilai penuh kredensial dari state Livewire.
     */
    protected function hideAllCredentials(): void
    {
        $this->showUserKey = false;
        $this->showSecretKey = false;
        $this->revealedUserKey = null;
        $this->revealedSecretKey = null;
    }

    /**
     * Toggle tampilkan / sembunyikan nilai penuh kredensial dengan otorisasi ketat dan audit ActivityLog.
     */
    public function toggleRevealCredential(string $field): void
    {
        if (! in_array($field, ['userKey', 'secretKey'], true)) {
            return;
        }

        $user = Auth::user();
        $module = $this->credentialModuleLabel();
        $fieldLabel = $field === 'userKey' ? 'User Key' : 'Secret Key';

        if (! $this->canRevealCredentials) {
            if ($user) {
                activity("Keamanan - Lihat Kredensial {$module}")
                    ->causedBy($user)
                    ->withProperties([
                        'module' => $module,
                        'field' => $field,
                        'authorized' => false,
                    ])
                    ->log("Percobaan tidak sah melihat {$fieldLabel} pada pengaturan {$module}");
            }

            flash('Anda tidak memiliki izin untuk melihat nilai penuh kredensial ini.', 'danger');

            return;
        }

        $showProp = $field === 'userKey' ? 'showUserKey' : 'showSecretKey';
        $revealProp = $field === 'userKey' ? 'revealedUserKey' : 'revealedSecretKey';

        if ($this->{$showProp}) {
            $this->{$showProp} = false;
            $this->{$revealProp} = null;

            return;
        }

        $record = $this->resolveCredentialRecord();
        $value = (string) ($record?->getAttribute($field) ?? '');

        if ($value === '') {
            flash("{$fieldLabel} belum tersimpan.", 'warning');

            return;
        }

        $this->{$revealProp} = $value;
        $this->{$showProp} = true;

        activity("Keamanan - Lihat Kredensial {$module}")
            ->causedBy($user)
            ->withProperties([
                'module' => $module,
                'field' => $field,
                'authorized' => true,
            ])
            ->log("User {$user->name} melihat nilai penuh {$fieldLabel} pada pengaturan {$module}");
    }
}

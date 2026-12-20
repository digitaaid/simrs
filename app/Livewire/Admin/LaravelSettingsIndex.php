<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Component;
use ReflectionClass;
use ReflectionNamedType;
use ReflectionProperty;
use Spatie\LaravelSettings\Settings;

class LaravelSettingsIndex extends Component
{
    public string $activeGroup = '';

    /** @var array<string, array<string, mixed>> */
    public array $form = [];

    public function mount(): void
    {
        $this->authorize('admin');

        $groups = $this->discoverSettingsGroups();
        if ($groups !== []) {
            $this->activeGroup = array_key_first($groups);
            $this->loadAllGroups($groups);
        }
    }

    public function selectGroup(string $group): void
    {
        $this->activeGroup = $group;
    }

    public function reloadGroup(string $group): void
    {
        $this->authorize('admin');

        $groups = $this->discoverSettingsGroups();
        if (! isset($groups[$group])) {
            return;
        }

        $this->loadGroupValues($group, $groups[$group]);
        $this->dispatch('settings-toast', message: "Pengaturan grup '{$group}' dimuat ulang.", type: 'success');
    }

    public function saveGroup(string $group): void
    {
        $this->authorize('admin');

        $groups = $this->discoverSettingsGroups();
        if (! isset($groups[$group])) {
            flash("Grup pengaturan '{$group}' tidak ditemukan.", 'danger');
            $this->dispatch('settings-toast', message: 'Grup pengaturan tidak ditemukan.', type: 'error');

            return;
        }

        try {
            $meta = $groups[$group];
            /** @var class-string<Settings> $class */
            $class = $meta['class'];
            /** @var Settings $instance */
            $instance = app($class);

            $payload = [];
            $changedNonEncrypted = [];

            foreach ($meta['fields'] as $field) {
                $name = $field['name'];
                $raw = $this->form[$group][$name] ?? null;

                $value = match ($field['type']) {
                    'bool' => (bool) $raw,
                    'int' => $field['nullable'] && ($raw === '' || $raw === null) ? null : (int) $raw,
                    'float' => $field['nullable'] && ($raw === '' || $raw === null) ? null : (float) $raw,
                    'array' => $this->decodeArrayValue($raw, $field['label']),
                    default => $field['nullable'] && ($raw === '' || $raw === null) ? null : (string) ($raw ?? ''),
                };

                $payload[$name] = $value;

                if (! $field['encrypted'] && ($instance->{$name} ?? null) !== $value) {
                    $changedNonEncrypted[] = $name;
                }
            }

            $instance->fill($payload);
            $instance->save();

            $this->loadGroupValues($group, $meta);

            $detail = $changedNonEncrypted !== []
                ? ' (field: '.implode(', ', $changedNonEncrypted).')'
                : '';

            activity('SETTINGS')
                ->causedBy(auth()->user())
                ->log("Memperbarui Laravel Settings grup '{$group}'{$detail}");

            flash("Pengaturan grup '{$meta['title']}' berhasil disimpan.", 'success');
            $this->dispatch('settings-toast', message: "Pengaturan '{$meta['title']}' berhasil disimpan.", type: 'success');
        } catch (\Throwable $e) {
            flash('Gagal menyimpan pengaturan: '.$e->getMessage(), 'danger');
            $this->dispatch('settings-toast', message: 'Gagal menyimpan pengaturan.', type: 'error');
        }
    }

    public function render(): View
    {
        $groups = $this->discoverSettingsGroups();

        if ($this->activeGroup === '' && $groups !== []) {
            $this->activeGroup = array_key_first($groups);
        }

        return view('livewire.admin.laravel-settings-index', [
            'groups' => $groups,
        ])->title('Pengaturan Sistem (Laravel Settings)');
    }

    /**
     * @return array<string, array{
     *     class: class-string<Settings>,
     *     group: string,
     *     title: string,
     *     fields: array<int, array{name: string, label: string, type: string, nullable: bool, encrypted: bool}>
     * }>
     */
    private function discoverSettingsGroups(): array
    {
        $classes = config('settings.settings', []);
        $groups = [];

        foreach ($classes as $class) {
            if (! is_string($class) || ! class_exists($class) || ! is_subclass_of($class, Settings::class)) {
                continue;
            }

            $group = $class::group();
            $encrypted = $class::encrypted();
            $reflection = new ReflectionClass($class);
            $fields = [];

            foreach ($reflection->getProperties(ReflectionProperty::IS_PUBLIC) as $property) {
                if ($property->isStatic() || $property->getDeclaringClass()->getName() !== $class) {
                    continue;
                }

                $type = $property->getType();
                $typeName = $type instanceof ReflectionNamedType ? $type->getName() : 'string';
                $nullable = $type?->allowsNull() ?? true;

                $fields[] = [
                    'name' => $property->getName(),
                    'label' => Str::headline($property->getName()),
                    'type' => $typeName,
                    'nullable' => $nullable,
                    'encrypted' => in_array($property->getName(), $encrypted, true),
                ];
            }

            $groups[$group] = [
                'class' => $class,
                'group' => $group,
                'title' => Str::headline(class_basename($class)),
                'fields' => $fields,
            ];
        }

        return $groups;
    }

    /**
     * @param  array<string, array<string, mixed>>  $groups
     */
    private function loadAllGroups(array $groups): void
    {
        foreach ($groups as $group => $meta) {
            $this->loadGroupValues($group, $meta);
        }
    }

    /**
     * @param  array<string, mixed>  $meta
     */
    private function loadGroupValues(string $group, array $meta): void
    {
        /** @var class-string<Settings> $class */
        $class = $meta['class'];

        try {
            /** @var Settings $instance */
            $instance = app($class);
        } catch (\Throwable) {
            return;
        }

        $values = [];
        foreach ($meta['fields'] as $field) {
            $name = $field['name'];
            $val = $instance->{$name} ?? null;

            if ($field['type'] === 'array') {
                $values[$name] = is_array($val)
                    ? (string) json_encode($val, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                    : '[]';
            } else {
                $values[$name] = $val;
            }
        }

        $this->form[$group] = $values;
    }

    /**
     * @return array<mixed>
     */
    private function decodeArrayValue(mixed $raw, string $label): array
    {
        if (is_array($raw)) {
            return $raw;
        }

        $trimmed = trim((string) $raw);
        if ($trimmed === '') {
            return [];
        }

        $decoded = json_decode($trimmed, true);
        if (! is_array($decoded)) {
            throw new \InvalidArgumentException("Field '{$label}' harus berupa JSON array yang valid.");
        }

        return $decoded;
    }
}

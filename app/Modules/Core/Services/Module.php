<?php

namespace App\Modules\Core\Services;

use Illuminate\Support\Str;

/**
 * Immutable view of a module found on disk (bundled in app/Modules or
 * uploaded to the module storage path).
 */
class Module
{
    public const BUNDLED = 'bundled';

    public const UPLOADED = 'uploaded';

    /**
     * Supported settings field types in module.json ("settings"). Kept small
     * and standard; a module wanting a bespoke screen can register its own
     * admin route instead.
     *
     * @var list<string>
     */
    public const SETTING_TYPES = ['text', 'textarea', 'number', 'email', 'url', 'tel', 'checkbox', 'select'];

    /**
     * @param  array<string, mixed>  $manifest
     * @param  list<string>  $requires
     */
    public function __construct(
        public readonly string $slug,
        public readonly string $path,
        public readonly array $manifest,
        public readonly string $source,
        public readonly bool $valid,
        public readonly ?string $error = null,
        public readonly array $requires = [],
        public readonly ?string $installedAt = null,
        public readonly bool $updated = false,
    ) {}

    /**
     * Copy flagged as "just replaced by an upload" (the slug already existed).
     */
    public function withUpdated(bool $updated = true): self
    {
        return new self($this->slug, $this->path, $this->manifest, $this->source, $this->valid, $this->error, $this->requires, $this->installedAt, $updated);
    }

    /**
     * Normalize a folder name into a module slug (lowercase, "_" separator,
     * so it is a valid PSR-4 namespace segment).
     */
    public static function slugFrom(string $folder): string
    {
        return Str::lower(Str::slug(Str::lower($folder), '_'));
    }

    public function name(): string
    {
        $name = $this->manifest['name'] ?? null;

        return is_string($name) && $name !== '' ? $name : $this->slug;
    }

    public function description(): string
    {
        $description = $this->manifest['description'] ?? '';

        return is_string($description) ? $description : '';
    }

    public function version(): string
    {
        $version = $this->manifest['version'] ?? '';

        return is_string($version) ? $version : '';
    }

    public function author(): string
    {
        $author = $this->manifest['author'] ?? '';

        return is_string($author) ? $author : '';
    }

    public function isBundled(): bool
    {
        return $this->source === self::BUNDLED;
    }

    /**
     * Declared, normalized settings fields from module.json ("settings").
     *
     * @return list<array{key: string, label: string, type: string, required: bool, default: mixed, placeholder: ?string, help: ?string, options: list<array{value: string, label: string}>}>
     */
    public function settings(): array
    {
        $raw = $this->manifest['settings'] ?? [];

        if (! is_array($raw)) {
            return [];
        }

        $fields = [];

        foreach ($raw as $field) {
            if (! is_array($field)) {
                continue;
            }

            $key = $field['key'] ?? null;

            if (! is_string($key) || $key === '') {
                continue;
            }

            $type = is_string($field['type'] ?? null) && in_array($field['type'], self::SETTING_TYPES, true)
                ? $field['type']
                : 'text';

            $options = [];

            if ($type === 'select' && is_array($field['options'] ?? null)) {
                foreach ($field['options'] as $option) {
                    if (is_string($option)) {
                        $options[] = ['value' => $option, 'label' => $option];
                    } elseif (is_array($option) && array_key_exists('value', $option)) {
                        $options[] = [
                            'value' => (string) $option['value'],
                            'label' => (string) ($option['label'] ?? $option['value']),
                        ];
                    }
                }
            }

            $label = is_string($field['label'] ?? null) && trim($field['label']) !== ''
                ? $field['label']
                : $key;

            $fields[] = [
                'key' => $key,
                'label' => $label,
                'type' => $type,
                'required' => (bool) ($field['required'] ?? false),
                'default' => $field['default'] ?? null,
                'placeholder' => is_string($field['placeholder'] ?? null) ? $field['placeholder'] : null,
                'help' => is_string($field['help'] ?? null) ? $field['help'] : null,
                'options' => $options,
            ];
        }

        return $fields;
    }

    /**
     * Whether the module declares at least one configurable setting.
     */
    public function hasSettings(): bool
    {
        return $this->settings() !== [];
    }

    /**
     * Whether the module exposes a configuration screen at all: either a
     * CMS-generated one (schema "settings") or a custom module route/URL
     * ("settings_route" / "settings_url").
     */
    public function supportsSettings(): bool
    {
        return $this->settingsUrl() !== null;
    }

    /**
     * Where the configuration button should point. A module can provide a
     * custom screen ("settings_url" or named "settings_route"); otherwise, if
     * it declares a "settings" schema, the CMS-generated screen is used.
     */
    public function settingsUrl(): ?string
    {
        $url = $this->manifest['settings_url'] ?? null;

        if (is_string($url) && trim($url) !== '') {
            return trim($url);
        }

        $routeName = $this->manifest['settings_route'] ?? null;

        if (is_string($routeName) && trim($routeName) !== '') {
            try {
                return route(trim($routeName));
            } catch (\Throwable) {
                // fall through to the CMS-generated screen if a schema exists
            }
        }

        if ($this->hasSettings()) {
            try {
                return route('admin.modulos.configuracoes.edit', $this->slug);
            } catch (\Throwable) {
                return null;
            }
        }

        return null;
    }

    /**
     * Effective value of a module setting: stored value, else schema default,
     * else $default. Never throws (e.g. before the settings table exists).
     */
    public function setting(string $key, mixed $default = null): mixed
    {
        $fieldDefault = $default;

        foreach ($this->settings() as $field) {
            if ($field['key'] === $key) {
                $fieldDefault = $default ?? $field['default'];
                break;
            }
        }

        try {
            return app(Settings::class)->get($this->settingKey($key), $fieldDefault);
        } catch (\Throwable) {
            return $fieldDefault;
        }
    }

    /**
     * Namespaced settings key for this module.
     */
    public function settingKey(string $key): string
    {
        return 'module.'.$this->slug.'.'.$key;
    }
}

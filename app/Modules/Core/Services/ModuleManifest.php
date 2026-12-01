<?php

namespace App\Modules\Core\Services;

/**
 * Reads and validates module.json manifests (used by discovery and ZIP import).
 */
class ModuleManifest
{
    public const FILE = 'module.json';

    /**
     * Regular expression for a module slug: valid PHP-ish identifier segment,
     * lowercase, so `App\Modules\{slug}` works as a PSR-4 namespace.
     */
    public const SLUG_PATTERN = '/^[a-z][a-z0-9_]*$/';

    /**
     * Decode and validate the manifest of the module located at $path.
     *
     * @return array{0: ?array<string, mixed>, 1: ?string} [manifest, error]
     */
    public function load(string $path): array
    {
        $file = rtrim($path, '/\\').'/'.self::FILE;

        if (! is_file($file)) {
            return [null, 'Arquivo module.json não encontrado.'];
        }

        $raw = file_get_contents($file);

        if ($raw === false || trim($raw) === '') {
            return [null, 'Arquivo module.json vazio ou ilegível.'];
        }

        if (str_starts_with($raw, "\xEF\xBB\xBF")) {
            $raw = substr($raw, 3);
        }

        $manifest = json_decode($raw, true);

        if (! is_array($manifest)) {
            return [null, 'module.json não contém JSON válido ('.json_last_error_msg().').'];
        }

        return [$manifest, $this->validate($manifest)];
    }

    /**
     * Structural validation of a decoded module.json manifest.
     * Returns a pt-BR error message or null when valid.
     *
     * @param  array<string, mixed>  $manifest
     */
    public function validate(array $manifest): ?string
    {
        $name = $manifest['name'] ?? null;

        if (! is_string($name) || trim($name) === '') {
            return 'O campo "name" é obrigatório e deve ser uma string não vazia.';
        }

        $slug = $manifest['slug'] ?? null;

        if ($slug !== null && (preg_match(self::SLUG_PATTERN, (string) $slug) !== 1)) {
            return 'O campo "slug" deve usar letras minúsculas, números e "_" (sem hífen ou espaço).';
        }

        foreach (['description', 'version', 'author'] as $field) {
            if (isset($manifest[$field]) && ! is_string($manifest[$field])) {
                return "O campo \"{$field}\" deve ser uma string.";
            }
        }

        $requires = $manifest['requires'] ?? null;

        if ($requires !== null && ! is_array($requires)) {
            return 'O campo "requires" deve ser uma lista de módulos.';
        }

        if ($requires !== null) {
            foreach ($requires as $dependency) {
                if (! is_string($dependency) || preg_match(self::SLUG_PATTERN, $dependency) !== 1) {
                    return 'O campo "requires" deve conter apenas slugs válidos de módulos.';
                }
            }
        }

        foreach (['settings_route', 'settings_url'] as $field) {
            if (isset($manifest[$field]) && ! is_string($manifest[$field])) {
                return 'O campo "'.$field.'" deve ser uma string.';
            }
        }

        $settingsError = $this->validateSettings($manifest['settings'] ?? null);

        if ($settingsError !== null) {
            return $settingsError;
        }

        return null;
    }

    /**
     * Validate the optional "settings" schema (list of configurable fields).
     *
     * @return string|null pt-BR error message or null when valid
     */
    public function validateSettings(mixed $settings): ?string
    {
        if ($settings === null) {
            return null;
        }

        if (! is_array($settings)) {
            return 'O campo "settings" deve ser uma lista de campos de configuração.';
        }

        $seen = [];

        foreach ($settings as $field) {
            if (! is_array($field)) {
                return 'Cada item de "settings" deve ser um objeto com ao menos "key".';
            }

            $key = $field['key'] ?? null;

            if (! is_string($key) || preg_match(self::SLUG_PATTERN, $key) !== 1) {
                return 'Cada campo de "settings" precisa de "key" com letras minúsculas, números e "_".';
            }

            if (isset($seen[$key])) {
                return 'Campo de "settings" duplicado: '.$key.'.';
            }

            $seen[$key] = true;

            $type = $field['type'] ?? 'text';

            if (! is_string($type) || ! in_array($type, Module::SETTING_TYPES, true)) {
                return 'Tipo de campo de "settings" inválido: '.$key.'. Use um de '.implode(', ', Module::SETTING_TYPES).'.';
            }

            if (isset($field['label']) && ! is_string($field['label'])) {
                return 'O "label" do campo de "settings" '.$key.' deve ser uma string.';
            }

            if (isset($field['required']) && ! is_bool($field['required'])) {
                return 'O "required" do campo de "settings" '.$key.' deve ser booleano.';
            }

            if (isset($field['placeholder']) && ! is_string($field['placeholder'])) {
                return 'O "placeholder" do campo de "settings" '.$key.' deve ser uma string.';
            }

            if (isset($field['help']) && ! is_string($field['help'])) {
                return 'O "help" do campo de "settings" '.$key.' deve ser uma string.';
            }

            if ($type === 'select') {
                $options = $field['options'] ?? null;

                if (! is_array($options) || $options === []) {
                    return 'O campo "settings" '.$key.' do tipo "select" exige "options" não vazio.';
                }

                foreach ($options as $option) {
                    if (is_string($option)) {
                        continue;
                    }

                    if (! is_array($option) || ! array_key_exists('value', $option)) {
                        return 'Cada "option" de "settings" '.$key.' deve ser uma string ou ter "value".';
                    }
                }
            }
        }

        return null;
    }
}

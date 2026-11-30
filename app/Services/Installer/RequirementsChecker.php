<?php

namespace App\Services\Installer;

/**
 * Verifies the hosting environment satisfies the application requirements:
 * PHP version, PHP extensions and writable files/directories.
 */
class RequirementsChecker
{
    /**
     * Minimum PHP version required by the application.
     */
    public const MIN_PHP_VERSION = '8.3.0';

    /**
     * PHP extensions required by the framework and the application.
     *
     * @var list<string>
     */
    protected const REQUIRED_EXTENSIONS = [
        'bcmath',
        'ctype',
        'curl',
        'dom',
        'fileinfo',
        'filter',
        'gd',
        'hash',
        'json',
        'mbstring',
        'openssl',
        'pcre',
        'pdo',
        'session',
        'tokenizer',
        'xml',
        'zip',
    ];

    /**
     * Files/directories that must be writable for a correct installation.
     *
     * @return array<string, string>
     */
    protected function permissionPaths(): array
    {
        return [
            __('installer.requirements.storage_directory') => storage_path(),
            __('installer.requirements.framework_cache') => storage_path('framework/cache'),
            __('installer.requirements.framework_sessions') => storage_path('framework/sessions'),
            __('installer.requirements.framework_views') => storage_path('framework/views'),
            __('installer.requirements.application_logs') => storage_path('logs'),
            __('installer.requirements.bootstrap_cache') => base_path('bootstrap/cache'),
            __('installer.requirements.environment_file') => base_path('.env'),
        ];
    }

    /**
     * PHP version requirement row.
     *
     * @return array{label: string, current: string, ok: bool}
     */
    public function phpVersion(): array
    {
        return [
            'label' => 'PHP >= '.self::MIN_PHP_VERSION,
            'current' => PHP_VERSION,
            'ok' => version_compare(PHP_VERSION, self::MIN_PHP_VERSION, '>='),
        ];
    }

    /**
     * PHP extension requirement rows.
     *
     * @return list<array{label: string, ok: bool}>
     */
    public function extensions(): array
    {
        return array_map(
            fn (string $extension): array => [
                'label' => 'PHP Extension: '.mb_strtoupper($extension),
                'ok' => extension_loaded($extension),
            ],
            self::REQUIRED_EXTENSIONS,
        );
    }

    /**
     * File/directory permission rows.
     *
     * @return list<array{label: string, path: string, ok: bool}>
     */
    public function permissions(): array
    {
        $rows = [];

        foreach ($this->permissionPaths() as $label => $path) {
            $rows[] = [
                'label' => $label,
                'path' => $path,
                'ok' => $this->isWritable($path),
            ];
        }

        return $rows;
    }

    /**
     * Whether every PHP version and extension requirement passed.
     */
    public function phpRequirementsPassed(): bool
    {
        return $this->phpVersion()['ok']
            && collect($this->extensions())->every(fn (array $row): bool => $row['ok']);
    }

    /**
     * Whether every file permission requirement passed.
     */
    public function permissionsPassed(): bool
    {
        return collect($this->permissions())->every(fn (array $row): bool => $row['ok']);
    }

    /**
     * Whether the installer may proceed to the next step.
     */
    public function allPassed(): bool
    {
        return $this->phpRequirementsPassed() && $this->permissionsPassed();
    }

    /**
     * A path is writable when it exists and can be written, or when
     * its parent directory can be written (missing file case).
     */
    protected function isWritable(string $path): bool
    {
        if (is_dir($path)) {
            return is_writable($path);
        }

        if (is_file($path)) {
            return is_writable($path);
        }

        return is_writable(dirname($path));
    }
}

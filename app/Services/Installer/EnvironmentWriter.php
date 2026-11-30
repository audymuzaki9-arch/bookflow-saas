<?php

namespace App\Services\Installer;

use Illuminate\Support\Facades\Artisan;
use RuntimeException;

/**
 * Safely writes configuration values into the .env file,
 * preserving untouched entries and comments.
 */
class EnvironmentWriter
{
    /**
     * Persist the given key/value pairs to the .env file.
     *
     * @param  array<string, string|null>  $values
     *
     * @throws RuntimeException When the environment file is not writable.
     */
    public function write(array $values): void
    {
        $path = base_path('.env');

        if (! is_file($path) || ! is_writable($path)) {
            throw new RuntimeException(__('installer.environment.env_not_writable'));
        }

        $content = (string) file_get_contents($path);

        foreach ($values as $key => $value) {
            $content = $this->replace($content, $key, (string) $value);
        }

        if (file_put_contents($path, $content) === false) {
            throw new RuntimeException(__('installer.environment.env_not_writable'));
        }

        Artisan::call('optimize:clear');
    }

    /**
     * Replace a key in place, or append it when missing.
     */
    protected function replace(string $content, string $key, string $value): string
    {
        $formatted = $this->format($key, $value);

        $content = (string) preg_replace(
            '/^'.$key.'=.*$/m',
            $key.'='.$formatted,
            $content,
            1,
            $count,
        );

        if ($count === 0) {
            $content = rtrim($content).PHP_EOL.$key.'='.$formatted.PHP_EOL;
        }

        return $content;
    }

    /**
     * Format a value for the .env file, quoting when required.
     */
    protected function format(string $key, string $value): string
    {
        if ($value === '') {
            return '';
        }

        if (str_contains($value, ' ') || str_contains($value, '"') || str_contains($value, '#')) {
            $escaped = str_replace(['\\', '"'], ['\\\\', '\"'], $value);

            return '"'.$escaped.'"';
        }

        return $value;
    }
}

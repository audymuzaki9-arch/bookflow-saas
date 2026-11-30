<?php

namespace App\Services\Settings;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;

/**
 * Platform-level (tenant_id = null) key/value settings with caching
 * and transparent encryption for sensitive keys.
 */
class SettingsRepository
{
    /**
     * Cache key prefix for platform settings.
     */
    protected const CACHE_KEY = 'platform-settings';

    /**
     * Keys that must be encrypted at rest.
     *
     * @var list<string>
     */
    protected const SENSITIVE_KEYS = [
        'stripe_secret_key',
        'paypal_secret',
        'smtp_password',
    ];

    /**
     * Retrieve a platform setting value with a default fallback.
     */
    public function get(string $key, ?string $default = null): ?string
    {
        $settings = $this->all();

        return $settings[$key] ?? $default;
    }

    /**
     * Persist a platform setting value.
     */
    public function set(string $key, ?string $value): void
    {
        Setting::updateOrCreate(
            ['tenant_id' => null, 'key' => $key],
            ['value' => $this->shouldEncrypt($key) && $value !== null ? Crypt::encryptString($value) : $value],
        );

        $this->flushCache();
    }

    /**
     * Persist several platform settings at once.
     *
     * @param  array<string, string|null>  $values
     */
    public function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            $this->set($key, $value);
        }
    }

    /**
     * All platform settings as a plain key/value map.
     *
     * @return array<string, string>
     */
    public function all(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(30), function (): array {
            return Setting::query()
                ->whereNull('tenant_id')
                ->pluck('value', 'key')
                ->map(function (string $value, string $key) {
                    return $this->shouldEncrypt($key) && $value !== ''
                        ? Crypt::decryptString($value)
                        : $value;
                })
                ->all();
        });
    }

    /**
     * Drop the settings cache.
     */
    public function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Whether the given key holds a sensitive value.
     */
    protected function shouldEncrypt(string $key): bool
    {
        return in_array($key, self::SENSITIVE_KEYS, true);
    }
}

<?php

namespace App\Models;

use Database\Factories\SettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'tenant_id',
    'key',
    'value',
])]
class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory;

    /**
     * Sensitive keys stored with encryption.
     *
     * @var list<string>
     */
    protected const ENCRYPTED_KEYS = [
        'stripe_secret_key',
        'paypal_secret',
        'smtp_password',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            //
        ];
    }

    /**
     * The tenant this setting belongs to (null = platform-level).
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Decrypt sensitive values when read.
     */
    protected function value(): Attribute
    {
        return Attribute::get(function (?string $value, array $attributes) {
            if ($value === null) {
                return null;
            }

            return in_array($attributes['key'] ?? '', self::ENCRYPTED_KEYS, true)
                ? decrypt($value)
                : $value;
        });
    }
}

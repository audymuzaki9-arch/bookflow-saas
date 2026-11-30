<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Database\Factories\SubscriptionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'tenant_id',
    'plan_id',
    'gateway',
    'gateway_sub_id',
    'status',
    'starts_at',
    'ends_at',
    'proof_path',
    'verified_at',
])]
class Subscription extends Model
{
    /** @use HasFactory<SubscriptionFactory> */
    use BelongsToTenant, HasFactory;

    /**
     * The tenant is paying for the subscription.
     */
    public const STATUS_ACTIVE = 'active';

    /**
     * The tenant is in a trial period.
     */
    public const STATUS_TRIAL = 'trial';

    /**
     * The subscription has ended.
     */
    public const STATUS_EXPIRED = 'expired';

    /**
     * Manual transfer proof submitted, awaiting verification.
     */
    public const STATUS_PENDING = 'pending';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    /**
     * The tenant this subscription belongs to.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * The plan purchased through this subscription.
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * Whether the subscription is currently usable.
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE
            && ($this->ends_at === null || $this->ends_at->isFuture());
    }
}

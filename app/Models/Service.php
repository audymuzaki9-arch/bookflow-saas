<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'tenant_id',
    'category_id',
    'name',
    'description',
    'duration_mins',
    'buffer_before_mins',
    'buffer_after_mins',
    'price',
    'deposit_amount',
    'image',
    'is_active',
])]
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use BelongsToTenant, HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * The tenant this service belongs to.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * The category grouping this service.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    /**
     * Staff members able to deliver this service.
     */
    public function staff(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'service_staff', 'service_id', 'user_id');
    }

    /**
     * Appointments booked for this service.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Total block time (buffer before + duration + buffer after) in minutes.
     */
    public function totalBlockMinutes(): int
    {
        return (int) $this->buffer_before_mins + (int) $this->duration_mins + (int) $this->buffer_after_mins;
    }
}

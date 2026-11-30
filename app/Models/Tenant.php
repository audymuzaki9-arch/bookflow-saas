<?php

namespace App\Models;

use Database\Factories\TenantFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'owner_id',
    'name',
    'slug',
    'logo',
    'primary_color',
    'timezone',
    'currency',
    'settings',
])]
class Tenant extends Model
{
    /** @use HasFactory<TenantFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'settings' => 'array',
        ];
    }

    /**
     * The user who owns this business workspace.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * The users (staff and admins) attached to this tenant.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Subscription history of this tenant.
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * The currently active subscription, if any.
     */
    public function activeSubscription(): HasOne
    {
        // ofMany with a closure keeps the status filters inside the
        // aggregate query: latestOfMany alone would pick the newest
        // subscription of ANY status (e.g. a pending request) and
        // then filter it out, missing the still-active plan.
        return $this->hasOne(Subscription::class)
            ->ofMany(
                ['id' => 'max'],
                fn ($query) => $query
                    ->where('status', Subscription::STATUS_ACTIVE)
                    ->where(fn ($inner) => $inner->whereNull('ends_at')->orWhere('ends_at', '>=', now())),
            );
    }

    /**
     * Service categories offered by this business.
     */
    public function serviceCategories(): HasMany
    {
        return $this->hasMany(ServiceCategory::class);
    }

    /**
     * Services offered by this business.
     */
    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    /**
     * Weekly working hours of the business and its staff.
     */
    public function workingHours(): HasMany
    {
        return $this->hasMany(WorkingHour::class);
    }

    /**
     * Holidays and staff time-off of this business.
     */
    public function holidays(): HasMany
    {
        return $this->hasMany(Holiday::class);
    }

    /**
     * Customers served by this business.
     */
    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    /**
     * Appointments booked with this business.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * The tenant's public booking page URL attribute.
     */
    protected function bookingUrl(): Attribute
    {
        return Attribute::get(
            fn (): string => url('/book/'.$this->slug),
        );
    }

    /**
     * Bind {tenant} route parameters by the public slug.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

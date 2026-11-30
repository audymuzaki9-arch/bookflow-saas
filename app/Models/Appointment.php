<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Database\Factories\AppointmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'tenant_id',
    'booking_code',
    'service_id',
    'staff_id',
    'customer_id',
    'start_at',
    'end_at',
    'status',
    'total_price',
    'paid_amount',
    'payment_status',
    'cancel_token',
    'notes',
])]
class Appointment extends Model
{
    /** @use HasFactory<AppointmentFactory> */
    use BelongsToTenant, HasFactory;

    /**
     * Awaiting confirmation from the business.
     */
    public const STATUS_PENDING = 'pending';

    /**
     * Confirmed by the business.
     */
    public const STATUS_CONFIRMED = 'confirmed';

    /**
     * The service was delivered.
     */
    public const STATUS_COMPLETED = 'completed';

    /**
     * Cancelled by the customer or the business.
     */
    public const STATUS_CANCELLED = 'cancelled';

    /**
     * The customer did not show up.
     */
    public const STATUS_NO_SHOW = 'no_show';

    /**
     * Nothing has been paid yet.
     */
    public const PAYMENT_UNPAID = 'unpaid';

    /**
     * A deposit has been received.
     */
    public const PAYMENT_DEPOSIT_PAID = 'deposit_paid';

    /**
     * The full amount has been received.
     */
    public const PAYMENT_PAID = 'paid';

    /**
     * The payment has been refunded.
     */
    public const PAYMENT_REFUNDED = 'refunded';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'total_price' => 'decimal:2',
            'paid_amount' => 'decimal:2',
        ];
    }

    /**
     * The tenant this appointment belongs to.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * The booked service.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * The staff member delivering the service.
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    /**
     * The customer who booked the appointment.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * The list of statuses that still hold the staff time slot.
     */
    public static function slotHoldingStatuses(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_CONFIRMED,
            self::STATUS_COMPLETED,
            self::STATUS_NO_SHOW,
        ];
    }

    /**
     * Whether the appointment still blocks the staff slot.
     */
    public function holdsSlot(): bool
    {
        return in_array($this->status, self::slotHoldingStatuses(), true);
    }

    /**
     * The public management link (magic link) for the customer.
     */
    protected function manageUrl(): Attribute
    {
        return Attribute::get(
            fn (): string => url('/manage/'.$this->booking_code.'?token='.$this->cancel_token),
        );
    }
}

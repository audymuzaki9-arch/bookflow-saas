<?php

namespace App\Services\Booking;

use RuntimeException;

/**
 * Thrown when a slot was taken between the listing and the reservation.
 */
class SlotUnavailableException extends RuntimeException {}

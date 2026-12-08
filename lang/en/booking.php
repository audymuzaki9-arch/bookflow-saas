<?php

/*
|--------------------------------------------------------------------------
| Public Booking Page Language Lines
|--------------------------------------------------------------------------
| Copy for the white-label page customers use to book a business.
*/

return [
    'brand' => [
        'tagline' => 'Book an appointment in a few clicks',
        'powered' => 'Online booking',
    ],

    'services' => [
        'title' => 'Book an Appointment',
        'subtitle' => 'Choose a service to see the available times.',
        'duration' => 'Duration',
        'duration_value' => ':mins min',
        'price' => 'Price',
        'from' => 'from',
        'book' => 'Book now',
        'staff' => 'Staff',
        'with_staff' => 'with :name',
        'any_staff' => 'Any available staff',
        'empty' => 'No bookable services at the moment. Please check back soon.',
    ],

    'slots' => [
        'back' => 'All services',
        'step_services' => 'Service',
        'step_time' => 'Time',
        'step_details' => 'Your Details',
        'choose_day' => 'Choose a day',
        'choose_staff' => 'Choose a staff member',
        'any_staff' => 'Any available staff',
        'choose_time' => 'Available times on :date',
        'continue' => 'Continue',
        'no_slots' => 'No free times on this day. Please pick another day.',
        'selected_slot' => 'Selected Time',
        'duration_note' => 'Duration :mins min',
        'price_note' => 'Price :price',
    ],

    'details' => [
        'heading' => 'Your Details',
        'name' => 'Full Name',
        'email' => 'Email Address',
        'phone' => 'Phone Number',
        'notes' => 'Notes (optional)',
        'submit' => 'Confirm Booking',
        'consent' => 'You will receive a confirmation with your booking reference.',
    ],

    'confirmation' => [
        'title' => 'Booking Received!',
        'subtitle' => 'Your appointment request has been sent to :business.',
        'reference' => 'Booking Reference',
        'status_pending' => 'The business will confirm your appointment shortly.',
        'service' => 'Service',
        'staff' => 'Staff',
        'when' => 'When',
        'customer' => 'Booked for',
        'price' => 'Price',
        'notes' => 'Notes',
        'add_to_calendar' => 'Add to Calendar',
        'back' => 'Back to Booking Page',
    ],

    'errors' => [
        'slot_taken' => 'Sorry, that time was just taken. Please pick another slot.',
        'quota_reached' => 'Online booking is temporarily unavailable. Please try again later.',
    ],
];

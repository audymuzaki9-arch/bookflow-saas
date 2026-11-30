<x-mail::message>
{{ __('emails.reminder.greeting', ['name' => $appointment->customer->name]) }}

{{ __('emails.reminder.intro', ['business' => $appointment->tenant->name]) }}

<x-mail::panel>
    **{{ __('emails.reminder.service') }}:** {{ $appointment->service?->name }}

    **{{ __('emails.reminder.when') }}:** {{ $appointment->start_at->setTimezone($appointment->tenant->timezone ?? 'UTC')->locale(app()->getLocale())->isoFormat('dddd, MMM D · HH:mm') }}

    **{{ __('emails.reminder.staff') }}:** {{ $appointment->staff?->name }}

    **{{ __('emails.reminder.reference') }}:** `{{ $appointment->booking_code }}`
</x-mail::panel>

{{ __('emails.reminder.footer', ['business' => $appointment->tenant->name]) }}

{{ $appointment->tenant->booking_url }}

<x-mail::footer>
    {{ config('app.name') }}
</x-mail::footer>
</x-mail::message>

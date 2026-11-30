<?php

namespace App\Http\Requests\Tenant;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Sign-in request for business owners and staff.
 */
class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Attempt the authentication with throttling.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('tenant.auth.invalid_credentials'),
            ]);
        }

        $this->ensureIsActiveUser();

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Reject deactivated accounts right after a successful attempt.
     *
     * @throws ValidationException
     */
    protected function ensureIsActiveUser(): void
    {
        $user = Auth::user();

        if ($user !== null && $user->status !== 'active') {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => __('tenant.auth.inactive'),
            ]);
        }
    }

    /**
     * Reject the attempt when too many failures were recorded.
     *
     * @throws ValidationException
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            $seconds = RateLimiter::availableIn($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('tenant.auth.throttled', ['seconds' => $seconds]),
            ]);
        }
    }

    /**
     * Unique throttle key combining the email and the client IP.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower((string) $this->string('email')).'|'.$this->ip());
    }
}

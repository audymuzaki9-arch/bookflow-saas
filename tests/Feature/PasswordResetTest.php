<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

/**
 * The password reset flow for both panels: the request form, the
 * emailed token (addressed to the right panel) and the update.
 */
class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;

    protected User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::create(['name' => 'Reset Spa', 'slug' => 'reset-spa']);

        $this->owner = User::create([
            'name' => 'Reset Owner',
            'email' => 'owner@reset.test',
            'password' => 'old-password-123',
            'role' => User::ROLE_TENANT,
            'status' => 'active',
            'tenant_id' => $this->tenant->id,
        ]);
    }

    public function test_the_forgot_password_page_is_reachable(): void
    {
        $this->get(route('tenant.password.request'))
            ->assertOk()
            ->assertSee(__('tenant.auth.forgot_heading'));
    }

    public function test_the_reset_email_links_to_the_workspace_panel(): void
    {
        Notification::fake();

        $this->post(route('tenant.password.email'), ['email' => $this->owner->email])
            ->assertRedirect()
            ->assertSessionHas('status', __(Password::RESET_LINK_SENT));

        Notification::assertSentTo($this->owner, ResetPassword::class, function (ResetPassword $notification): bool {
            // Renders the mail and runs the tenant addressing closure.
            $url = $notification->toMail($this->owner)->actionUrl ?? '';

            return str_starts_with($url, url('/reset-password/'));
        });
    }

    public function test_a_valid_token_updates_the_password(): void
    {
        Mail::fake();

        $this->post(route('tenant.password.email'), ['email' => $this->owner->email]);

        $token = Password::broker()->createToken($this->owner);

        $this->followingRedirects()
            ->post(route('tenant.password.update'), [
                'token' => $token,
                'email' => $this->owner->email,
                'password' => 'new-password-456',
                'password_confirmation' => 'new-password-456',
            ])
            ->assertOk();

        $this->assertTrue(Hash::check('new-password-456', $this->owner->fresh()->password));

        // The old password no longer signs the user in.
        $this->post(route('tenant.login.store'), [
            'email' => $this->owner->email,
            'password' => 'old-password-123',
        ])
            ->assertSessionHasErrors('email');

        $this->post(route('tenant.login.store'), [
            'email' => $this->owner->email,
            'password' => 'new-password-456',
        ])
            ->assertRedirect(route('tenant.dashboard'));
    }

    public function test_an_expired_or_wrong_token_is_rejected(): void
    {
        $this->post(route('tenant.password.update'), [
            'token' => 'wrong-token',
            'email' => $this->owner->email,
            'password' => 'new-password-456',
            'password_confirmation' => 'new-password-456',
        ])
            ->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('old-password-123', $this->owner->fresh()->password));
    }

    public function test_unknown_emails_get_the_standard_response(): void
    {
        $this->post(route('tenant.password.email'), ['email' => 'nobody@reset.test'])
            ->assertSessionHasErrors('email', __(Password::INVALID_USER));
    }

    public function test_admins_request_and_complete_a_reset_on_the_admin_panel(): void
    {
        Mail::fake();

        $admin = User::create([
            'name' => 'Reset Admin',
            'email' => 'admin@reset.test',
            'password' => 'old-password-123',
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => 'active',
        ]);

        $this->post(route('admin.password.email'), ['email' => $admin->email])
            ->assertRedirect()
            ->assertSessionHas('status', __(Password::RESET_LINK_SENT));

        $token = Password::broker()->createToken($admin);

        $this->get(route('admin.password.reset', $token))
            ->assertOk()
            ->assertSee(__('admin.auth.reset_heading'));

        $this->followingRedirects()
            ->post(route('admin.password.update'), [
                'token' => $token,
                'email' => $admin->email,
                'password' => 'new-password-456',
                'password_confirmation' => 'new-password-456',
            ])
            ->assertOk();

        $this->assertTrue(Hash::check('new-password-456', $admin->fresh()->password));
    }
}

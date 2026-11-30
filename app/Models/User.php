<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Concerns\BelongsToTenant;
use App\Tenancy\TenantManager;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'tenant_id', 'role', 'avatar', 'status'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use BelongsToTenant, HasFactory, Notifiable;

    /**
     * Platform-level administrator who manages the SaaS itself.
     */
    public const ROLE_SUPER_ADMIN = 'super_admin';

    /**
     * Business owner workspace account.
     */
    public const ROLE_TENANT = 'tenant';

    /**
     * Staff member working for a tenant.
     */
    public const ROLE_STAFF = 'staff';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * The tenant owned by this user (for tenant owner accounts).
     */
    public function ownedTenant(): HasOne
    {
        return $this->hasOne(Tenant::class, 'owner_id');
    }

    /**
     * Whether the user manages the whole SaaS platform.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    /**
     * Whether the user owns and manages a business workspace.
     */
    public function isWorkspaceOwner(): bool
    {
        return $this->role === self::ROLE_TENANT;
    }

    /**
     * The tenant bound to the current execution cycle, if any.
     */
    public function currentTenant(): ?Tenant
    {
        return app(TenantManager::class)->tenant();
    }
}

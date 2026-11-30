<?php

namespace App\Policies;

use App\Models\Service;
use App\Models\User;

/**
 * Guards service records against cross-tenant access (IDOR).
 */
class ServicePolicy
{
    /**
     * Only workspace owners manage services; other roles are rejected.
     */
    public function before(User $user): ?bool
    {
        return $user->isWorkspaceOwner() ? null : false;
    }

    /**
     * Determine whether the user can view the service.
     */
    public function view(User $user, Service $service): bool
    {
        return $user->tenant_id === $service->tenant_id;
    }

    /**
     * Determine whether the user can update the service.
     */
    public function update(User $user, Service $service): bool
    {
        return $user->tenant_id === $service->tenant_id;
    }

    /**
     * Determine whether the user can delete the service.
     */
    public function delete(User $user, Service $service): bool
    {
        return $user->tenant_id === $service->tenant_id;
    }
}

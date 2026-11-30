<?php

namespace App\Policies;

use App\Models\ServiceCategory;
use App\Models\User;

/**
 * Guards service categories against cross-tenant access (IDOR).
 */
class ServiceCategoryPolicy
{
    /**
     * Only workspace owners manage categories; other roles are rejected.
     */
    public function before(User $user): ?bool
    {
        return $user->isWorkspaceOwner() ? null : false;
    }

    /**
     * Determine whether the user can update the category.
     */
    public function update(User $user, ServiceCategory $category): bool
    {
        return $user->tenant_id === $category->tenant_id;
    }

    /**
     * Determine whether the user can delete the category.
     */
    public function delete(User $user, ServiceCategory $category): bool
    {
        return $user->tenant_id === $category->tenant_id;
    }
}

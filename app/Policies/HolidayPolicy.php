<?php

namespace App\Policies;

use App\Models\Holiday;
use App\Models\User;

/**
 * Guards holiday records against cross-tenant access (IDOR).
 */
class HolidayPolicy
{
    /**
     * Only workspace owners manage holidays; other roles are rejected.
     */
    public function before(User $user): ?bool
    {
        return $user->isWorkspaceOwner() ? null : false;
    }

    /**
     * Determine whether the user can update the holiday.
     */
    public function update(User $user, Holiday $holiday): bool
    {
        return $user->tenant_id === $holiday->tenant_id;
    }

    /**
     * Determine whether the user can delete the holiday.
     */
    public function delete(User $user, Holiday $holiday): bool
    {
        return $user->tenant_id === $holiday->tenant_id;
    }
}

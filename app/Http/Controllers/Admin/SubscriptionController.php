<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

/**
 * Tenant subscription review, including manual bank transfer verification.
 */
class SubscriptionController extends Controller
{
    /**
     * List every subscription, newest first.
     */
    public function index(): View
    {
        return view('admin.subscriptions.index', [
            'subscriptions' => Subscription::query()
                ->with(['tenant', 'plan'])
                ->latest()
                ->paginate(20),
        ]);
    }

    /**
     * Approve a manual bank transfer subscription.
     */
    public function verify(Subscription $subscription): RedirectResponse
    {
        DB::transaction(function () use ($subscription): void {
            // A newly approved plan replaces the tenant's current one.
            $subscription->tenant->subscriptions()
                ->where('status', Subscription::STATUS_ACTIVE)
                ->whereKeyNot($subscription->id)
                ->update([
                    'status' => Subscription::STATUS_EXPIRED,
                    'ends_at' => now(),
                ]);

            $subscription->update([
                'status' => Subscription::STATUS_ACTIVE,
                'starts_at' => $subscription->starts_at ?? now(),
                'ends_at' => $subscription->ends_at ?? now()->addMonth(),
                'verified_at' => now(),
            ]);
        });

        return back()->with('success', __('admin.subscriptions.verified'));
    }

    /**
     * Reject a manual bank transfer subscription.
     */
    public function reject(Subscription $subscription): RedirectResponse
    {
        $subscription->update([
            'status' => Subscription::STATUS_EXPIRED,
            'verified_at' => now(),
        ]);

        return back()->with('success', __('admin.subscriptions.rejected'));
    }
}

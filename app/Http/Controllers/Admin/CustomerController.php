<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\User;
use App\Notifications\Account\AccountSuspendedNotification;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function __construct(private readonly AuditLogger $audit) {}

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = in_array($request->query('status'), ['active', 'suspended'], true) ? $request->query('status') : null;
        $verified = $request->query('verified');

        $users = User::query()
            ->when($q !== '', function ($w) use ($q) {
                $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $q).'%';
                $w->where(fn ($x) => $x->where('name', 'like', $like)->orWhere('email', 'like', $like));
            })
            ->when($status, fn ($w) => $w->where('status', $status))
            ->when($verified === 'yes', fn ($w) => $w->whereNotNull('email_verified_at'))
            ->when($verified === 'no', fn ($w) => $w->whereNull('email_verified_at'))
            ->latest('created_at')->paginate(25)->withQueryString();

        return view('admin.customers.index', ['users' => $users, 'q' => $q, 'status' => $status, 'verified' => $verified]);
    }

    public function show(User $user): View
    {
        return view('admin.customers.show', [
            'user' => $user,
            'tickets' => SupportTicket::query()->where('user_id', $user->getKey())->latest('last_message_at')->limit(10)->get(),
            'files' => $user->mediaFiles()->count(),
            'canSuspend' => auth('admin')->user()->can('customers.suspend'),
            'canManage' => auth('admin')->user()->can('customers.manage'),
            'buckets' => app(\App\Services\CreditService::class)->buckets($user),
            'ledger' => app(\App\Services\CreditService::class)->ledger($user, 15),
            'sub' => app(\App\Services\PlanResolver::class)->subscriptionFor($user), 'plan' => app(\App\Services\PlanResolver::class)->planFor($user),
            'payments' => \App\Models\Payment::query()->where('user_id', $user->getKey())->latest()->limit(10)->get(),
        ]);
    }

    public function suspend(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'min:5', 'max:500']]);
        $user->forceFill(['status' => 'suspended', 'suspended_at' => now(), 'suspended_reason' => $data['reason'], 'session_version' => $user->session_version + 1])->save();
        $this->audit->log('customer.suspended', $user, [], ['reason' => $data['reason']]);
        $user->notify(new AccountSuspendedNotification($data['reason'], true));

        return back()->with('status', 'Customer suspended and emailed. They were signed out everywhere.');
    }

    public function unsuspend(User $user): RedirectResponse
    {
        $user->forceFill(['status' => 'active', 'suspended_at' => null, 'suspended_reason' => null])->save();
        $this->audit->log('customer.unsuspended', $user);
        $user->notify(new AccountSuspendedNotification('Your account has been restored.', false));

        return back()->with('status', 'Customer reinstated.');
    }

    public function signOut(User $user): RedirectResponse
    {
        $user->forceFill(['session_version' => $user->session_version + 1])->save();
        $this->audit->log('customer.signed_out', $user);

        return back()->with('status', 'Customer signed out of every device.');
    }
}

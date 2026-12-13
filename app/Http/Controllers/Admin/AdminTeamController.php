<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AdminInvitation;
use App\Models\Role;
use App\Services\AdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminTeamController extends Controller
{
    public function __construct(private readonly AdminService $admins) {}

    public function index(): View
    {
        return view('admin.admins.index', [
            'admins' => Admin::query()->with('roles:id,name')->orderBy('name')->get(),
            'invitations' => AdminInvitation::query()->with('inviter:id,name')->whereNull('accepted_at')->latest()->limit(50)->get(),
            'roles' => Role::query()->where('guard_name', 'admin')->orderBy('name')->pluck('name'),
            'me' => auth('admin')->id(),
        ]);
    }

    public function invite(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:120'], 'email' => ['required', 'email', 'max:190'], 'role' => ['required', 'string']]);
        $this->assertCanGrant($request, $data['role']);
        $this->admins->invite($request->user('admin'), $data['name'], $data['email'], $data['role']);

        return back()->with('status', 'Invitation sent to '.$data['email'].'. The link works for '.config('pagezo.admin.invite_ttl_hours').' hours and once only.');
    }

    public function resend(AdminInvitation $invitation): RedirectResponse
    {
        $this->admins->resend($invitation);

        return back()->with('status', 'A fresh invitation link was sent.');
    }

    public function revoke(AdminInvitation $invitation): RedirectResponse
    {
        $this->admins->revoke($invitation);

        return back()->with('status', 'Invitation revoked.');
    }

    public function role(Request $request, Admin $admin): RedirectResponse
    {
        $data = $request->validate(['role' => ['required', 'string']]);
        $this->assertCanGrant($request, $data['role']);
        $this->assertNotSelf($request, $admin, 'You cannot change your own role.');
        $this->admins->changeRole($admin, $data['role']);

        return back()->with('status', $admin->name.' is now '.$data['role'].'. They were signed out so the change applies.');
    }

    public function suspend(Request $request, Admin $admin): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'min:5', 'max:500']]);
        $this->assertNotSelf($request, $admin, 'You cannot suspend yourself.');
        $this->admins->suspend($admin, $data['reason']);

        return back()->with('status', $admin->name.' was suspended and signed out.');
    }

    public function unsuspend(Admin $admin): RedirectResponse
    {
        $this->admins->unsuspend($admin);

        return back()->with('status', $admin->name.' can sign in again.');
    }

    public function resetTwoFactor(Request $request, Admin $admin): RedirectResponse
    {
        $this->assertNotSelf($request, $admin, 'Use My account to manage your own recovery codes.');
        $this->admins->resetTwoFactor($admin);

        return back()->with('status', 'Two-factor was reset. '.$admin->name.' must set it up again at next sign-in.');
    }

    public function destroy(Request $request, Admin $admin): RedirectResponse
    {
        $this->assertNotSelf($request, $admin, 'You cannot remove yourself.');
        $this->admins->remove($admin);

        return back()->with('status', 'Admin removed.');
    }

    /** Only a Super Admin may hand out the Super Admin role. */
    private function assertCanGrant(Request $request, string $role): void
    {
        if (! Role::query()->where('name', $role)->where('guard_name', 'admin')->exists()) {
            throw ValidationException::withMessages(['role' => 'Unknown role.']);
        }
        if ($role === 'Super Admin' && ! $request->user('admin')->isSuperAdmin()) {
            throw ValidationException::withMessages(['role' => 'Only a Super Admin can grant the Super Admin role.']);
        }
    }

    private function assertNotSelf(Request $request, Admin $admin, string $message): void
    {
        if ($admin->getKey() === $request->user('admin')->getKey()) {
            throw ValidationException::withMessages(['admin' => $message]);
        }
    }
}

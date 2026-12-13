<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Admin;
use App\Models\AdminInvitation;
use App\Models\Role;
use App\Notifications\Admin\AdminInviteNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminService
{
    public function __construct(private readonly AuditLogger $audit) {}

    /** @return array{0: AdminInvitation, 1: string} the invitation and the plain token (only ever shown in the email). */
    public function invite(Admin $by, string $name, string $email, string $roleName): array
    {
        $email = strtolower(trim($email));

        if (Admin::withTrashed()->where('email', $email)->exists()) {
            throw ValidationException::withMessages(['email' => 'An admin with this email already exists.']);
        }
        if (! Role::query()->where('name', $roleName)->where('guard_name', 'admin')->exists()) {
            throw ValidationException::withMessages(['role' => 'Unknown role.']);
        }

        AdminInvitation::query()->where('email', $email)->whereNull('accepted_at')->whereNull('revoked_at')->update(['revoked_at' => now()]);

        $token = Str::random(64);
        $invitation = AdminInvitation::query()->create([
            'email' => $email,
            'name' => $name,
            'role_name' => $roleName,
            'token_hash' => hash('sha256', $token),
            'invited_by' => $by->getKey(),
            'expires_at' => now()->addHours((int) config('pagezo.admin.invite_ttl_hours')),
        ]);

        $this->send($invitation, $token);
        $this->audit->log('admin.invited', $invitation, [], ['email' => $email, 'role' => $roleName]);

        return [$invitation, $token];
    }

    public function resend(AdminInvitation $invitation): void
    {
        if ($invitation->accepted_at) {
            throw ValidationException::withMessages(['invitation' => 'This invitation has already been accepted.']);
        }

        $token = Str::random(64);
        $invitation->update(['token_hash' => hash('sha256', $token), 'expires_at' => now()->addHours((int) config('pagezo.admin.invite_ttl_hours')), 'revoked_at' => null]);
        $this->send($invitation, $token);
        $this->audit->log('admin.invite_resent', $invitation);
    }

    public function revoke(AdminInvitation $invitation): void
    {
        $invitation->update(['revoked_at' => now()]);
        $this->audit->log('admin.invite_revoked', $invitation);
    }

    private function send(AdminInvitation $invitation, string $token): void
    {
        Notification::route('mail', [$invitation->email => $invitation->name])
            ->notify(new AdminInviteNotification($invitation, $token));
    }

    public function findInvitation(string $token): ?AdminInvitation
    {
        return AdminInvitation::query()->where('token_hash', hash('sha256', $token))->first();
    }

    /** Accept an invitation: the invitee chooses a password and gets the invited role. They set up 2FA at first sign-in. */
    public function accept(AdminInvitation $invitation, string $password): Admin
    {
        return DB::transaction(function () use ($invitation, $password) {
            $invitation = AdminInvitation::query()->lockForUpdate()->findOrFail($invitation->getKey());
            if (! $invitation->isPending()) {
                throw ValidationException::withMessages(['token' => 'This invitation is no longer valid.']);
            }

            $admin = Admin::query()->create([
                'name' => $invitation->name,
                'email' => $invitation->email,
                'password' => $password,
                'invited_by' => $invitation->invited_by,
            ]);
            $admin->assignRole($invitation->role_name);
            $invitation->update(['accepted_at' => now()]);
            $this->audit->log('admin.invite_accepted', $admin, [], ['role' => $invitation->role_name]);

            return $admin;
        });
    }

    public function activeSuperAdminCount(?string $excluding = null): int
    {
        return Admin::query()->role('Super Admin', 'admin')->where('status', 'active')
            ->when($excluding, fn ($q) => $q->where('admins.id', '!=', $excluding))->count();
    }

    /** The last active Super Admin can never be removed, suspended or demoted. */
    private function guardLastSuperAdmin(Admin $admin): void
    {
        if ($admin->isSuperAdmin() && $admin->status === 'active' && $this->activeSuperAdminCount($admin->getKey()) === 0) {
            throw ValidationException::withMessages(['admin' => 'This is the last active Super Admin. Invite another Super Admin first.']);
        }
    }

    public function changeRole(Admin $admin, string $roleName): void
    {
        $current = $admin->getRoleNames()->first();
        if ($current === 'Super Admin' && $roleName !== 'Super Admin') {
            $this->guardLastSuperAdmin($admin);
        }
        $admin->syncRoles([$roleName]);
        $admin->forceFill(['session_version' => $admin->session_version + 1])->save();
        $this->audit->log('admin.role_changed', $admin, ['role' => $current], ['role' => $roleName]);
    }

    public function suspend(Admin $admin, string $reason): void
    {
        $this->guardLastSuperAdmin($admin);
        $admin->forceFill(['status' => 'suspended', 'suspended_at' => now(), 'suspended_reason' => $reason, 'session_version' => $admin->session_version + 1])->save();
        $this->audit->log('admin.suspended', $admin, [], ['reason' => $reason]);
    }

    public function unsuspend(Admin $admin): void
    {
        $admin->forceFill(['status' => 'active', 'suspended_at' => null, 'suspended_reason' => null])->save();
        $this->audit->log('admin.unsuspended', $admin);
    }

    public function forceLogout(Admin $admin): void
    {
        $admin->forceFill(['session_version' => $admin->session_version + 1, 'remember_token' => Str::random(60)])->save();
        $this->audit->log('admin.force_logout', $admin);
    }

    public function resetTwoFactor(Admin $admin): void
    {
        $admin->forceFill(['two_factor_secret' => null, 'two_factor_recovery_codes' => null, 'two_factor_confirmed_at' => null, 'session_version' => $admin->session_version + 1])->save();
        $this->audit->log('admin.2fa_reset', $admin);
    }

    public function remove(Admin $admin): void
    {
        $this->guardLastSuperAdmin($admin);
        $this->audit->log('admin.removed', $admin, ['email' => $admin->email]);
        $admin->forceFill(['session_version' => $admin->session_version + 1])->save();
        $admin->delete();
    }
}

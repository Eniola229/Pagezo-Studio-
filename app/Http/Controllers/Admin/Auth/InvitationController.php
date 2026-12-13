<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Services\AdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function __construct(private readonly AdminService $admins) {}

    public function show(string $token): View
    {
        $invitation = $this->admins->findInvitation($token);
        $valid = $invitation && $invitation->isPending();

        return view('admin.auth.invitation', ['invitation' => $valid ? $invitation : null, 'token' => $token]);
    }

    public function accept(Request $request, string $token): RedirectResponse
    {
        $invitation = $this->admins->findInvitation($token);
        abort_unless($invitation && $invitation->isPending(), 410, 'This invitation is no longer valid.');

        $data = $request->validate(['password' => ['required', 'confirmed', Password::defaults()]]);
        $admin = $this->admins->accept($invitation, $data['password']);

        // New admins go straight to two-factor setup; they are signed in once it is confirmed.
        $request->session()->regenerate();
        $request->session()->put('admin.pending', ['id' => $admin->getKey(), 'at' => now()->timestamp]);

        return redirect()->route('admin.two-factor.setup');
    }
}

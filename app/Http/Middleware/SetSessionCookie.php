<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Services\HostResolver;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Admin and user sessions use different cookie names so they can never be mixed up. Runs before StartSession. */
class SetSessionCookie
{
    public function __construct(private readonly HostResolver $hosts) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->hosts->isAdmin($request)) {
            config(['session.cookie' => config('session.admin_cookie')]);
        }

        return $next($request);
    }
}

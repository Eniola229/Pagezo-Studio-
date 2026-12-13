<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Services\HostResolver;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** On the admin host the default guard is admin, so auth(), policies and gates all resolve the admin. */
class HostContext
{
    public function __construct(private readonly HostResolver $hosts) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->hosts->isAdmin($request)) {
            Auth::shouldUse('admin');
        }

        return $next($request);
    }
}

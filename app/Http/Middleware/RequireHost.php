<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Services\HostResolver;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Usage: ->middleware('host:marketing,app'). Anything else is a plain 404. */
class RequireHost
{
    public function __construct(private readonly HostResolver $hosts) {}

    public function handle(Request $request, Closure $next, string ...$kinds): Response
    {
        abort_unless($this->hosts->allows($request, $kinds), 404);

        return $next($request);
    }
}

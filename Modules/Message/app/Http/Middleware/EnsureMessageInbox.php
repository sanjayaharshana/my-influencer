<?php

declare(strict_types=1);

namespace Modules\Message\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMessageInbox
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || (! $user->hasRole('customer') && ! $user->hasRole('influencer'))) {
            abort(403);
        }

        return $next($request);
    }
}

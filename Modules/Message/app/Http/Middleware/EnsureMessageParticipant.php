<?php

declare(strict_types=1);

namespace Modules\Message\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\Message\Models\Conversation;
use Symfony\Component\HttpFoundation\Response;

class EnsureMessageParticipant
{
    public function handle(Request $request, Closure $next): Response
    {
        $conversation = $request->route('conversation');

        if (! $conversation instanceof Conversation || ! $request->user()?->id) {
            abort(404);
        }

        if (! $conversation->involvesUser($request->user())) {
            abort(403);
        }

        return $next($request);
    }
}

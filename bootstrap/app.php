<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: [
            'portal/payments/payhere/notify',
        ]);

        $middleware->alias([
            'customer' => \App\Http\Middleware\EnsureCustomer::class,
            'message.participant' => \Modules\Message\Http\Middleware\EnsureMessageParticipant::class,
            'message.inbox' => \Modules\Message\Http\Middleware\EnsureMessageInbox::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

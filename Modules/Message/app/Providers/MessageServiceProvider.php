<?php

namespace Modules\Message\Providers;

use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Modules\Message\Support\MessageUnread;
use Nwidart\Modules\Support\ModuleServiceProvider;

class MessageServiceProvider extends ModuleServiceProvider
{
    /**
     * The name of the module.
     */
    protected string $name = 'Message';

    /**
     * The lowercase version of the module name.
     */
    protected string $nameLower = 'message';

    /**
     * Command classes to register.
     *
     * @var string[]
     */
    // protected array $commands = [];

    /**
     * Provider classes to register.
     *
     * @var string[]
     */
    protected array $providers = [
        EventServiceProvider::class,
        RouteServiceProvider::class,
    ];

    public function boot(): void
    {
        parent::boot();

        View::composer('layouts.userpanel', function (ViewContract $view): void {
            if (! Auth::check()) {
                $view->with('messageUnreadCount', 0);

                return;
            }

            $view->with('messageUnreadCount', MessageUnread::countFor(Auth::user()));
        });
    }
}

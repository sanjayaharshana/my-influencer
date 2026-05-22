<?php

namespace Modules\Notification\Support;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Enumerable;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use Modules\Notification\Notifications\InAppNotification;

class InAppNotifier
{
    /**
     * @param  Enumerable<int, Authenticatable>|iterable<int, Authenticatable>|Authenticatable  $targets
     */
    public static function send($targets, string $title, string $body, ?string $actionUrl = null): void
    {
        NotificationFacade::send($targets, new InAppNotification($title, $body, $actionUrl));
    }
}

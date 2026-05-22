<?php

declare(strict_types=1);

namespace Modules\Message\Support;

use App\Models\User;
use Modules\Message\Models\Message;

class MessageUnread
{
    public static function countFor(User $user): int
    {
        return Message::query()
            ->whereNull('read_at')
            ->where('sender_id', '!=', $user->id)
            ->whereHas('conversation', function ($query) use ($user) {
                $query->where(function ($inner) use ($user) {
                    $inner->where('customer_id', $user->id)
                        ->orWhere('influencer_id', $user->id);
                });
            })
            ->count();
    }
}

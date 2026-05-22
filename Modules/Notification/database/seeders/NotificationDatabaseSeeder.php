<?php

namespace Modules\Notification\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Notification\Support\InAppNotifier;

class NotificationDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->orderBy('id')->first();
        if (! $user) {
            return;
        }

        InAppNotifier::send(
            $user,
            'Welcome to notifications',
            'Open your tasks anytime from this panel.',
            url('/tasks')
        );

        InAppNotifier::send(
            $user,
            'Tip: Dashboard overview',
            'Your dashboard summarizes workload and milestones.',
            url('/portal')
        );
    }
}

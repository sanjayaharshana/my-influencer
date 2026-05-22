<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Bank;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\ViewErrorBag;
use Modules\Tasks\Models\Task;

class PortalController extends Controller
{
    public function dashboard(): View
    {
        return $this->renderPortal(null);
    }

    public function meetings(): View
    {
        return $this->renderPortal('meetings');
    }

    protected function renderPortal(?string $focus): View
    {
        $userId = Auth::id();
        assert($userId !== null);

        $base = Task::query()->where('user_id', $userId);

        $startWeek = now()->startOfWeek();
        $endWeek = now()->endOfWeek();

        $taskSummary = [
            'total' => (clone $base)->count(),
            'open' => (clone $base)->open()->count(),
            'pending' => (clone $base)->where('status', 'pending')->count(),
            'in_progress' => (clone $base)->where('status', 'in_progress')->count(),
            'completed' => (clone $base)->completed()->count(),
            'due_this_week' => (clone $base)
                ->whereNot('status', 'completed')
                ->whereNotNull('due_at')
                ->whereBetween('due_at', [$startWeek, $endWeek])
                ->count(),
        ];

        $taskCompletionChart = $this->taskCompletionTimeline($userId);

        $user = Auth::user();
        assert($user !== null);

        $errors = request()->session()->get('errors');
        $retryKeys = collect($errors instanceof ViewErrorBag ? $errors->messages() : [])
            ->keys()
            ->contains(fn ($key) => Str::startsWith((string) $key, 'social_links.'));

        $influencerFormRetry = $errors instanceof ViewErrorBag && (
            $retryKeys
            || $errors->has('social_links')
            || $errors->has('address')
            || $errors->has('city')
            || $errors->has('website')
            || collect($errors->messages())->keys()->contains(
                fn ($k) => str_starts_with((string) $k, 'influencer_categories')
            )
            || $errors->has('influencer_platforms')
            || $errors->has('influencer_niche_types')
            || collect($errors->messages())->keys()->contains(
                fn ($k) => str_starts_with((string) $k, 'influencer_niche_types.')
            )
            || $errors->has('bank_id')
            || $errors->has('bank_name')
            || $errors->has('bank_account_number')
            || $errors->has('bank_account_name')
            || $errors->has('bank_branch')
            || $errors->has('agreement_accepted')
        );

        $needsInfProfile = $user->needsInfluencerProfileWizard();

        $showInfluencerWizard = $focus === null
            && $user->hasRole('influencer')
            && ($needsInfProfile || $influencerFormRetry);

        $typeBag = $errors instanceof ViewErrorBag ? $errors->getBag('influencerNiches') : null;
        $showInfluencerTypePanel = $focus === null
            && $user->hasRole('influencer')
            && ($user->needsInfluencerTypeSelection() || ($typeBag !== null && $typeBag->isNotEmpty()))
            && ! $needsInfProfile
            && ! $showInfluencerWizard;

        $influencerAgreementPath = public_path('agreements/influencer-profile.txt');
        $influencerAgreementText = $focus === null && is_readable($influencerAgreementPath)
            ? (string) File::get($influencerAgreementPath)
            : '';

        $banksForWizard = $focus === null
            ? Bank::query()
                ->ordered()
                ->get()
                ->map(fn (Bank $b) => [
                    'id' => $b->id,
                    'name' => $b->name,
                    'logo' => $b->logoAssetUrl(),
                ])
                ->values()
                ->all()
            : [];

        return view('portal', [
            'focus' => $focus,
            'taskSummary' => $taskSummary,
            'taskCompletionChart' => $taskCompletionChart,
            'showInfluencerWizard' => $showInfluencerWizard,
            'showInfluencerTypePanel' => $showInfluencerTypePanel,
            'banksForWizard' => $banksForWizard,
            'influencerAgreementText' => $influencerAgreementText,
        ]);
    }

    /**
     * Per-day completed counts and cumulative completions for the last N days.
     * Uses {@see Task::$updated_at} when status is completed (approx. completion time).
     *
     * @return array{labels: list<string>, per_day: list<int>, cumulative: list<int>, days: int}
     */
    protected function taskCompletionTimeline(int $userId, int $days = 21): array
    {
        $rangeStart = now()->subDays($days - 1)->startOfDay();

        $completedRows = Task::query()
            ->where('user_id', $userId)
            ->where('status', 'completed')
            ->where('updated_at', '>=', $rangeStart)
            ->get(['updated_at']);

        $byDate = [];
        foreach ($completedRows as $task) {
            $d = $task->updated_at->toDateString();
            $byDate[$d] = ($byDate[$d] ?? 0) + 1;
        }

        $labels = [];
        $perDay = [];
        $cumulative = [];
        $running = 0;

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->startOfDay();
            $d = $date->toDateString();
            $count = $byDate[$d] ?? 0;
            $running += $count;
            $labels[] = $date->format('M j');
            $perDay[] = $count;
            $cumulative[] = $running;
        }

        return [
            'labels' => $labels,
            'per_day' => $perDay,
            'cumulative' => $cumulative,
            'days' => $days,
        ];
    }
}

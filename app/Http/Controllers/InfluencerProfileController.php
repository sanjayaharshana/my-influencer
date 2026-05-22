<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreInfluencerProfileRequest;
use App\Http\Requests\UpdateInfluencerNichesRequest;
use App\Http\Requests\UpdateInfluencerProfilePhotosRequest;
use App\Models\Bank;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InfluencerProfileController extends Controller
{
    public function show(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $user->loadMissing('bank');

        return view('portal.influencer-profile-show', [
            'profileUser' => $user,
        ]);
    }

    public function update(StoreInfluencerProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $platforms = array_values(array_unique($validated['influencer_platforms']));

        $socialInput = isset($validated['social_links']) && is_array($validated['social_links'])
            ? $validated['social_links']
            : [];

        $socialLinks = [];
        foreach ($platforms as $platform) {
            $socialLinks[$platform] = trim((string) ($socialInput[$platform] ?? ''));
        }

        /** @var Bank $bank */
        $bank = Bank::query()->findOrFail((int) $validated['bank_id']);

        $user->fill([
            'address' => $validated['address'],
            'city' => $validated['city'],
            'website' => filled($validated['website'] ?? null) ? $validated['website'] : null,
            'influencer_categories' => array_values($validated['influencer_categories']),
            'influencer_platforms' => $platforms,
            'influencer_social_links' => $socialLinks,
            'bank_id' => $bank->id,
            'bank_name' => $bank->name,
            'bank_account_number' => $validated['bank_account_number'],
            'bank_account_name' => $validated['bank_account_name'],
            'bank_branch' => $validated['bank_branch'],
        ]);

        if ($user->hasRole('influencer') && isset($validated['influencer_niche_types'])) {
            $user->influencer_niche_types = array_values($validated['influencer_niche_types']);
        }

        $user->save();

        return redirect()->route('portal')->with('status', 'Your influencer profile is complete.');
    }

    public function updateNiches(UpdateInfluencerNichesRequest $request): RedirectResponse
    {
        $user = $request->user();
        assert($user !== null);
        $user->influencer_niche_types = array_values($request->validated('influencer_niche_types'));
        $user->save();

        return redirect()->route('portal')->with('status', 'Creator types saved.');
    }

    public function updatePhotos(UpdateInfluencerProfilePhotosRequest $request): RedirectResponse
    {
        $user = $request->user();
        assert($user !== null);

        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            assert($file !== null);
            User::deletePublicDiskFile($user->profile_photo_path);
            $user->profile_photo_path = $file->store('profile-pictures', 'public');
        }

        if ($request->hasFile('cover_photo')) {
            $file = $request->file('cover_photo');
            assert($file !== null);
            User::deletePublicDiskFile($user->cover_photo_path);
            $user->cover_photo_path = $file->store('cover-photos', 'public');
        }

        $user->save();

        return redirect()
            ->route('portal.influencer-profile.show')
            ->with('status', 'Your profile images were updated.');
    }
}

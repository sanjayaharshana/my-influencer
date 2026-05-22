<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\InfluencerNiches;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExploreInfluencerController extends Controller
{
    private const int RELATED_PROFILES_LIMIT = 4;

    private const array ALLOWED_SORTS = [
        'name_asc',
        'name_desc',
        'city_asc',
        'city_desc',
    ];

    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $category = trim($request->string('category')->toString());
        $sort = $request->string('sort')->toString();
        if (! in_array($sort, self::ALLOWED_SORTS, true)) {
            $sort = 'name_asc';
        }

        $selectedNicheTypes = $this->normalizedNicheTypes($request->input('niche_types', []));

        $discoverable = User::role('influencer')
            ->orderBy('name')
            ->get()
            ->filter(fn (User $user) => $user->isDiscoverableInfluencer())
            ->values();

        $categoryOptions = $discoverable
            ->flatMap(function (User $user) {
                $cats = $user->influencer_categories;

                return is_array($cats) ? $cats : [];
            })
            ->map(fn ($t) => trim((string) $t))
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->all();

        $nicheOptions = $this->nicheOptionsFromDiscoverable($discoverable);

        $influencers = $discoverable
            ->when($search !== '', function ($collection) use ($search) {
                $needle = Str::lower($search);

                return $collection->filter(function (User $user) use ($needle) {
                    return Str::contains(Str::lower($user->name), $needle)
                        || Str::contains(Str::lower(trim((string) ($user->city ?? ''))), $needle);
                });
            })
            ->when($category !== '', function ($collection) use ($category) {
                $needle = Str::lower($category);

                return $collection->filter(function (User $user) use ($needle) {
                    $cats = $user->influencer_categories;
                    if (! is_array($cats)) {
                        return false;
                    }

                    foreach ($cats as $tag) {
                        if (Str::contains(Str::lower(trim((string) $tag)), $needle)) {
                            return true;
                        }
                    }

                    return false;
                });
            })
            ->when($selectedNicheTypes !== [], function ($collection) use ($selectedNicheTypes) {
                return $collection->filter(function (User $user) use ($selectedNicheTypes) {
                    $niches = $user->influencer_niche_types;
                    if (! is_array($niches)) {
                        return false;
                    }

                    foreach ($selectedNicheTypes as $slug) {
                        if (in_array($slug, $niches, true)) {
                            return true;
                        }
                    }

                    return false;
                });
            });

        $influencers = $this->sortInfluencers($influencers, $sort);

        return view('portal.explore-influencers.index', [
            'influencers' => $influencers,
            'search' => $search,
            'category' => $category,
            'sort' => $sort,
            'categoryOptions' => $categoryOptions,
            'nicheOptions' => $nicheOptions,
            'selectedNicheTypes' => $selectedNicheTypes,
        ]);
    }

    public function show(User $influencer): View
    {
        if (! $influencer->isDiscoverableInfluencer()) {
            abort(404);
        }

        return view('portal.explore-influencers.show', [
            'profileUser' => $influencer,
            'relatedProfiles' => $this->relatedProfilesByCategory($influencer, self::RELATED_PROFILES_LIMIT),
        ]);
    }

    /**
     * Discoverable influencers sharing at least one content category (excludes $profileUser).
     *
     * @return list<array{user: User, sharedCategory: string}>
     */
    private function relatedProfilesByCategory(User $profileUser, int $limit): array
    {
        $profileCatKeys = $this->normalizedCategoryKeys($profileUser->influencer_categories);
        if ($profileCatKeys === []) {
            return [];
        }

        $keySet = array_flip($profileCatKeys);

        $related = User::role('influencer')
            ->orderBy('name')
            ->get()
            ->filter(fn (User $user) => $user->id !== $profileUser->id && $user->isDiscoverableInfluencer())
            ->filter(function (User $user) use ($keySet) {
                foreach ($this->normalizedCategoryKeys($user->influencer_categories) as $key) {
                    if (isset($keySet[$key])) {
                        return true;
                    }
                }

                return false;
            })
            ->take($limit)
            ->values();

        $out = [];
        foreach ($related as $user) {
            $shared = $this->firstSharedCategoryLabel($profileUser, $user);
            if ($shared === null) {
                continue;
            }
            $out[] = [
                'user' => $user,
                'sharedCategory' => $shared,
            ];
        }

        return $out;
    }

    /**
     * @return list<string> lowercase trimmed category keys
     */
    private function normalizedCategoryKeys(mixed $categories): array
    {
        if (! is_array($categories)) {
            return [];
        }

        $keys = [];
        foreach ($categories as $tag) {
            $key = Str::lower(trim((string) $tag));
            if ($key !== '') {
                $keys[$key] = true;
            }
        }

        return array_keys($keys);
    }

    private function firstSharedCategoryLabel(User $profileUser, User $other): ?string
    {
        $profileCats = is_array($profileUser->influencer_categories) ? $profileUser->influencer_categories : [];
        $otherKeys = array_flip($this->normalizedCategoryKeys($other->influencer_categories));

        foreach ($profileCats as $tag) {
            $label = trim((string) $tag);
            if ($label === '') {
                continue;
            }
            $key = Str::lower($label);
            if (isset($otherKeys[$key])) {
                return $label;
            }
        }

        $otherCats = is_array($other->influencer_categories) ? $other->influencer_categories : [];
        $profileKeys = array_flip($this->normalizedCategoryKeys($profileUser->influencer_categories));
        foreach ($otherCats as $tag) {
            $label = trim((string) $tag);
            if ($label === '' || ! isset($profileKeys[Str::lower($label)])) {
                continue;
            }

            return $label;
        }

        return null;
    }

    /**
     * @param  \Illuminate\Support\Collection<int, User>  $discoverable
     * @return list<array{slug: string, label: string}>
     */
    private function nicheOptionsFromDiscoverable($discoverable): array
    {
        $allowed = array_flip(InfluencerNiches::allSlugs());
        $labels = InfluencerNiches::labelMap();
        $seen = [];

        foreach ($discoverable as $user) {
            $niches = $user->influencer_niche_types;
            if (! is_array($niches)) {
                continue;
            }

            foreach ($niches as $slug) {
                $k = trim((string) $slug);
                if ($k === '' || ! isset($allowed[$k]) || isset($seen[$k])) {
                    continue;
                }
                $seen[$k] = true;
            }
        }

        $options = [];
        foreach (array_keys($seen) as $slug) {
            $options[] = [
                'slug' => $slug,
                'label' => $labels[$slug] ?? $slug,
            ];
        }

        usort($options, fn ($a, $b) => strcasecmp($a['label'], $b['label']));

        return $options;
    }

    /**
     * @return list<string>
     */
    private function normalizedNicheTypes(mixed $input): array
    {
        if (! is_array($input)) {
            return [];
        }

        $allowed = array_flip(InfluencerNiches::allSlugs());
        $out = [];

        foreach ($input as $slug) {
            $k = trim((string) $slug);
            if ($k !== '' && isset($allowed[$k])) {
                $out[$k] = true;
            }
        }

        return array_keys($out);
    }

    /**
     * @param  \Illuminate\Support\Collection<int, User>  $influencers
     * @return \Illuminate\Support\Collection<int, User>
     */
    private function sortInfluencers($influencers, string $sort)
    {
        return match ($sort) {
            'name_desc' => $influencers->sortByDesc(fn (User $u) => Str::lower($u->name))->values(),
            'city_asc' => $influencers->sortBy(fn (User $u) => Str::lower(trim((string) ($u->city ?? 'zzz'))))->values(),
            'city_desc' => $influencers->sortByDesc(fn (User $u) => Str::lower(trim((string) ($u->city ?? ''))))->values(),
            default => $influencers->sortBy(fn (User $u) => Str::lower($u->name))->values(),
        };
    }
}

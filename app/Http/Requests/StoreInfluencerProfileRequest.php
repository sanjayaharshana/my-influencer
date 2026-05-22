<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Support\InfluencerNiches;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator as ValidatorFacade;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreInfluencerProfileRequest extends FormRequest
{
    private const int MAX_CATEGORY_TAGS = 25;

    private const int MAX_CATEGORY_TAG_LENGTH = 48;

    private const int MAX_NICHE_TYPES = 12;

    private const array ALLOWED_PLATFORMS = [
        'facebook',
        'instagram',
        'tiktok',
        'youtube',
        'twitter',
        'linkedin',
    ];

    public function authorize(): bool
    {
        return $this->user()?->hasRole('influencer') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $tags = [];

        /** @var mixed $raw */
        $raw = $this->input('influencer_categories');
        if (is_array($raw)) {
            foreach ($raw as $tag) {
                $normalized = trim((string) $tag);
                if ($normalized === '') {
                    continue;
                }

                foreach ($tags as $existing) {
                    if (mb_strtolower((string) $existing) === mb_strtolower($normalized)) {
                        continue 2;
                    }
                }

                if (count($tags) < self::MAX_CATEGORY_TAGS) {
                    $tags[] = $normalized;
                }
            }
        }

        $merge = [
            'influencer_categories' => array_values($tags),
        ];

        if ($this->user()?->hasRole('influencer')) {
            $allowed = array_flip(InfluencerNiches::allSlugs());
            $niches = [];
            $rawN = $this->input('influencer_niche_types');
            if (is_array($rawN)) {
                foreach ($rawN as $slug) {
                    $k = trim((string) $slug);
                    if ($k === '' || ! isset($allowed[$k])) {
                        continue;
                    }
                    if (! in_array($k, $niches, true) && count($niches) < self::MAX_NICHE_TYPES) {
                        $niches[] = $k;
                    }
                }
            }
            $merge['influencer_niche_types'] = $niches;
        }

        $this->merge($merge);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            'address' => ['required', 'string', 'max:2000'],
            'city' => ['required', 'string', 'max:128'],
            'website' => ['nullable', 'string', 'max:2048'],
            'influencer_categories' => ['required', 'array', 'min:1', 'max:'.self::MAX_CATEGORY_TAGS],
            'influencer_categories.*' => ['required', 'string', 'min:1', 'max:'.self::MAX_CATEGORY_TAG_LENGTH],
            'influencer_platforms' => ['required', 'array', 'min:1'],
            'influencer_platforms.*' => ['string', Rule::in(self::ALLOWED_PLATFORMS)],
            'social_links' => ['sometimes', 'array'],
            'social_links.*' => ['nullable', 'string', 'max:2048'],
            'bank_id' => ['required', 'integer', Rule::exists('banks', 'id')],
            'bank_account_number' => ['required', 'string', 'max:128'],
            'bank_account_name' => ['required', 'string', 'max:255'],
            'bank_branch' => ['required', 'string', 'max:255'],
            'agreement_accepted' => ['accepted'],
        ];

        if ($this->user()?->hasRole('influencer')) {
            $rules['influencer_niche_types'] = ['required', 'array', 'min:1', 'max:'.self::MAX_NICHE_TYPES];
            $rules['influencer_niche_types.*'] = ['required', 'string', Rule::in(InfluencerNiches::allSlugs())];
        }

        return $rules;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            $labels = [
                'facebook' => 'Facebook',
                'instagram' => 'Instagram',
                'tiktok' => 'TikTok',
                'youtube' => 'YouTube',
                'twitter' => 'X / Twitter',
                'linkedin' => 'LinkedIn',
            ];

            $platforms = $this->input('influencer_platforms', []);
            $socialLinks = $this->input('social_links', []);
            foreach ($platforms as $platform) {
                $url = trim((string) (is_array($socialLinks) ? ($socialLinks[$platform] ?? '') : ''));
                if ($url === '') {
                    $name = $labels[$platform] ?? $platform;
                    $v->errors()->add("social_links.$platform", "Enter your {$name} profile URL.");

                    continue;
                }

                $urlAttributeLabel = $labels[$platform] ?? ucfirst((string) $platform);

                $sub = ValidatorFacade::make(
                    ['u' => $url],
                    ['u' => ['required', 'url', 'max:2048']],
                    [],
                    ['u' => $urlAttributeLabel.' URL']
                );
                if ($sub->fails()) {
                    foreach ($sub->errors()->get('u') as $msg) {
                        $v->errors()->add("social_links.$platform", $msg);
                    }
                }
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'influencer_categories.required' => 'Add at least one content category (use @mentions-style tags below).',
            'influencer_categories.min' => 'Add at least one content category.',
            'influencer_categories.max' => 'You can add up to :max categories.',
            'influencer_categories.*.required' => 'Categories cannot include empty entries.',
            'influencer_categories.*.max' => 'Each category may be up to :max characters.',
            'influencer_platforms.required' => 'Select at least one platform you publish on.',
            'influencer_platforms.min' => 'Select at least one platform you publish on.',
            'bank_id.required' => 'Choose your bank from the list.',
            'bank_id.exists' => 'The selected bank is not valid.',
            'agreement_accepted.accepted' => 'You must read and accept the agreement to continue.',
            'influencer_niche_types.required' => 'Select at least one creator type.',
            'influencer_niche_types.min' => 'Select at least one creator type.',
            'influencer_niche_types.max' => 'You can select up to :max creator types.',
        ];
    }
}

<?php

declare(strict_types=1);

namespace Modules\Message\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Modules\Message\Models\Quotation;

class StoreQuotationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null
            && $user->hasRole('influencer');
    }

    protected function prepareForValidation(): void
    {
        $tags = [];
        $raw = $this->input('audience_tags');
        if (is_array($raw)) {
            foreach ($raw as $tag) {
                $normalized = trim((string) $tag);
                if ($normalized === '') {
                    continue;
                }
                if (! in_array($normalized, $tags, true) && count($tags) < 25) {
                    $tags[] = $normalized;
                }
            }
        }

        $this->merge([
            'audience_tags' => $tags,
            'customer_can_upload' => $this->boolean('customer_can_upload'),
            'agreement_accepted' => $this->boolean('agreement_accepted'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $platformKeys = array_keys(config('message.quotation_platforms', []));
        $type = (string) $this->input('type', Quotation::TYPE_CUSTOM);

        if ($type === Quotation::TYPE_PACKAGE) {
            return [
                'type' => ['required', Rule::in([Quotation::TYPE_PACKAGE])],
                'package_name' => ['required', 'string', 'max:200'],
                'package_description' => ['nullable', 'string', 'max:2000'],
                'package_price' => ['required', 'string', 'max:64'],
            ];
        }

        return [
            'type' => ['required', Rule::in([Quotation::TYPE_CUSTOM])],
            'campaign_name' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'revision_count' => ['required', 'integer', 'min:0', 'max:99'],
            'reel_count' => ['required', 'integer', 'min:0', 'max:99'],
            'videos_count' => ['required', 'integer', 'min:0', 'max:99'],
            'max_video_duration' => ['required', 'string', 'max:32'],
            'delivery_date' => ['required', 'date'],
            'price' => ['required', 'string', 'max:64'],
            'platforms' => ['required', 'array', 'min:1'],
            'platforms.*' => ['string', Rule::in($platformKeys)],
            'customer_can_upload' => ['boolean'],
            'audience_tags' => ['nullable', 'array', 'max:25'],
            'audience_tags.*' => ['string', 'max:48'],
            'agreement_accepted' => ['accepted'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ((string) $this->input('type') !== Quotation::TYPE_CUSTOM) {
                return;
            }

            $reels = (int) $this->input('reel_count', 0);
            $videos = (int) $this->input('videos_count', 0);

            if ($reels === 0 && $videos === 0) {
                $validator->errors()->add('videos_count', 'Add at least one video or reel.');
            }
        });
    }
}

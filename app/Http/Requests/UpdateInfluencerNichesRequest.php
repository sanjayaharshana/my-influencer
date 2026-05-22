<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Support\InfluencerNiches;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateInfluencerNichesRequest extends FormRequest
{
    private const int MAX_NICHES = 12;

    public function authorize(): bool
    {
        return $this->user()?->hasRole('influencer') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'influencer_niche_types' => $this->normalizedNicheSlugs(),
        ]);
    }

    /** @return list<string> */
    private function normalizedNicheSlugs(): array
    {
        $allowed = array_flip(InfluencerNiches::allSlugs());
        $out = [];
        $raw = $this->input('influencer_niche_types');
        if (! is_array($raw)) {
            return [];
        }

        foreach ($raw as $slug) {
            $k = trim((string) $slug);
            if ($k === '' || ! isset($allowed[$k])) {
                continue;
            }
            if (! in_array($k, $out, true) && count($out) < self::MAX_NICHES) {
                $out[] = $k;
            }
        }

        return $out;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'influencer_niche_types' => ['required', 'array', 'min:1', 'max:'.self::MAX_NICHES],
            'influencer_niche_types.*' => ['required', 'string', Rule::in(InfluencerNiches::allSlugs())],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'influencer_niche_types.required' => 'Select at least one creator type.',
            'influencer_niche_types.min' => 'Select at least one creator type.',
            'influencer_niche_types.max' => 'You can select up to :max creator types.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            redirect()->route('portal')->withErrors($validator, 'influencerNiches')->withInput()
        );
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateInfluencerProfilePhotosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'profile_photo' => ['sometimes', 'nullable', 'image', 'max:4096'],
            'cover_photo' => ['sometimes', 'nullable', 'image', 'max:6144'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            if (! $this->hasFile('profile_photo') && ! $this->hasFile('cover_photo')) {
                $v->errors()->add('profile_photo', 'Choose a profile picture and/or cover image to upload.');
            }
        });
    }
}

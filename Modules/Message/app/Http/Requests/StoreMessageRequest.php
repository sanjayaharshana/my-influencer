<?php

declare(strict_types=1);

namespace Modules\Message\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreMessageRequest extends FormRequest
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
        $maxKb = (int) config('message.max_voice_upload_kb', 5120);

        return [
            'body' => ['nullable', 'string', 'max:5000'],
            'audio' => [
                'nullable',
                'file',
                'max:'.$maxKb,
                'mimetypes:audio/webm,audio/ogg,audio/mpeg,audio/mp3,audio/mp4,audio/x-m4a,audio/m4a,audio/aac,audio/x-caf,audio/wav,audio/x-wav,video/webm,video/mp4,application/octet-stream',
            ],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $body = trim((string) $this->input('body', ''));
            $hasAudio = $this->hasFile('audio') && $this->file('audio')->isValid();

            if ($body === '' && ! $hasAudio) {
                $validator->errors()->add('body', 'Please type a message or record a voice note.');
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'body.max' => 'Messages may not exceed 5,000 characters.',
            'audio.max' => 'Voice notes may not exceed '.((int) config('message.max_voice_upload_kb', 5120) / 1024).' MB.',
            'audio.mimetypes' => 'Voice recording format is not supported.',
        ];
    }
}

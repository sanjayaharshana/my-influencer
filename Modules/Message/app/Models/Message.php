<?php

declare(strict_types=1);

namespace Modules\Message\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    public const TYPE_TEXT = 'text';

    public const TYPE_VOICE = 'voice';

    protected $fillable = [
        'conversation_id',
        'sender_id',
        'type',
        'body',
        'audio_path',
        'read_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function isFrom(User $user): bool
    {
        return $this->sender_id === $user->id;
    }

    public function isVoice(): bool
    {
        return $this->type === self::TYPE_VOICE;
    }

    public function audioPublicUrl(): ?string
    {
        $path = $this->audio_path;
        if (! is_string($path) || trim($path) === '') {
            return null;
        }

        return asset('storage/'.$path);
    }

    public function listPreviewText(): string
    {
        if ($this->isVoice()) {
            return filled(trim((string) ($this->body ?? '')))
                ? '🎤 '.trim((string) $this->body)
                : '🎤 Voice message';
        }

        return trim((string) ($this->body ?? ''));
    }
}
